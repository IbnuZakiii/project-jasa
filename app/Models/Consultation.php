<?php
// app/Models/Consultation.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'service_id', 
        'name',
        'email',
        'phone',
        'company',
        'project_type',
        'project_description',
        'budget',
        'preferred_date',
        'timeframe',
        'status',
        'admin_notes'
    ];

    protected $casts = [
        'budget' => 'decimal:2',
        'preferred_date' => 'date',
    ];

    // Relasi dengan User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi dengan Service
    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}