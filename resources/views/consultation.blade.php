<!-- resources/views/consultation.blade.php -->
@extends('layouts.app')

@section('title', 'Konsultasi Gratis - Creative Studio')

@section('content')
<div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <!-- Header -->
        <div class="bg-indigo-600 px-6 py-8">
            <h1 class="text-3xl font-bold text-white">Konsultasi Gratis</h1>
            <p class="mt-2 text-indigo-100">Ceritakan project Anda, kami akan bantu mewujudkannya</p>
        </div>

        <!-- Form -->
        <div class="px-6 py-8">
            <form action="{{ route('consultation.store') }}" method="POST">
                @csrf
                
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <!-- Jenis Project -->
                    <div class="md:col-span-2">
                        <label for="project_type" class="block text-sm font-medium text-gray-700">Jenis Project *</label>
                        <input type="text" name="project_type" id="project_type" required
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                               placeholder="Contoh: Website Company Profile, Logo Design, dll">
                    </div>

                    <!-- Deskripsi Project -->
                    <div class="md:col-span-2">
                        <label for="project_description" class="block text-sm font-medium text-gray-700">Deskripsi Project *</label>
                        <textarea name="project_description" id="project_description" rows="6" required
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                  placeholder="Jelaskan detail project yang Anda inginkan..."></textarea>
                    </div>

                    <!-- Budget -->
                    <div>
                        <label for="budget" class="block text-sm font-medium text-gray-700">Budget (Optional)</label>
                        <div class="mt-1 relative rounded-md shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500 sm:text-sm">Rp</span>
                            </div>
                            <input type="number" name="budget" id="budget"
                                   class="pl-10 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                   placeholder="0">
                        </div>
                    </div>

                    <!-- Timeline -->
                    <div>
                        <label for="timeframe" class="block text-sm font-medium text-gray-700">Timeline *</label>
                        <select name="timeframe" id="timeframe" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Pilih Timeline</option>
                            <option value="urgent">Sangat Mendesak (1-2 minggu)</option>
                            <option value="1_month">1 Bulan</option>
                            <option value="3_months">3 Bulan</option>
                            <option value="6_months">6 Bulan</option>
                            <option value="flexible">Fleksibel</option>
                        </select>
                    </div>

                    <!-- Preferred Date -->
                    <div class="md:col-span-2">
                        <label for="preferred_date" class="block text-sm font-medium text-gray-700">Tanggal Konsultasi (Optional)</label>
                        <input type="date" name="preferred_date" id="preferred_date"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="mt-8 flex justify-end">
                    <button type="submit"
                            class="bg-indigo-600 text-white px-6 py-3 rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-300 font-medium">
                        <i class="fas fa-paper-plane mr-2"></i>
                        Kirim Request Konsultasi
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Benefits Section -->
    <div class="mt-12 grid grid-cols-1 gap-8 md:grid-cols-3">
        <div class="text-center">
            <div class="bg-indigo-100 rounded-full p-3 inline-flex">
                <i class="fas fa-clock text-indigo-600 text-xl"></i>
            </div>
            <h3 class="mt-4 text-lg font-medium text-gray-900">Respon Cepat</h3>
            <p class="mt-2 text-gray-600">Kami akan merespon dalam 1x24 jam</p>
        </div>
        
        <div class="text-center">
            <div class="bg-indigo-100 rounded-full p-3 inline-flex">
                <i class="fas fa-users text-indigo-600 text-xl"></i>
            </div>
            <h3 class="mt-4 text-lg font-medium text-gray-900">Expert Team</h3>
            <p class="mt-2 text-gray-600">Didukung oleh tim profesional berpengalaman</p>
        </div>
        
        <div class="text-center">
            <div class="bg-indigo-100 rounded-full p-3 inline-flex">
                <i class="fas fa-shield-alt text-indigo-600 text-xl"></i>
            </div>
            <h3 class="mt-4 text-lg font-medium text-gray-900">Gratis</h3>
            <p class="mt-2 text-gray-600">Konsultasi awal tidak dipungut biaya</p>
        </div>
    </div>
</div>
@endsection