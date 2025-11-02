<?php
// app/Http/Controllers/ConsultationController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Consultation;
use App\Models\Service;
use Illuminate\Support\Facades\Auth;

class ConsultationController extends Controller
{
    /**
     * Menampilkan form konsultasi
     */
    public function create()
    {
        $services = Service::where('is_active', true)->get();
        return view('consultation', compact('services'));
    }

    /**
     * Menyimpan data konsultasi ke database
     */
    public function store(Request $request)
    {
        // Validasi data input
        $validated = $request->validate([
            'service_id' => 'nullable|exists:services,id',
            'project_type' => 'required|string|max:255',
            'project_description' => 'required|string|min:10',
            'budget' => 'nullable|numeric|min:0',
            'preferred_date' => 'nullable|date|after:today',
            'timeframe' => 'required|in:urgent,1_month,3_months,6_months,flexible',
        ]);

        // Handle service_id jika null
        $serviceId = $validated['service_id'] ?? null;

        // Simpan ke database
        Consultation::create([
            'user_id' => Auth::id(),
            'name' => Auth::user()->name,
            'email' => Auth::user()->email,
            'phone' => Auth::user()->phone,
            'company' => Auth::user()->company,
            'service_id' => $serviceId,
            'project_type' => $validated['project_type'],
            'project_description' => $validated['project_description'],
            'budget' => $validated['budget'],
            'preferred_date' => $validated['preferred_date'],
            'timeframe' => $validated['timeframe'],
            'status' => 'new',
        ]);

        return redirect()->route('home')
            ->with('success', 'Terima kasih! Request konsultasi Anda telah dikirim. Kami akan menghubungi Anda dalam 1x24 jam.');
    }

    /**
     * Menampilkan list konsultasi user
     */
    public function index()
    {
        $consultations = Consultation::where('user_id', Auth::id())
            ->with('service')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('consultations.index', compact('consultations'));
    }

    /**
     * Menampilkan detail konsultasi
     */
    public function show(Consultation $consultation)
    {
        // Pastikan user hanya bisa melihat konsultasi miliknya sendiri
        if ($consultation->user_id !== Auth::id()) {
            abort(403);
        }

        return view('consultations.show', compact('consultation'));
    }
}