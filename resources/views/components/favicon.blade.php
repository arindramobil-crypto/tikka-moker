@php
    $hasLogo = !empty($siteSettings['site_logo']);
    $faviconUrl = $hasLogo
        ? asset('storage/' . $siteSettings['site_logo'])
        : asset('favicon.svg');
    $faviconExt = $hasLogo ? strtolower(pathinfo($siteSettings['site_logo'], PATHINFO_EXTENSION)) : 'svg';
    $faviconType = match ($faviconExt) {
        'png' => 'image/png',
        'jpg', 'jpeg' => 'image/jpeg',
        'webp' => 'image/webp',
        default => 'image/svg+xml',
    };
    $manifestVer = $hasLogo ? substr(md5($siteSettings['site_logo']), 0, 8) : '1';
@endphp
<link rel="icon" type="{{ $faviconType }}" href="{{ $faviconUrl }}">
<link rel="shortcut icon" href="{{ $faviconUrl }}">
<link rel="apple-touch-icon" href="{{ $faviconUrl }}">
<link rel="manifest" href="{{ route('manifest', ['v' => $manifestVer]) }}">
<meta name="theme-color" content="#071636">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="apple-mobile-web-app-title" content="MGMP TI-KKA">
<script>
    (function () {
        try {
            const theme = localStorage.getItem('mgmp_theme');
            if (theme === 'dark') {
                document.documentElement.classList.add('dark');
            }
        } catch (e) {}
    })();
    window.toggleMgmpTheme = function () {
        const isDark = document.documentElement.classList.toggle('dark');
        try {
            localStorage.setItem('mgmp_theme', isDark ? 'dark' : 'light');
        } catch (e) {}
        window.dispatchEvent(new CustomEvent('mgmp-theme-changed', { detail: isDark }));
    };
    if ('serviceWorker' in navigator && (location.protocol === 'https:' || location.hostname === 'localhost' || location.hostname === '127.0.0.1')) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('/sw.js').catch(() => {});
        });
    }
</script>
