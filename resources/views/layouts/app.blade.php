<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Amare — Template Undangan Digital Pernikahan')</title>

    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400;1,500&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">

    {{-- Vite CSS & JS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{--
        PENTING: @stack('head') untuk inline <style> dari halaman auth (Login, Register)
        yang menggunakan @push('head').
        @stack('styles') untuk inline <style> dari Dashboard dan halaman lain
        yang menggunakan @push('styles').
        Keduanya harus ada agar CSS tiap halaman terpanggil dengan benar.
    --}}
    @stack('head')
    @stack('styles')
</head>
<body>

    @yield('content')

    @stack('scripts')
</body>
</html>