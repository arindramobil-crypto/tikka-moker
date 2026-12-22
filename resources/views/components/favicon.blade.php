@php
    $faviconUrl = !empty($siteSettings['site_logo'])
        ? asset('storage/' . $siteSettings['site_logo'])
        : asset('favicon.svg');
    $faviconType = !empty($siteSettings['site_logo'])
        ? null
        : 'image/svg+xml';
@endphp
<link rel="icon" @if($faviconType) type="{{ $faviconType }}" @endif href="{{ $faviconUrl }}">
<link rel="shortcut icon" href="{{ $faviconUrl }}">
<link rel="apple-touch-icon" href="{{ $faviconUrl }}">
<link rel="manifest" href="{{ asset('manifest.json') }}">
<meta name="theme-color" content="#071636">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="apple-mobile-web-app-title" content="MGMP TI-KKA">
