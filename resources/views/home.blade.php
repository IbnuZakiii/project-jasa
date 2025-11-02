<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')
    <title> </title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
<div class="min-h-full">
    <!-- Include Navbar -->
    @extends('layouts.app')

    @section('content')
   
    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-gray-900 to-indigo-900 text-white">
        <div class="mx-auto max-w-7xl px-4 py-24 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h1 class="text-4xl md:text-6xl font-bold mb-6">
                        Solusi Digital
                        <span class="text-indigo-400">Terlengkap</span>
                        untuk Bisnis Anda
                    </h1>
                    <p class="text-xl text-gray-300 mb-8">
                        Dari website profesional, desain menawan, hingga fotografi berkualitas - kami siap membawa bisnis Anda ke level berikutnya.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <button class="bg-indigo-600 text-white px-8 py-3 rounded-lg hover:bg-indigo-700 transition duration-300 font-semibold text-lg">
                            Mulai Project
                        </button>
                         <a href="{{ route('portofolio') }}" 
                        <button class="border border-white text-white px-8 py-3 rounded-lg hover:bg-white hover:text-gray-900 transition duration-300 font-semibold text-lg">
                            Lihat Portfolio>
                        </button>
                        </a>
                    </div>
                </div>
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                         alt="Creative Studio" 
                         class="rounded-2xl shadow-2xl">
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="py-20 bg-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Layanan Kami</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Berbagai solusi kreatif untuk memenuhi kebutuhan digital bisnis Anda
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Web Development -->
                <div class="bg-gray-50 rounded-2xl p-8 hover:shadow-xl transition duration-300 border border-gray-200">
                    <div class="w-16 h-16 bg-indigo-100 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-code text-2xl text-indigo-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Web Development</h3>
                    <p class="text-gray-600 mb-4">
                        Website profesional, responsive, dan SEO-friendly untuk bisnis Anda.
                    </p>
                    <ul class="text-gray-600 space-y-2">
                        <li class="flex items-center">
                            <i class="fas fa-check text-indigo-600 mr-2"></i>
                            Website Company Profile
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-indigo-600 mr-2"></i>
                            E-commerce & CMS
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-indigo-600 mr-2"></i>
                            Web Application
                        </li>
                    </ul>
                </div>

                <!-- Graphic Design -->
                <div class="bg-gray-50 rounded-2xl p-8 hover:shadow-xl transition duration-300 border border-gray-200">
                    <div class="w-16 h-16 bg-pink-100 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-palette text-2xl text-pink-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Graphic Design</h3>
                    <p class="text-gray-600 mb-4">
                        Desain visual yang menarik dan profesional untuk brand Anda.
                    </p>
                    <ul class="text-gray-600 space-y-2">
                        <li class="flex items-center">
                            <i class="fas fa-check text-pink-600 mr-2"></i>
                            Logo & Branding
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-pink-600 mr-2"></i>
                            Social Media Design
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-pink-600 mr-2"></i>
                            Marketing Materials
                        </li>
                    </ul>
                </div>

                <!-- Video Editing -->
                <div class="bg-gray-50 rounded-2xl p-8 hover:shadow-xl transition duration-300 border border-gray-200">
                    <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-video text-2xl text-blue-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Video Editing</h3>
                    <p class="text-gray-600 mb-4">
                        Produksi video kreatif untuk konten digital dan iklan.
                    </p>
                    <ul class="text-gray-600 space-y-2">
                        <li class="flex items-center">
                            <i class="fas fa-check text-blue-600 mr-2"></i>
                            Commercial Video
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-blue-600 mr-2"></i>
                            Social Media Content
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-blue-600 mr-2"></i>
                            Corporate Video
                        </li>
                    </ul>
                </div>

                <!-- Photography -->
                <div class="bg-gray-50 rounded-2xl p-8 hover:shadow-xl transition duration-300 border border-gray-200">
                    <div class="w-16 h-16 bg-amber-100 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-camera text-2xl text-amber-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Photography</h3>
                    <p class="text-gray-600 mb-4">
                        Jasa fotografi profesional untuk berbagai kebutuhan.
                    </p>
                    <ul class="text-gray-600 space-y-2">
                        <li class="flex items-center">
                            <i class="fas fa-check text-amber-600 mr-2"></i>
                            Product Photography
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-amber-600 mr-2"></i>
                            Event Photography
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-amber-600 mr-2"></i>
                            Commercial Shoot
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Portfolio Section -->
    <section class="py-20 bg-gray-900 text-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Portfolio Kami</h2>
                <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                    Beberapa project yang telah kami kerjakan dengan penuh dedikasi
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="relative group overflow-hidden rounded-2xl">
                    <img src="https://images.unsplash.com/photo-1556656793-08538906a9f8?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" 
                         alt="Web Design" 
                         class="w-full h-64 object-cover group-hover:scale-110 transition duration-300">
                    <div class="absolute inset-0 bg-black bg-opacity-50 opacity-0 group-hover:opacity-100 transition duration-300 flex items-center justify-center">
                        <span class="text-white font-semibold text-lg">Web Development</span>
                    </div>
                </div>
                
                <div class="relative group overflow-hidden rounded-2xl">
                    <img src="https://images.unsplash.com/photo-1558655146-9f40138edfeb?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" 
                         alt="Graphic Design" 
                         class="w-full h-64 object-cover group-hover:scale-110 transition duration-300">
                    <div class="absolute inset-0 bg-black bg-opacity-50 opacity-0 group-hover:opacity-100 transition duration-300 flex items-center justify-center">
                        <span class="text-white font-semibold text-lg">Graphic Design</span>
                    </div>
                </div>
                
                <div class="relative group overflow-hidden rounded-2xl">
                    <img src="https://images.unsplash.com/photo-1542744095-291d1f67b221?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" 
                         alt="Photography" 
                         class="w-full h-64 object-cover group-hover:scale-110 transition duration-300">
                    <div class="absolute inset-0 bg-black bg-opacity-50 opacity-0 group-hover:opacity-100 transition duration-300 flex items-center justify-center">
                        <span class="text-white font-semibold text-lg">Photography</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-indigo-600 text-white">
        <div class="mx-auto max-w-4xl text-center px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl md:text-4xl font-bold mb-6">Siap Meningkatkan Bisnis Anda?</h2>
            <p class="text-xl mb-8 text-indigo-100">
                Mari berdiskusi tentang project Anda dan kami akan membantu mewujudkannya
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <button class="bg-white text-indigo-600 px-8 py-3 rounded-lg hover:bg-gray-100 transition duration-300 font-semibold text-lg">
                    Hubungi Kami
                </button>
                <button class="border border-white text-white px-8 py-3 rounded-lg hover:bg-indigo-700 transition duration-300 font-semibold text-lg">
                    Konsultasi Gratis
                </button>
            </div>
        </div>
    </section>

@endsection
</div>
</body>
</html>