@props([
    'title' => null,
    'description' => null,
    'image' => null,
    'type' => 'website',
    'canonical' => null,
])

@php
    use App\Models\Setting;

    $omkName = Setting::get('omk_name', 'Orang Muda Katolik');
    $parishName = Setting::get('parish_name');
    $fullName = $parishName ? "{$omkName} {$parishName}" : $omkName;
    $metaTitle = $title ? "{$title} — {$fullName}" : $fullName.' — Komunitas Orang Muda Katolik';
    $metaDescription = $description
        ? \Illuminate\Support\Str::limit(strip_tags($description), 155)
        : Setting::get('description', 'Situs resmi komunitas Orang Muda Katolik: kabar terbaru, agenda kegiatan, pengumuman, dokumentasi, dan kanal evaluasi umat.');
    $canonicalUrl = $canonical ?? url()->current();
    $shareImage = $image ?: Setting::imageUrl('logo');
    $logo = Setting::imageUrl('logo');
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="search-fallback" content="{{ route('berita.index') }}">

    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">

    <meta property="og:type" content="{{ $type }}">
    <meta property="og:site_name" content="{{ $fullName }}">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:locale" content="id_ID">
    @if ($shareImage)
        <meta property="og:image" content="{{ $shareImage }}">
    @endif
    <meta name="twitter:card" content="{{ $shareImage ? 'summary_large_image' : 'summary' }}">

    @if ($logo)
        <link rel="icon" href="{{ $logo }}" type="image/png">
    @endif

    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=lora:400,500,600,700|plus-jakarta-sans:400,500,600,700&display=swap">

    @php($palette = array_merge(Setting::paletteVariables(), Setting::contrastVariables(), Setting::themeAliases()))
    <style>:root{@foreach ($palette as $name => $value){{ $name }}:{{ $value }};@endforeach}</style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('head')
</head>
<body class="min-h-screen bg-ivory font-sans text-ink antialiased">
    <a href="#konten-utama" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded focus:bg-forest focus:px-4 focus:py-2 focus:text-sm focus:text-ivory-contrast">
        Lompat ke konten utama
    </a>

    <x-layout.header />

    <main id="konten-utama">
        {{ $slot }}
    </main>

    <x-layout.footer />

    @stack('scripts')
</body>
</html>
