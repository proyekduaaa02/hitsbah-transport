@php
    $fullTitle = trim($__env->yieldContent('full_title'));
    $sectionTitle = trim($__env->yieldContent('title'));
    $pageTitle = $fullTitle !== ''
        ? $fullTitle
        : ($sectionTitle !== '' ? $sectionTitle.' | HITSBAH Transport' : 'HITSBAH Transport | Aksesoris & Pemasangan Mobil');
@endphp
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $pageTitle }}</title>
<meta name="description" content="@yield('meta_description', \Illuminate\Support\Str::limit($site['deskripsi'], 150))">
<meta name="theme-color" content="#ffffff">
<meta name="application-name" content="{{ $site['site_name'] }}">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-title" content="{{ $site['site_name'] }}">
<meta property="og:title" content="{{ $pageTitle }}">
<meta property="og:description" content="@yield('meta_description', \Illuminate\Support\Str::limit($site['deskripsi'], 150))">
<meta property="og:type" content="website">
<link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
<link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">
<link rel="apple-touch-icon" href="{{ asset('favicon.png') }}?v=2">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Kanit:ital,wght@0,500;0,600;0,700;0,800;1,600;1,700;1,800;1,900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
<script>document.documentElement.classList.add('js');</script>
@vite(['resources/css/app.css', 'resources/js/app.js'])
