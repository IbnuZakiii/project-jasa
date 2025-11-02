<!-- resources/views/settings.blade.php -->
@extends('layouts.app')

@section('title', 'Settings - Creative Studio')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Settings</h1>
            <p class="mt-2 text-gray-600">Kelola pengaturan akun dan preferensi Anda</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Sidebar Navigation -->
            <div class="lg:col-span-1">
                <nav class="space-y-1 bg-white rounded-lg shadow-sm p-4 sticky top-8">
                    <a href="#profile" class="flex items-center px-3 py-2 text-sm font-medium text-gray-900 rounded-md bg-indigo-50 border border-indigo-100 transition duration-300">
                        <i class="fas fa-user-circle mr-3 text-indigo-600 w-4 text-center"></i>
                        Profil Saya
                    </a>
                    <a href="#security" class="flex items-center px-3 py-2 text-sm font-medium text-gray-600 rounded-md hover:bg-gray-50 hover:text-gray-900 transition duration-300">
                        <i class="fas fa-shield-alt mr-3 text-gray-400 w-4 text-center"></i>
                        Keamanan
                    </a>
                    <a href="#preferences" class="flex items-center px-3 py-2 text-sm font-medium text-gray-600 rounded-md hover:bg-gray-50 hover:text-gray-900 transition duration-300">
                        <i class="fas fa-cog mr-3 text-gray-400 w-4 text-center"></i>
                        Preferensi
                    </a>
                    <a href="#notifications" class="flex items-center px-3 py-2 text-sm font-medium text-gray-600 rounded-md hover:bg-gray-50 hover:text-gray-900 transition duration-300">
                        <i class="fas fa-bell mr-3 text-gray-400 w-4 text-center"></i>
                        Notifikasi
                    </a>
                    <a href="#billing" class="flex items-center px-3 py-2 text-sm font-medium text-gray-600 rounded-md hover:bg-gray-50 hover:text-gray-900 transition duration-300">
                        <i class="fas fa-credit-card mr-3 text-gray-400 w-4 text-center"></i>
                        Pembayaran
                    </a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="lg:col-span-3 space-y-8">
                <!-- Profile Section -->
                <section id="profile" class="bg-white shadow rounded-lg overflow-hidden">
                    <div class="px-6 py-5 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">
                            <i class="fas fa-user-circle mr-2 text-indigo-600"></i>
                            Profil Saya
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">Kelola informasi profil Anda</p>
                    </div>
                    <div class="p-6">
                        <form action="{{ route('settings') }}" method="POST">
                            @csrf
                            @method('PUT')
                            
                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                <!-- Profile Photo -->
                                <div class="md:col-span-2">
                                    <div class="flex items-center space-x-6">
                                        <div class="shrink-0">
                                            <div class="relative">
                                                <img class="h-20 w-20 rounded-full object-cover border-2 border-gray-300" 
                                                     src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=6366f1&color=fff" 
                                                     alt="Profile photo">
                                                <button type="button" class="absolute bottom-0 right-0 bg-indigo-600 text-white p-1.5 rounded-full shadow-sm hover:bg-indigo-700 transition duration-300">
                                                    <i class="fas fa-camera text-xs"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <div>
                                            <button type="button" class="text-sm font-medium text-indigo-600 hover:text-indigo-500 transition duration-300">
                                                Ubah foto
                                            </button>
                                            <p class="text-xs text-gray-500 mt-1">JPG, GIF atau PNG. Maksimal 2MB.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Name -->
                                <div>
                                    <label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                                    <input type="text" name="name" id="name" value="{{ auth()->user()->name }}" 
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm py-2.5 px-3"
                                           placeholder="Masukkan nama lengkap">
                                </div>

                                <!-- Email -->
                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                                    <input type="email" name="email" id="email" value="{{ auth()->user()->email }}" 
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm py-2.5 px-3"
                                           placeholder="Masukkan alamat email">
                                </div>

                                <!-- Phone -->
                                <div>
                                    <label for="phone" class="block text-sm font-medium text-gray-700">Nomor Telepon</label>
                                    <input type="tel" name="phone" id="phone" value="{{ auth()->user()->phone ?? '' }}" 
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm py-2.5 px-3"
                                           placeholder="Masukkan nomor telepon">
                                </div>

                                <!-- Company -->
                                <div>
                                    <label for="company" class="block text-sm font-medium text-gray-700">Perusahaan</label>
                                    <input type="text" name="company" id="company" value="{{ auth()->user()->company ?? '' }}" 
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm py-2.5 px-3"
                                           placeholder="Masukkan nama perusahaan">
                                </div>

                                <!-- Bio -->
                                <div class="md:col-span-2">
                                    <label for="bio" class="block text-sm font-medium text-gray-700">Bio</label>
                                    <textarea id="bio" name="bio" rows="3" 
                                              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm py-2.5 px-3"
                                              placeholder="Ceritakan sedikit tentang diri Anda">{{ auth()->user()->bio ?? '' }}</textarea>
                                </div>
                            </div>

                            <div class="mt-6 flex justify-end">
                                <button type="submit" 
                                        class="bg-indigo-600 text-white px-5 py-2.5 rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-300 font-medium">
                                    Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </section>

                <!-- Security Section -->
                <section id="security" class="bg-white shadow rounded-lg overflow-hidden">
                    <div class="px-6 py-5 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">
                            <i class="fas fa-shield-alt mr-2 text-indigo-600"></i>
                            Keamanan Akun
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">Perbarui kata sandi dan pengaturan keamanan</p>
                    </div>
                    <div class="p-6">
                        <form action="{{ route('password.update') }}" method="POST">
                            @csrf
                            @method('PUT')
                            
                            <div class="space-y-4">
                                <div>
                                    <label for="current_password" class="block text-sm font-medium text-gray-700">Kata Sandi Saat Ini</label>
                                    <div class="mt-1 relative">
                                        <input type="password" name="current_password" id="current_password" 
                                               class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm py-2.5 px-3 pr-10"
                                               placeholder="Masukkan kata sandi saat ini">
                                        <button type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-500" onclick="togglePassword('current_password')">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </div>

                                <div>
                                    <label for="new_password" class="block text-sm font-medium text-gray-700">Kata Sandi Baru</label>
                                    <div class="mt-1 relative">
                                        <input type="password" name="new_password" id="new_password" 
                                               class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm py-2.5 px-3 pr-10"
                                               placeholder="Masukkan kata sandi baru">
                                        <button type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-500" onclick="togglePassword('new_password')">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </div>

                                <div>
                                    <label for="new_password_confirmation" class="block text-sm font-medium text-gray-700">Konfirmasi Kata Sandi Baru</label>
                                    <div class="mt-1 relative">
                                        <input type="password" name="new_password_confirmation" id="new_password_confirmation" 
                                               class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm py-2.5 px-3 pr-10"
                                               placeholder="Konfirmasi kata sandi baru">
                                        <button type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-500" onclick="togglePassword('new_password_confirmation')">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-6 flex justify-end">
                                <button type="submit" 
                                        class="bg-indigo-600 text-white px-5 py-2.5 rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-300 font-medium">
                                    Perbarui Kata Sandi
                                </button>
                            </div>
                        </form>
                    </div>
                </section>

                <!-- Preferences Section -->
                <section id="preferences" class="bg-white shadow rounded-lg overflow-hidden">
                    <div class="px-6 py-5 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">
                            <i class="fas fa-cog mr-2 text-indigo-600"></i>
                            Preferensi
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">Atur preferensi aplikasi</p>
                    </div>
                    <div class="p-6">
                        <div class="space-y-6">
                            <!-- Language -->
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="text-sm font-medium text-gray-900">Bahasa</h4>
                                    <p class="text-sm text-gray-500">Pilih bahasa yang Anda inginkan</p>
                                </div>
                                <select class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm py-2 px-3">
                                    <option>Bahasa Indonesia</option>
                                    <option>English</option>
                                </select>
                            </div>

                            <!-- Timezone -->
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="text-sm font-medium text-gray-900">Zona Waktu</h4>
                                    <p class="text-sm text-gray-500">Atur zona waktu Anda</p>
                                </div>
                                <select class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm py-2 px-3">
                                    <option>WIB (UTC+7)</option>
                                    <option>WITA (UTC+8)</option>
                                    <option>WIT (UTC+9)</option>
                                </select>
                            </div>

                            <!-- Theme -->
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="text-sm font-medium text-gray-900">Tema</h4>
                                    <p class="text-sm text-gray-500">Pilih tema aplikasi</p>
                                </div>
                                <div class="flex space-x-2">
                                    <button type="button" class="px-3 py-2 text-sm font-medium rounded-md bg-indigo-100 text-indigo-700 border border-indigo-200">
                                        Terang
                                    </button>
                                    <button type="button" class="px-3 py-2 text-sm font-medium rounded-md bg-gray-100 text-gray-700 border border-gray-200 hover:bg-gray-200">
                                        Gelap
                                    </button>
                                    <button type="button" class="px-3 py-2 text-sm font-medium rounded-md bg-gray-100 text-gray-700 border border-gray-200 hover:bg-gray-200">
                                        Sistem
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end">
                            <button type="button" 
                                    class="bg-indigo-600 text-white px-5 py-2.5 rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-300 font-medium">
                                Simpan Preferensi
                            </button>
                        </div>
                    </div>
                </section>

                <!-- Notifications Section -->
                <section id="notifications" class="bg-white shadow rounded-lg overflow-hidden">
                    <div class="px-6 py-5 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">
                            <i class="fas fa-bell mr-2 text-indigo-600"></i>
                            Notifikasi
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">Kelola cara Anda menerima notifikasi</p>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            <!-- Email Notifications -->
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="text-sm font-medium text-gray-900">Notifikasi Email</h4>
                                    <p class="text-sm text-gray-500">Terima notifikasi melalui email</p>
                                </div>
                                <button type="button" class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent bg-indigo-600 transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2" role="switch" aria-checked="true">
                                    <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out translate-x-5"></span>
                                </button>
                            </div>

                            <!-- Push Notifications -->
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="text-sm font-medium text-gray-900">Notifikasi Push</h4>
                                    <p class="text-sm text-gray-500">Terima notifikasi push di browser</p>
                                </div>
                                <button type="button" class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent bg-gray-200 transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2" role="switch" aria-checked="false">
                                    <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out translate-x-0"></span>
                                </button>
                            </div>

                            <!-- Project Updates -->
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="text-sm font-medium text-gray-900">Pembaruan Project</h4>
                                    <p class="text-sm text-gray-500">Dapatkan pembaruan tentang project Anda</p>
                                </div>
                                <button type="button" class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent bg-indigo-600 transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2" role="switch" aria-checked="true">
                                    <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out translate-x-5"></span>
                                </button>
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end">
                            <button type="button" 
                                    class="bg-indigo-600 text-white px-5 py-2.5 rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-300 font-medium">
                                Simpan Pengaturan
                            </button>
                        </div>
                    </div>
                </section>

                <!-- Danger Zone -->
                <section class="bg-white shadow rounded-lg overflow-hidden border border-red-200">
                    <div class="px-6 py-5 border-b border-red-200 bg-red-50">
                        <h3 class="text-lg font-medium text-red-800">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            Zona Berbahaya
                        </h3>
                        <p class="mt-1 text-sm text-red-600">Tindakan ini tidak dapat dibatalkan</p>
                    </div>
                    <div class="p-6">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                            <div class="mb-4 sm:mb-0">
                                <h4 class="text-sm font-medium text-gray-900">Hapus Akun</h4>
                                <p class="text-sm text-gray-500">Setelah menghapus akun, semua data akan hilang permanen</p>
                            </div>
                            <button type="button" 
                                    class="inline-flex items-center px-4 py-2 border border-red-300 text-sm font-medium rounded-md text-red-700 bg-white hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition duration-300">
                                <i class="fas fa-trash-alt mr-2"></i>
                                Hapus Akun Saya
                            </button>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</div>

<script>
// Toggle password visibility
function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    const type = field.getAttribute('type') === 'password' ? 'text' : 'password';
    field.setAttribute('type', type);
    
    // Toggle eye icon
    const icon = field.parentNode.querySelector('i');
    if (type === 'text') {
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Toggle switch functionality
document.querySelectorAll('[role="switch"]').forEach(switchElement => {
    switchElement.addEventListener('click', function() {
        const isChecked = this.getAttribute('aria-checked') === 'true';
        this.setAttribute('aria-checked', !isChecked);
        
        if (!isChecked) {
            this.classList.remove('bg-gray-200');
            this.classList.add('bg-indigo-600');
            this.querySelector('span').classList.add('translate-x-5');
            this.querySelector('span').classList.remove('translate-x-0');
        } else {
            this.classList.remove('bg-indigo-600');
            this.classList.add('bg-gray-200');
            this.querySelector('span').classList.remove('translate-x-5');
            this.querySelector('span').classList.add('translate-x-0');
        }
    });
});

// Smooth scroll for navigation
document.querySelectorAll('nav a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        
        // Remove active class from all links
        document.querySelectorAll('nav a').forEach(link => {
            link.classList.remove('bg-indigo-50', 'border', 'border-indigo-100', 'text-gray-900');
            link.classList.add('text-gray-600', 'hover:bg-gray-50', 'hover:text-gray-900');
        });
        
        // Add active class to clicked link
        this.classList.remove('text-gray-600', 'hover:bg-gray-50', 'hover:text-gray-900');
        this.classList.add('bg-indigo-50', 'border', 'border-indigo-100', 'text-gray-900');
        
        const targetId = this.getAttribute('href');
        const targetElement = document.querySelector(targetId);
        
        if (targetElement) {
            window.scrollTo({
                top: targetElement.offsetTop - 100,
                behavior: 'smooth'
            });
        }
    });
});
</script>

<style>
/* Custom scroll behavior for better UX */
html {
    scroll-behavior: smooth;
}

/* Active section highlighting */
section {
    scroll-margin-top: 100px;
}
</style>
@endsection