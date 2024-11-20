<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Home</title>
    
    <!-- Add this to the <head> section of your layout -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    
    <!-- Tailwind -->
    @vite('resources/css/app.css')
    {{-- Vanilla CSS --}}
    @vite('resources/css/style.css')
    <!-- Font Awesome 6.0+ CDN -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- AlpineJS -->
    <script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.x.x/dist/alpine.min.js" defer></script>
    <!-- JQuery-->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Leaflet JS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
    
    <!-- Leaflet plugin zoombar -->
    <link rel="stylesheet" href="{{ asset('assets/zoombar-plugin/src/leaflet.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/zoombar-plugin/build/L.Control.ZoomBar.css') }}">
    <script src="{{ asset('assets/zoombar-plugin/src/leaflet.js') }}"></script>
    <script src="{{ asset('assets/zoombar-plugin/build/L.Control.ZoomBar.js') }}"></script>

    @livewireStyles
</head>
<body>
    @yield('content')
