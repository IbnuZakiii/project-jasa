<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')
    <title>CreativeStudio - Portfolio Teknisi</title>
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
            <h1 class="text-4xl md:text-5xl font-bold tracking-tight text-gray-900 mb-4">Portfolio Tim Kami</h1>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Lihat karya-karya terbaik dari tim profesional kami di berbagai bidang
            </p>
        </div>
    </header>

    <main>
        <!-- Filter Section -->
        <section class="py-8 bg-white border-b">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex flex-wrap justify-center gap-4">
                    <button class="filter-btn active bg-indigo-600 text-white px-6 py-2 rounded-full hover:bg-indigo-700 transition duration-300 font-medium" data-filter="all">
                        Semua
                    </button>
                    <button class="filter-btn bg-gray-200 text-gray-700 px-6 py-2 rounded-full hover:bg-gray-300 transition duration-300 font-medium" data-filter="web">
                        Web Development
                    </button>
                    <button class="filter-btn bg-gray-200 text-gray-700 px-6 py-2 rounded-full hover:bg-gray-300 transition duration-300 font-medium" data-filter="design">
                        Graphic Design
                    </button>
                    <button class="filter-btn bg-gray-200 text-gray-700 px-6 py-2 rounded-full hover:bg-gray-300 transition duration-300 font-medium" data-filter="video">
                        Video Editing
                    </button>
                    <button class="filter-btn bg-gray-200 text-gray-700 px-6 py-2 rounded-full hover:bg-gray-300 transition duration-300 font-medium" data-filter="photo">
                        Photography
                    </button>
                </div>
            </div>
        </section>

        <!-- Portfolio Grid -->
        <section class="py-20 bg-white">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="portfolio-grid">
                    
                    <!-- Web Development Portfolio -->
                    <div class="portfolio-item web group">
                        <div class="bg-gray-50 rounded-2xl p-6 hover:shadow-xl transition duration-300 border border-gray-200">
                            <div class="flex items-center mb-4">
                                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&h=100&q=80" 
                                     alt="Budi Santoso" 
                                     class="w-12 h-12 rounded-full object-cover">
                                <div class="ml-4">
                                    <h3 class="font-bold text-gray-900">Budi Santoso</h3>
                                    <p class="text-indigo-600 text-sm">Web Developer</p>
                                </div>
                            </div>
                            <img src="https://images.unsplash.com/photo-1556656793-08538906a9f8?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&h=300&q=80" 
                                 alt="E-commerce Website" 
                                 class="w-full h-48 object-cover rounded-lg mb-4">
                            <h4 class="text-xl font-bold text-gray-900 mb-2">TokoOnline Store</h4>
                            <p class="text-gray-600 mb-4">Website e-commerce dengan payment gateway terintegrasi dan admin panel lengkap.</p>
                            <div class="flex flex-wrap gap-2 mb-4">
                                <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-sm">Laravel</span>
                                <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-sm">Vue.js</span>
                                <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-sm">MySQL</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-500">Selesai: Jan 2024</span>
                                <a href="#" class="text-indigo-600 hover:text-indigo-800 font-medium">Lihat Detail →</a>
                            </div>
                        </div>
                    </div>

                    <div class="portfolio-item web group">
                        <div class="bg-gray-50 rounded-2xl p-6 hover:shadow-xl transition duration-300 border border-gray-200">
                            <div class="flex items-center mb-4">
                                <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&h=100&q=80" 
                                     alt="Ahmad Rizki" 
                                     class="w-12 h-12 rounded-full object-cover">
                                <div class="ml-4">
                                    <h3 class="font-bold text-gray-900">Ahmad Rizki</h3>
                                    <p class="text-indigo-600 text-sm">Full Stack Developer</p>
                                </div>
                            </div>
                            <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&h=300&q=80" 
                                 alt="Company Profile" 
                                 class="w-full h-48 object-cover rounded-lg mb-4">
                            <h4 class="text-xl font-bold text-gray-900 mb-2">PT. Maju Jaya Abadi</h4>
                            <p class="text-gray-600 mb-4">Website company profile modern dengan CMS custom dan optimasi SEO.</p>
                            <div class="flex flex-wrap gap-2 mb-4">
                                <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-sm">WordPress</span>
                                <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-sm">PHP</span>
                                <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-sm">JavaScript</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-500">Selesai: Des 2023</span>
                                <a href="#" class="text-indigo-600 hover:text-indigo-800 font-medium">Lihat Detail →</a>
                            </div>
                        </div>
                    </div>

                    <!-- Graphic Design Portfolio -->
                    <div class="portfolio-item design group">
                        <div class="bg-gray-50 rounded-2xl p-6 hover:shadow-xl transition duration-300 border border-gray-200">
                            <div class="flex items-center mb-4">
                                <img src="https://images.unsplash.com/photo-1494790108755-2616b612b786?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&h=100&q=80" 
                                     alt="Sarah Wijaya" 
                                     class="w-12 h-12 rounded-full object-cover">
                                <div class="ml-4">
                                    <h3 class="font-bold text-gray-900">Sarah Wijaya</h3>
                                    <p class="text-pink-600 text-sm">Graphic Designer</p>
                                </div>
                            </div>
                            <img src="https://images.unsplash.com/photo-1558655146-9f40138edfeb?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&h=300&q=80" 
                                 alt="Brand Identity" 
                                 class="w-full h-48 object-cover rounded-lg mb-4">
                            <h4 class="text-xl font-bold text-gray-900 mb-2">Kopi Santai Branding</h4>
                            <p class="text-gray-600 mb-4">Package lengkap brand identity termasuk logo, packaging, dan social media kit.</p>
                            <div class="flex flex-wrap gap-2 mb-4">
                                <span class="bg-pink-100 text-pink-800 px-3 py-1 rounded-full text-sm">Logo Design</span>
                                <span class="bg-pink-100 text-pink-800 px-3 py-1 rounded-full text-sm">Branding</span>
                                <span class="bg-pink-100 text-pink-800 px-3 py-1 rounded-full text-sm">Packaging</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-500">Selesai: Feb 2024</span>
                                <a href="#" class="text-pink-600 hover:text-pink-800 font-medium">Lihat Detail →</a>
                            </div>
                        </div>
                    </div>

                    <div class="portfolio-item design group">
                        <div class="bg-gray-50 rounded-2xl p-6 hover:shadow-xl transition duration-300 border border-gray-200">
                            <div class="flex items-center mb-4">
                                <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&h=100&q=80" 
                                     alt="Maya Sari" 
                                     class="w-12 h-12 rounded-full object-cover">
                                <div class="ml-4">
                                    <h3 class="font-bold text-gray-900">Maya Sari</h3>
                                    <p class="text-pink-600 text-sm">UI/UX Designer</p>
                                </div>
                            </div>
                            <img src="https://images.unsplash.com/photo-1561070791-2526d30994b5?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&h=300&q=80" 
                                 alt="Mobile App Design" 
                                 class="w-full h-48 object-cover rounded-lg mb-4">
                            <h4 class="text-xl font-bold text-gray-900 mb-2">Finance Mobile App</h4>
                            <p class="text-gray-600 mb-4">UI/UX design untuk aplikasi mobile banking dengan user experience yang optimal.</p>
                            <div class="flex flex-wrap gap-2 mb-4">
                                <span class="bg-pink-100 text-pink-800 px-3 py-1 rounded-full text-sm">UI Design</span>
                                <span class="bg-pink-100 text-pink-800 px-3 py-1 rounded-full text-sm">UX Research</span>
                                <span class="bg-pink-100 text-pink-800 px-3 py-1 rounded-full text-sm">Prototyping</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-500">Selesai: Mar 2024</span>
                                <a href="#" class="text-pink-600 hover:text-pink-800 font-medium">Lihat Detail →</a>
                            </div>
                        </div>
                    </div>

                    <!-- Video Editing Portfolio -->
                    <div class="portfolio-item video group">
                        <div class="bg-gray-50 rounded-2xl p-6 hover:shadow-xl transition duration-300 border border-gray-200">
                            <div class="flex items-center mb-4">
                                <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&h=100&q=80" 
                                     alt="Rio Pratama" 
                                     class="w-12 h-12 rounded-full object-cover">
                                <div class="ml-4">
                                    <h3 class="font-bold text-gray-900">Rio Pratama</h3>
                                    <p class="text-blue-600 text-sm">Video Editor</p>
                                </div>
                            </div>
                            <div class="relative">
                                <img src="https://images.unsplash.com/photo-1536240478700-b869070f9279?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&h=300&q=80" 
                                     alt="Commercial Video" 
                                     class="w-full h-48 object-cover rounded-lg mb-4">
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <div class="bg-black bg-opacity-50 rounded-full p-4">
                                        <i class="fas fa-play text-white text-2xl"></i>
                                    </div>
                                </div>
                            </div>
                            <h4 class="text-xl font-bold text-gray-900 mb-2">TV Commercial - Sport Shoes</h4>
                            <p class="text-gray-600 mb-4">Video commercial 30 detik untuk produk sepatu olahraga dengan motion graphics.</p>
                            <div class="flex flex-wrap gap-2 mb-4">
                                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">After Effects</span>
                                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">Premiere Pro</span>
                                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">Motion Graphics</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-500">Selesai: Jan 2024</span>
                                <a href="#" class="text-blue-600 hover:text-blue-800 font-medium">Lihat Detail →</a>
                            </div>
                        </div>
                    </div>

                    <!-- Photography Portfolio -->
                    <div class="portfolio-item photo group">
                        <div class="bg-gray-50 rounded-2xl p-6 hover:shadow-xl transition duration-300 border border-gray-200">
                            <div class="flex items-center mb-4">
                                <img src="https://images.unsplash.com/photo-1522075469751-3a6694fb2f61?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&h=100&q=80" 
                                     alt="Dewi Lestari" 
                                     class="w-12 h-12 rounded-full object-cover">
                                <div class="ml-4">
                                    <h3 class="font-bold text-gray-900">Dewi Lestari</h3>
                                    <p class="text-amber-600 text-sm">Photographer</p>
                                </div>
                            </div>
                            <img src="https://images.unsplash.com/photo-1542744095-291d1f67b221?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&h=300&q=80" 
                                 alt="Product Photography" 
                                 class="w-full h-48 object-cover rounded-lg mb-4">
                            <h4 class="text-xl font-bold text-gray-900 mb-2">Beauty Product Shoot</h4>
                            <p class="text-gray-600 mb-4">Sesi foto produk kosmetik dengan lighting professional dan editing high-end.</p>
                            <div class="flex flex-wrap gap-2 mb-4">
                                <span class="bg-amber-100 text-amber-800 px-3 py-1 rounded-full text-sm">Product Photo</span>
                                <span class="bg-amber-100 text-amber-800 px-3 py-1 rounded-full text-sm">Studio Shoot</span>
                                <span class="bg-amber-100 text-amber-800 px-3 py-1 rounded-full text-sm">Photo Editing</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-500">Selesai: Feb 2024</span>
                                <a href="#" class="text-amber-600 hover:text-amber-800 font-medium">Lihat Detail →</a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-20 bg-indigo-600 text-white">
            <div class="mx-auto max-w-4xl text-center px-4 sm:px-6 lg:px-8">
                <h2 class="text-3xl md:text-4xl font-bold mb-6">Tertarik Dengan Karya Kami?</h2>
                <p class="text-xl mb-8 text-indigo-100">
                    Mari diskusikan project Anda dan biarkan tim profesional kami mewujudkannya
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
    </main> 
</div>
@endsection
<script>
// Filter Portfolio
document.addEventListener('DOMContentLoaded', function() {
    const filterBtns = document.querySelectorAll('.filter-btn');
    const portfolioItems = document.querySelectorAll('.portfolio-item');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // Remove active class from all buttons
            filterBtns.forEach(b => b.classList.remove('active', 'bg-indigo-600', 'text-white'));
            filterBtns.forEach(b => b.classList.add('bg-gray-200', 'text-gray-700'));
            
            // Add active class to clicked button
            this.classList.remove('bg-gray-200', 'text-gray-700');
            this.classList.add('active', 'bg-indigo-600', 'text-white');
            
            const filter = this.getAttribute('data-filter');
            
            portfolioItems.forEach(item => {
                if (filter === 'all' || item.classList.contains(filter)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
});
</script>
</body>
</html>