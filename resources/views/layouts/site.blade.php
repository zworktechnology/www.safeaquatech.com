<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Safe Aqua Tech | Water Purifier, Commercial Water Plant, Water Softener Dealers, Suppliers in Trichy | Water purification company in Tiruchirappalli, Tamil Nadu')</title>
    <meta name="author" content="Zwork Technology">
    <meta name="description" content="@yield('description', 'Shop now to find the best water purifier for your needs and experience pure, safe, and great-tasting water every day!')">
    <meta name="keywords" content="@yield('keywords', 'water softener, water softener for water tank, home water softener, water softener for house, water softener installation near me, water purifier for home, smart water purifier, house water purification system, how to choose water purifier for home, soft water conditioner, water conditioner for home, ro water plant, ro plant, reverse osmosis plant, water plant company near me, water purifier, water purifier machine, tap water purifier, near water purifier shop, RO installation near me, reverse osmosis filter for home, ro filter for home, water filter for hard water, water filter for home, iron removal filter, home filter system, drinking water filter near me, best water purifiers for home, uv water purifiers, water purifiers')">
    <meta name="theme-color" content="#0b1457">
    <link rel="shortcut icon" href="{{ asset('assets/frontend/images/favlogo.webp') }}">

    <meta property="og:type" content="website">
    <meta property="og:url" content="@yield('og_url', 'https://www.safeaquatech.com/')">
    <meta property="og:title" content="@yield('og_title', 'Your Health Matters: Prioritizing Wellness with Our Water Purifiers.')">
    <meta property="og:description" content="@yield('og_description', 'Shop now to find the best water purifier for your needs and experience pure, safe, and great-tasting water every day!')">
    <meta property="og:image" content="@yield('og_image', 'https://www.safeaquatech.com/assets/frontend/images/banner/banner2.webp')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Marcellus&family=Red+Hat+Text:wght@400..700&display=swap">
    <link rel="stylesheet" href="{{ asset('assets/site/site.css') }}?v={{ filemtime(public_path('assets/site/site.css')) }}">
    @stack('head')

    <!-- Google Tag Manager -->
    <script>
        (function(w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({ 'gtm.start': new Date().getTime(), event: 'gtm.js' });
            var f = d.getElementsByTagName(s)[0], j = d.createElement(s), dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src = 'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-PKG884Q7');
    </script>
    <!-- End Google Tag Manager -->
</head>

<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PKG884Q7" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->

    <a class="skip" href="#main">Skip to content</a>
    @php
        $whatsapp = 'https://api.whatsapp.com/send/?phone=%2B919344330043';
        $nav = ['index' => 'Home', 'about' => 'About', 'service' => 'Services', 'product' => 'Products', 'blog' => 'Blog', 'contact' => 'Contact'];
        $services = ['Domestic Water Purifier', 'Commercial Water Purifier', 'Industrial Water Purifier', 'Water Softener', 'Sand Filtration System', 'Water Conditioner', 'STP Plant', 'ETP Plant'];
        $solutions = [
            'water-purifier' => 'Water Purifier',
            'water-purifiers' => 'Water Purifiers',
            'water-purifier-for-home' => 'Water Purifier for Home',
            'water-filter-for-home' => 'Water Filter for Home',
            'water-softener' => 'Water Softener',
            'soft-water-conditioner' => 'Soft Water Conditioner',
            'ro-water-plant' => 'RO Water Plant',
            'ro-installation-near-me' => 'RO Installation',
        ];
    @endphp

    <header class="site-header at-top">
        <div class="bar">
            <nav id="site-nav" class="site-nav" aria-label="Main">
                @foreach ($nav as $name => $label)
                    <a href="{{ route($name) }}" @if (Route::is($name) || ($name === 'blog' && Route::is('read-blog'))) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
                <div class="nav-contact">
                    <a href="tel:+919344330043">+91 93443 30043</a>
                    <a href="mailto:info@safeaquatech.com">info@safeaquatech.com</a>
                    <span>Mannarpuram, Tiruchirapalli, Tamil Nadu</span>
                </div>
            </nav>
            <a class="logo" href="{{ route('index') }}"><img src="{{ asset('assets/frontend/images/logo.webp') }}" alt="Safe Aqua Tech – home" width="600" height="200"></a>
            <div class="header-side">
                <a class="header-tel" href="tel:+919344330043">+91 93443 30043</a>
                <a class="btn btn-primary" href="{{ $whatsapp }}" target="_blank" rel="noopener"><x-site.icon name="whatsapp" />Chat On WhatsApp</a>
                <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav" aria-label="Menu"><i></i><i></i></button>
            </div>
        </div>
    </header>

    <main id="main">
        @yield('content')
    </main>

    <footer class="site-footer">
        <x-site.waves class="shore" />
        <ul class="wrap footer-contact">
            <li><x-site.icon name="phone" /><a href="tel:+919344330043">+91 93443 30043</a></li>
            <li><x-site.icon name="mail" /><a href="mailto:info@safeaquatech.com">info@safeaquatech.com</a></li>
            <li><x-site.icon name="pin" /><span>Mannarpuram, Tiruchirapalli</span></li>
            <li><x-site.icon name="clock" /><span>Mon - Sat - 10.00 am - 7.00 pm</span></li>
        </ul>
        <div class="wrap footer-grid">
            <div>
                <h2>Services</h2>
                <ul>
                    @foreach ($services as $service)
                        <li><a href="{{ route('service') }}#{{ Str::slug($service) }}">{{ $service }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div class="footer-brand">
                <img src="{{ asset('assets/frontend/images/logo.webp') }}" alt="Safe Aqua Tech" width="600" height="200" loading="lazy">
                <nav aria-label="Useful Links">
                    @foreach ($nav as $name => $label)
                        <a href="{{ route($name) }}">{{ $label }}</a>
                    @endforeach
                </nav>
                <div class="social">
                    <a href="https://www.facebook.com/safeaquatech.official" target="_blank" rel="noopener" aria-label="Facebook"><x-site.icon name="facebook" /></a>
                    <a href="https://www.instagram.com/safeaquatech.official/" target="_blank" rel="noopener" aria-label="Instagram"><x-site.icon name="instagram" /></a>
                    <a href="https://www.youtube.com/@safeaquatech.official" target="_blank" rel="noopener" aria-label="YouTube"><x-site.icon name="youtube" /></a>
                </div>
            </div>
            <div>
                <h2>Solutions</h2>
                <ul>
                    @foreach ($solutions as $name => $label)
                        <li><a href="{{ route($name) }}">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </div>
        </div>
        <div class="footer-base">
            <x-site.waves />
            <div class="wrap">
                <p>Copyright © {{ date('Y') }} Safe Aqua Tech. All Rights Reserved</p>
                <p>Crafted by <a href="https://www.zworktechnology.com" target="_blank" rel="noopener">zworktechnology.com</a></p>
            </div>
        </div>
    </footer>

    <button class="to-top" type="button" aria-label="Back to top"><x-site.icon name="arrow" /></button>
    <a class="float-wa" href="{{ $whatsapp }}" target="_blank" rel="noopener" aria-label="Chat On WhatsApp"><x-site.icon name="whatsapp" /></a>

    <script src="{{ asset('assets/site/site.js') }}?v={{ filemtime(public_path('assets/site/site.js')) }}" defer></script>
    @stack('scripts')
</body>

</html>
