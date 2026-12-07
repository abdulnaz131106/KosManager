<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('judul', 'KosManager')</title>
    <meta name="description" content="@yield('deskripsi', 'Sistem Informasi Penyewaan dan Pembayaran Kos')">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body>
    @yield('konten')

    @stack('scripts')
</body>
</html>
