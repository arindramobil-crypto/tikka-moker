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
