<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#151737">
    <meta name="description" content="Portal Aplikasi JMM — Pusat akses aplikasi digital terpadu PT Jaya Mukti Mandiri.">
    <title>@yield('title', config('portal.company.portal_name')) — {{ config('portal.company.name') }}</title>

    <link rel="icon" type="image/png" href="{{ asset(config('portal.company.logo')) }}">
    <link rel="apple-touch-icon" href="{{ asset(config('portal.company.logo')) }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    @php
    $isProduction = app()->environment('production');
    $manifestPath = $isProduction ? '../public_html/build/manifest.json' : public_path('build/manifest.json');
    @endphp

    @if ($isProduction && file_exists($manifestPath))
    @php
    $manifest = json_decode(file_get_contents($manifestPath), true);
    @endphp
    <link rel="stylesheet" href="{{ config('app.url') }}/build/{{ $manifest['resources/css/app.css']['file'] }}">
    <script type="module" src="{{ config('app.url') }}/build/{{ $manifest['resources/js/app.js']['file'] }}"></script>
    @else
    @viteReactRefresh
    @vite(['resources/js/app.js', 'resources/css/app.css'])
    @endif
</head>

<body class="min-h-screen flex flex-col bg-slate-50 text-slate-900 overflow-x-hidden">
    @yield('content')
</body>

</html>