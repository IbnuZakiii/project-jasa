<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')
    <title>CreativeStudio - Layanan Kami</title>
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
            <h1 class="text-4xl md:text-5xl font-bold tracking-tight text-gray-900 mb-4">Layanan Kami</h1>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Temukan solusi kreatif terbaik untuk kebutuhan bisnis digital Anda
            </p>
        </div>
    </header>

    <main>
        <!-- Services Section -->
        <section class="py-20 bg-white">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-12">
                    <!-- Web Development Service -->
                    <div class="bg-gradient-to-br from-indigo-50 to-white rounded-2xl p-8 shadow-lg border border-indigo-100">
                        <div class="w-20 h-20 bg-indigo-100 rounded-2xl flex items-center justify-center mb-6">
                            <i class="fas fa-code text-3xl text-indigo-600"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Web Development</h3>
                        <p class="text-gray-600 mb-6 text-lg">
                            Website profesional dan responsive yang membantu bisnis Anda tumbuh di era digital.
                        </p>
                        <ul class="text-gray-600 space-y-3 mb-8">
                            <li class="flex items-center text-lg">
                                <i class="fas fa-check text-indigo-600 mr-3"></i>
                                Website Company Profile
                            </li>
                            <li class="flex items-center text-lg">
                                <i class="fas fa-check text-indigo-600 mr-3"></i>
                                E-commerce & CMS
                            </li>
                            <li class="flex items-center text-lg">
                                <i class="fas fa-check text-indigo-600 mr-3"></i>
                                Web Application
                            </li>
                            <li class="flex items-center text-lg">
                                <i class="fas fa-check text-indigo-600 mr-3"></i>
                                SEO Optimization
                            </li>
                        </ul>
                        <div class="bg-indigo-600 text-white px-6 py-3 rounded-lg inline-block hover:bg-indigo-700 transition duration-300 font-semibold">
                            Mulai dari Rp 2.500.000
                        </div>
                    </div>

                    <!-- Graphic Design Service -->
                    <div class="bg-gradient-to-br from-pink-50 to-white rounded-2xl p-8 shadow-lg border border-pink-100">
                        <div class="w-20 h-20 bg-pink-100 rounded-2xl flex items-center justify-center mb-6">
                            <i class="fas fa-palette text-3xl text-pink-600"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Graphic Design</h3>
                        <p class="text-gray-600 mb-6 text-lg">
                            Desain visual yang menarik dan profesional untuk memperkuat brand identity Anda.
                        </p>
                        <ul class="text-gray-600 space-y-3 mb-8">
                            <li class="flex items-center text-lg">
                                <i class="fas fa-check text-pink-600 mr-3"></i>
                                Logo & Branding Package
                            </li>
                            <li class="flex items-center text-lg">
                                <i class="fas fa-check text-pink-600 mr-3"></i>
                                Social Media Design
                            </li>
                            <li class="flex items-center text-lg">
                                <i class="fas fa-check text-pink-600 mr-3"></i>
                                Marketing Materials
                            </li>
                            <li class="flex items-center text-lg">
                                <i class="fas fa-check text-pink-600 mr-3"></i>
                                UI/UX Design
                            </li>
                        </ul>
                        <div class="bg-pink-600 text-white px-6 py-3 rounded-lg inline-block hover:bg-pink-700 transition duration-300 font-semibold">
                            Mulai dari Rp 1.500.000
                        </div>
                    </div>

                    <!-- Video Editing Service -->
                    <div class="bg-gradient-to-br from-blue-50 to-white rounded-2xl p-8 shadow-lg border border-blue-100">
                        <div class="w-20 h-20 bg-blue-100 rounded-2xl flex items-center justify-center mb-6">
                            <i class="fas fa-video text-3xl text-blue-600"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Video Editing</h3>
                        <p class="text-gray-600 mb-6 text-lg">
                            Produksi video kreatif yang engaging untuk berbagai platform digital.
                        </p>
                        <ul class="text-gray-600 space-y-3 mb-8">
                            <li class="flex items-center text-lg">
                                <i class="fas fa-check text-blue-600 mr-3"></i>
                                Commercial Video
                            </li>
                            <li class="flex items-center text-lg">
                                <i class="fas fa-check text-blue-600 mr-3"></i>
                                Social Media Content
                            </li>
                            <li class="flex items-center text-lg">
                                <i class="fas fa-check text-blue-600 mr-3"></i>
                                Corporate Video
                            </li>
                            <li class="flex items-center text-lg">
                                <i class="fas fa-check text-blue-600 mr-3"></i>
                                Motion Graphics
                            </li>
                        </ul>
                        <div class="bg-blue-600 text-white px-6 py-3 rounded-lg inline-block hover:bg-blue-700 transition duration-300 font-semibold">
                            Mulai dari Rp 1.000.000
                        </div>
                    </div>

                    <!-- Photography Service -->
                    <div class="bg-gradient-to-br from-amber-50 to-white rounded-2xl p-8 shadow-lg border border-amber-100">
                        <div class="w-20 h-20 bg-amber-100 rounded-2xl flex items-center justify-center mb-6">
                            <i class="fas fa-camera text-3xl text-amber-600"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Photography</h3>
                        <p class="text-gray-600 mb-6 text-lg">
                            Jasa fotografi profesional untuk menangkap momen dan produk terbaik Anda.
                        </p>
                        <ul class="text-gray-600 space-y-3 mb-8">
                            <li class="flex items-center text-lg">
                                <i class="fas fa-check text-amber-600 mr-3"></i>
                                Product Photography
                            </li>
                            <li class="flex items-center text-lg">
                                <i class="fas fa-check text-amber-600 mr-3"></i>
                                Event Photography
                            </li>
                            <li class="flex items-center text-lg">
                                <i class="fas fa-check text-amber-600 mr-3"></i>
                                Commercial Shoot
                            </li>
                            <li class="flex items-center text-lg">
                                <i class="fas fa-check text-amber-600 mr-3"></i>
                                Photo Editing
                            </li>
                        </ul>
                        <div class="bg-amber-600 text-white px-6 py-3 rounded-lg inline-block hover:bg-amber-700 transition duration-300 font-semibold">
                            Mulai dari Rp 1.200.000
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Pricing Comparison -->
        <section class="py-20 bg-gray-100">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Paket Layanan</h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        Pilih paket yang sesuai dengan kebutuhan bisnis Anda
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <!-- Basic Package -->
                    <div class="bg-white rounded-2xl p-8 shadow-lg text-center">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Basic</h3>
                        <div class="text-4xl font-bold text-indigo-600 mb-6">Rp 1.5JT</div>
                        <ul class="text-gray-600 space-y-3 mb-8">
                            <li>Website Sederhana</li>
                            <li>5 Halaman</li>
                            <li>Responsive Design</li>
                            <li>Support 1 Bulan</li>
                        </ul>
                        <button class="w-full bg-gray-200 text-gray-800 px-6 py-3 rounded-lg hover:bg-gray-300 transition duration-300 font-semibold">
                            Pilih Paket
                        </button>
                    </div>

                    <!-- Professional Package -->
                    <div class="bg-white rounded-2xl p-8 shadow-lg text-center border-2 border-indigo-600 relative">
                        <div class="absolute -top-4 left-1/2 transform -translate-x-1/2">
                            <span class="bg-indigo-600 text-white px-4 py-1 rounded-full text-sm font-semibold">POPULER</span>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Professional</h3>
                        <div class="text-4xl font-bold text-indigo-600 mb-6">Rp 3.5JT</div>
                        <ul class="text-gray-600 space-y-3 mb-8">
                            <li>Website Profesional</li>
                            <li>10 Halaman</li>
                            <li>CMS Included</li>
                            <li>SEO Basic</li>
                            <li>Support 3 Bulan</li>
                        </ul>
                        <button class="w-full bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition duration-300 font-semibold">
                            Pilih Paket
                        </button>
                    </div>

                    <!-- Business Package -->
                    <div class="bg-white rounded-2xl p-8 shadow-lg text-center">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Business</h3>
                        <div class="text-4xl font-bold text-indigo-600 mb-6">Rp 6JT</div>
                        <ul class="text-gray-600 space-y-3 mb-8">
                            <li>E-commerce Website</li>
                            <li>Unlimited Pages</li>
                            <li>Payment Gateway</li>
                            <li>Advanced SEO</li>
                            <li>Support 6 Bulan</li>
                        </ul>
                        <button class="w-full bg-gray-200 text-gray-800 px-6 py-3 rounded-lg hover:bg-gray-300 transition duration-300 font-semibold">
                            Pilih Paket
                        </button>
                    </div>

                    <!-- Custom Package -->
                    <div class="bg-white rounded-2xl p-8 shadow-lg text-center">
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Custom</h3>
                        <div class="text-4xl font-bold text-indigo-600 mb-6">Custom</div>
                        <ul class="text-gray-600 space-y-3 mb-8">
                            <li>Tailored Solution</li>
                            <li>Semua Fitur</li>
                            <li>Dedicated Team</li>
                            <li>Priority Support</li>
                            <li>Maintenance</li>
                        </ul>
                        <button class="w-full bg-gray-200 text-gray-800 px-6 py-3 rounded-lg hover:bg-gray-300 transition duration-300 font-semibold">
                            Konsultasi
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-20 bg-indigo-600 text-white">
            <div class="mx-auto max-w-4xl text-center px-4 sm:px-6 lg:px-8">
                <h2 class="text-3xl md:text-4xl font-bold mb-6">Ready to Start Your Project?</h2>
                <p class="text-xl mb-8 text-indigo-100">
                    Mari diskusikan ide Anda dan kami akan membantu mewujudkannya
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

@endsection
</div>
</body>
</html>