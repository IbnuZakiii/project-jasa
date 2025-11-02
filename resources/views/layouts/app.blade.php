<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Creative Studio')</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50 text-gray-900">

    {{-- Navbar --}}
    @include('layouts.navbar')

    {{-- Konten halaman --}}
    <main class="min-h-screen">
        @yield('content')
    </main>

    {{-- Footer (opsional) --}}
    @includeWhen(View::exists('layouts.footer'), 'layouts.footer')

</body>
</html>
