<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')
    <title>CreativeStudio - Tentang Kami</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
<div class="min-h-full">
    <!-- Include Navbar -->
    @extends('layouts.app')

    @section('content')

    <!-- Header -->
    <header class="relative bg-white shadow">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold tracking-tight text-gray-900 mb-4">Tentang Kami</h1>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Mengenal lebih dekat tim kreatif di balik kesuksesan project digital Anda
            </p>
        </div>
    </header>

    <main>
        <!-- About Hero Section -->
        <section class="py-20 bg-white">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                    <div>
                        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">Cerita Kami</h2>
                        <p class="text-lg text-gray-600 mb-6">
                            CreativeStudio didirikan pada tahun 2015 dengan misi sederhana: 
                            membantu bisnis UMKM dan perusahaan berkembang melalui solusi digital 
                            yang kreatif dan inovatif.
                        </p>
                        <p class="text-lg text-gray-600 mb-8">
                            Dari awal yang sederhana dengan hanya 2 orang founder, kami telah 
                            berkembang menjadi tim yang terdiri dari 15+ profesional kreatif 
                            yang berdedikasi dalam bidang web development, desain grafis, 
                            video editing, dan fotografi.
                        </p>
                        <div class="flex flex-wrap gap-6">
                            <div class="text-center">
                                <div class="text-3xl font-bold text-indigo-600">8+</div>
                                <div class="text-gray-600">Tahun Pengalaman</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-bold text-indigo-600">250+</div>
                                <div class="text-gray-600">Project Selesai</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-bold text-indigo-600">15+</div>
                                <div class="text-gray-600">Tim Profesional</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-bold text-indigo-600">98%</div>
                                <div class="text-gray-600">Klien Puas</div>
                            </div>
                        </div>
                    </div>
                    <div class="relative">
                        <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                             alt="About Us" 
                             class="rounded-2xl shadow-2xl">
                    </div>
                </div>
            </div>
        </section>

        <!-- Values Section -->
        <section class="py-20 bg-gray-100">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Nilai-Nilai Kami</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        Prinsip yang kami pegang teguh dalam setiap project
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="bg-white rounded-2xl p-8 text-center hover:shadow-lg transition duration-300">
                        <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center mb-6 mx-auto">
                            <i class="fas fa-lightbulb text-2xl text-green-600"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Inovasi</h3>
                        <p class="text-gray-600">
                            Selalu mencari cara kreatif dan solusi terbaru untuk memecahkan 
                            masalah bisnis klien kami.
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl p-8 text-center hover:shadow-lg transition duration-300">
                        <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center mb-6 mx-auto">
                            <i class="fas fa-handshake text-2xl text-blue-600"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Kolaborasi</h3>
                        <p class="text-gray-600">
                            Bekerja sama dengan klien sebagai partner untuk mencapai 
                            hasil terbaik bersama.
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl p-8 text-center hover:shadow-lg transition duration-300">
                        <div class="w-16 h-16 bg-purple-100 rounded-2xl flex items-center justify-center mb-6 mx-auto">
                            <i class="fas fa-award text-2xl text-purple-600"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Kualitas</h3>
                        <p class="text-gray-600">
                            Tidak pernah berkompromi dengan kualitas dalam setiap 
                            detail pekerjaan kami.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Team Section -->
        <section class="py-20 bg-white">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Tim Kami</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        Para profesional kreatif yang siap mewujudkan ide Anda
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <!-- Team Member 1 -->
                    <div class="text-center">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" 
                             alt="CEO" 
                             class="w-32 h-32 rounded-full mx-auto mb-4 object-cover">
                        <h3 class="text-xl font-bold text-gray-900">Ahmad Rizki</h3>
                        <p class="text-indigo-600 font-semibold mb-2">CEO & Founder</p>
                        <p class="text-gray-600 text-sm">
                            Berpengalaman 10+ tahun di industri digital dan teknologi.
                        </p>
                    </div>

                    <!-- Team Member 2 -->
                    <div class="text-center">
                        <img src="https://images.unsplash.com/photo-1494790108755-2616b612b786?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" 
                             alt="Creative Director" 
                             class="w-32 h-32 rounded-full mx-auto mb-4 object-cover">
                        <h3 class="text-xl font-bold text-gray-900">Sarah Wijaya</h3>
                        <p class="text-indigo-600 font-semibold mb-2">Creative Director</p>
                        <p class="text-gray-600 text-sm">
                            Ahli dalam brand strategy dan visual communication.
                        </p>
                    </div>

                    <!-- Team Member 3 -->
                    <div class="text-center">
                        <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" 
                             alt="Lead Developer" 
                             class="w-32 h-32 rounded-full mx-auto mb-4 object-cover">
                        <h3 class="text-xl font-bold text-gray-900">Budi Santoso</h3>
                        <p class="text-indigo-600 font-semibold mb-2">Lead Developer</p>
                        <p class="text-gray-600 text-sm">
                            Spesialis dalam web development dan mobile apps.
                        </p>
                    </div>

                    <!-- Team Member 4 -->
                    <div class="text-center">
                        <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" 
                             alt="Design Lead" 
                             class="w-32 h-32 rounded-full mx-auto mb-4 object-cover">
                        <h3 class="text-xl font-bold text-gray-900">Maya Sari</h3>
                        <p class="text-indigo-600 font-semibold mb-2">Design Lead</p>
                        <p class="text-gray-600 text-sm">
                            Expert dalam UI/UX design dan graphic design.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Process Section -->
        <section class="py-20 bg-gray-900 text-white">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold mb-4">Proses Kerja Kami</h2>
                    <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                        Langkah-langkah sistematis untuk memastikan kesuksesan project Anda
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-indigo-600 rounded-full flex items-center justify-center mb-4 mx-auto">
                            <span class="text-white text-xl font-bold">1</span>
                        </div>
                        <h3 class="text-xl font-bold mb-3">Konsultasi</h3>
                        <p class="text-gray-300">
                            Diskusi mendalam untuk memahami kebutuhan dan tujuan bisnis Anda
                        </p>
                    </div>

                    <div class="text-center">
                        <div class="w-16 h-16 bg-indigo-600 rounded-full flex items-center justify-center mb-4 mx-auto">
                            <span class="text-white text-xl font-bold">2</span>
                        </div>
                        <h3 class="text-xl font-bold mb-3">Perencanaan</h3>
                        <p class="text-gray-300">
                            Membuat roadmap dan strategi yang tepat untuk project Anda
                        </p>
                    </div>

                    <div class="text-center">
                        <div class="w-16 h-16 bg-indigo-600 rounded-full flex items-center justify-center mb-4 mx-auto">
                            <span class="text-white text-xl font-bold">3</span>
                        </div>
                        <h3 class="text-xl font-bold mb-3">Eksekusi</h3>
                        <p class="text-gray-300">
                            Implementasi dengan teknologi terbaru dan best practices
                        </p>
                    </div>

                    <div class="text-center">
                        <div class="w-16 h-16 bg-indigo-600 rounded-full flex items-center justify-center mb-4 mx-auto">
                            <span class="text-white text-xl font-bold">4</span>
                        </div>
                        <h3 class="text-xl font-bold mb-3">Support</h3>
                        <p class="text-gray-300">
                            Maintenance dan support berkelanjutan setelah project selesai
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-20 bg-indigo-600 text-white">
            <div class="mx-auto max-w-4xl text-center px-4 sm:px-6 lg:px-8">
                <h2 class="text-3xl md:text-4xl font-bold mb-6">Tertarik Bekerja Sama?</h2>
                <p class="text-xl mb-8 text-indigo-100">
                    Mari berdiskusi tentang ide project Anda dan bagaimana kami dapat membantu mewujudkannya
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <button class="bg-white text-indigo-600 px-8 py-3 rounded-lg hover:bg-gray-100 transition duration-300 font-semibold text-lg">
                        Hubungi Kami
                    </button>
                    <button class="border border-white text-white px-8 py-3 rounded-lg hover:bg-indigo-700 transition duration-300 font-semibold text-lg">
                        Lihat Portfolio
                    </button>
                </div>
            </div>
        </section>
    </main>

 @endsection
</div>
</body>
</html>