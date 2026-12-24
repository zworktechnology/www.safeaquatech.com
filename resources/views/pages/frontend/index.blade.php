@extends('layouts.site')
@section('title', 'Water Purifier Sales and Service | Trusted Provider for Purifiers')
@section('keywords', 'aquaguard water purifier trichy, water purifier in trichy, ro water purifier trichy, hard water filter for house, hard water softener, water softener for bathing, alkara water softener, alkara water softener reviews, alkaline and copper water purifier, water softener, water softener for water tank, home water softener, water softener for house, water softener installation near me, water purifier for home, smart water purifier, house water purification system, how to choose water purifier for home, soft water conditioner, water conditioner for home, ro water plant, ro plant, reverse osmosis plant, water plant company near me, water purifier, water purifier machine, tap water purifier, near water purifier shop, RO installation near me, reverse osmosis filter for home, ro filter for home, water filter for hard water, water filter for home, iron removal filter, home filter system, drinking water filter near me, best water purifiers for home, uv water purifiers, water purifiers')

@php
    $services = [
        'Domestic Water Purifier',
        'Commercial Water Purifier',
        'Industrial Water Purifier',
        'Water Softener',
        'Sand Filtration System',
        'Water Conditioner',
        'STP Plant',
        'ETP Plant',
    ];
    $voices = [
        1 => 'Water tastes incredible! Safe Aqua Tech is a game-changer. No more strange taste. One satisfied customer!',
        2 => "Never had it this easy. Safe Aqua Tech's purifier delivery simplifies life. Water's a breeze.",
        3 => "Healthy habit now! Our family adores Safe Aqua Tech's purifier. It's a hit, for me and them!",
        4 => "Water concerns vanished. Safe Aqua Tech's purifier has us covered. Clear, clean water, no fuss.",
        5 => "Made the switch and loving it. Safe Aqua Tech's purifier is refreshing and reliable. Two thumbs up!",
        6 => "Clean water made simple. Safe Aqua Tech's purifier delivery is seamless, water's excellent. Recommending to buddies!",
    ];
@endphp

@section('content')
    <section class="hero">
        <x-site.pool />
        <div class="hero-grid">
            <h1><span>H<sub>2</sub>O<br> At Its</span> <span>Purified<br> Form</span></h1>
            <img class="hero-product" src="{{ asset('assets/frontend/images/hero-water-treatment.webp') }}"
                srcset="{{ asset('assets/frontend/images/hero-water-treatment-420.webp') }} 420w, {{ asset('assets/frontend/images/hero-water-treatment-560.webp') }} 560w, {{ asset('assets/frontend/images/hero-water-treatment-700.webp') }} 700w, {{ asset('assets/frontend/images/hero-water-treatment-840.webp') }} 840w, {{ asset('assets/frontend/images/hero-water-treatment.webp') }} 1122w"
                sizes="(max-width: 800px) min(84vw, 360px), clamp(270px, min(38vw, 66svh), 580px)" alt="Safe Aqua Tech D Soft water softeners and filters" width="1122" height="1255" fetchpriority="high">
            <p class="lead"><b>Welcome to Safe Aqua Tech</b><br>Embrace the Refreshing Difference. Elevate Your Hydration with Safe Aqua Tech's Premium Water purifier. Experience Purity in Every Sip</p>
            <div class="actions">
                <a class="btn btn-primary" href="{{ route('contact') }}">Contact Us</a>
                <a class="link" href="{{ route('about') }}">Learn More</a>
            </div>
        </div>
    </section>

    <x-site.stats />

    <section class="section">
        <div class="wrap">
            <div class="opening">
                <h2>Your Complete Water Purification Hub!</h2>
                <p class="lead">Looking for clean, healthy drinking water at home or for your business? We are your trusted partner for all your water treatment needs. We offer a comprehensive range of services and products, including:</p>
            </div>
        </div>
        <div class="depths">
            <article class="depth open">
                <h3><button type="button" aria-expanded="true">Domestic Water Purifiers</button></h3>
                <p>From RO systems and UV purifiers to smart water purifiers, we have the perfect solution for your home, ensuring safe and delicious drinking water for your family.</p>
                <img src="{{ asset('assets/frontend/images/service/1.webp') }}" alt="" width="169" height="307" loading="lazy">
            </article>
            <article class="depth">
                <h3><button type="button" aria-expanded="false">Water Softeners</button></h3>
                <p>Hard water can damage appliances and leave residue. Our <a href="{{ route('water-softener') }}">water softeners</a> eliminate these problems, providing soft, gentle water for your entire home.</p>
                <img class="tall" src="{{ asset('assets/frontend/images/service/softener-system.webp') }}" alt="" width="730" height="1152" loading="lazy">
            </article>
            <article class="depth">
                <h3><button type="button" aria-expanded="false">Industrial Water Treatment Plants</button></h3>
                <p>We design and install customized water treatment plants for industrial applications, ensuring your water meets all regulatory standards.</p>
                <img class="wide" src="{{ asset('assets/frontend/images/service/industrial-plant.webp') }}" alt="" width="893" height="721" loading="lazy">
            </article>
        </div>
        <div class="wrap">
            <div class="guide">
                <div class="guide-text">
                    <h2>Expert Guidance on Choosing Water Purifiers</h2>
                    <p>Confused about how to choose the best water purifier for home? Our water purifier guide provides detailed insights to help you make an informed decision. From selecting the right reverse osmosis filter for home to understanding the benefits of a reverse osmosis plant, we cover it all.</p>
                    <a class="btn btn-primary" href="{{ route('water-purifiers') }}">Water purifier guide <x-site.icon name="arrow" /></a>
                </div>
                <img src="{{ asset('assets/frontend/images/safe-aqua-tech-technician.webp') }}" alt="Safe Aqua Tech technician installing D Soft water filters on a house wall" width="864" height="1152" loading="lazy">
            </div>
        </div>
    </section>

    <section class="section served">
        <div class="wrap">
            <h2 class="center">Water Served in Style</h2>
            <ul class="served-list">
                @foreach ($services as $i => $service)
                    <li><a href="{{ route('service') }}#{{ Str::slug($service) }}">
                        <span class="niche"><img src="{{ asset('assets/frontend/images/service/served-' . ($i + 1) . '.webp') }}" alt="" width="600" height="700" loading="lazy"></span>
                        <span>{{ $service }}</span>
                    </a></li>
                @endforeach
            </ul>
        </div>
    </section>

    <x-site.about years="14+" />

    <section class="section work">
        <div class="wrap work-grid">
            <button class="video" type="button" data-youtube="mQ3S2zU6BOo" aria-label="Play the video: How Sand Filtration Works">
                <img src="{{ asset('assets/frontend/images/video-sand-filtration.webp') }}" alt="" width="720" height="1280" loading="lazy">
                <span class="play"><x-site.icon name="play" /></span>
            </button>
            <div>
                <h2>Crafting Pure Solutions<br> Our Method in Motion</h2>
                <ul class="flow">
                    <li>
                        <x-site.icon name="filter" />
                        <h3>Cutting-Edge Technology</h3>
                        <p>Elevate water purity with the latest innovations, setting new benchmarks for pristine water solutions.</p>
                    </li>
                    <li>
                        <x-site.icon name="drop" />
                        <h3>Purification Journey</h3>
                        <p>By meticulously filtering, we <a href="{{ route('water-purifier') }}">eliminate impurities</a>, assuring each sip meets the highest safety standards.</p>
                    </li>
                </ul>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="wrap advanced">
            <div class="lab">
                <div>
                    <h2>Advanced Water Treatment Solutions</h2>
                    <p class="lead">For industrial or home needs, our industrial water treatment solutions ensure high efficiency and reliability. We specialize for testing <b>(22 water molecular test)</b> the water for which kind of purifying process is suitable for the each &amp; every customer and installation of reverse osmosis plant, and water softener systems for home or business.</p>
                </div>
                <p class="lab-count"><strong>22</strong> water molecular test</p>
                <div class="tubes" aria-hidden="true">
                    @for ($i = 0; $i < 22; $i++)
                        <i style="--fill: {{ round(58 + 26 * sin($i * 0.75)) }}%; --wait: -{{ $i * 0.35 }}s"></i>
                    @endfor
                </div>
            </div>
            <div class="needs">
                <div>
                    <p>Explore a range of water purification solutions to fit your needs. Aquaguard water purifier Trichy offer reliable options, including RO water purifier in Trichy models for comprehensive filtration.</p>
                    <img src="{{ asset('assets/frontend/images/product/1.2.webp') }}" alt="" width="169" height="307" loading="lazy">
                </div>
                <div>
                    <p>Looking to tackle hard water issues? Consider a hard water filter for house or a hard water softener. These can improve everything from water softener for bathing to the performance of your appliances. Intrigued by the benefits of softened water? Research the Alkara water softener and read Alkara water softener reviews.</p>
                    <img src="{{ asset('assets/frontend/images/product/4.1.webp') }}" alt="" width="169" height="307" loading="lazy">
                </div>
                <div>
                    <p>Thinking about an alkaline and copper water purifier? We can help you to find the perfect fit for your home in Trichy! Let's ensure you have access to clean, healthy water.</p>
                    <img src="{{ asset('assets/frontend/images/product/1.7.webp') }}" alt="" width="169" height="307" loading="lazy">
                </div>
            </div>
            <ul class="checks">
                <li><x-site.icon name="check" /><span><strong>Wide range of products and services</strong> We cater to all your water treatment needs, from domestic to industrial applications.</span></li>
                <li><x-site.icon name="check" /><span><strong>Expert advice</strong> Our team of experienced professionals will help you choose the right solution for your specific requirements.</span></li>
                <li><x-site.icon name="check" /><span><strong>Quality &amp; Reliability</strong> We only use top-quality products and provide reliable installation and maintenance services.</span></li>
            </ul>
            <div class="covered">
                <p>Whether you need a reliable water purifier for home or a <a href="{{ route('soft-water-conditioner') }}">soft water conditioner</a> for enhanced water quality, we have you covered.</p>
                <p>Our range includes advanced water conditioners specifically for home use, ensuring that every drop of water you use is clean, safe, and free from impurities. With our expertise in water purification, we offer a wide selection of water purifiers to suit your needs.</p>
            </div>
        </div>
    </section>

    <section class="section voices">
        <div class="wrap">
            <h2 class="center">Hear What Our Customer Says</h2>
            <div class="voice-wall" tabindex="0" role="group" aria-label="Customer reviews">
                @foreach ($voices as $i => $voice)
                    <figure>
                        <x-site.icon name="quote" />
                        <blockquote>{{ $voice }}</blockquote>
                        <figcaption>
                            <img src="{{ asset('assets/frontend/img/testimonials/' . $i . '.webp') }}" alt="" width="600" height="600" loading="lazy">
                            Happy Customer
                        </figcaption>
                    </figure>
                @endforeach
            </div>
            <div class="voice-nav" hidden>
                <button type="button" data-step="-1" aria-label="Previous review"><x-site.icon name="arrow" /></button>
                <div class="voice-dots">
                    @foreach ($voices as $i => $voice)
                        <button type="button" aria-label="Show review {{ $i }}"></button>
                    @endforeach
                </div>
                <button type="button" data-step="1" aria-label="Next review"><x-site.icon name="arrow" /></button>
            </div>
        </div>
    </section>

    <x-site.brands />

    <x-site.cta title="Contact us today">Learn more about our products and services, and let us help you find the perfect water purifier or water treatment solution for your needs!</x-site.cta>
@endsection
