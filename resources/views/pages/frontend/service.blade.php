@extends('layouts.site')

@section('content')
    <x-site.page-hero title="Services" />

    <section class="section" style="padding-top: 3rem">
        <div class="wrap service-list">
            <article class="service" id="domestic-water-purifier">
                <img src="{{ asset('assets/frontend/images/service/1.webp') }}" alt="Domestic Water Purifier" width="169" height="307" loading="lazy">
                <div>
                    <h2>Domestic Water Purifier</h2>
                    <p>Experience pure hydration at home with our advanced domestic water purifier. Safeguard your family's health by enjoying crystal-clear water, free from contaminants and impurities.</p>
                    <a class="more" href="{{ route('water-purifier-for-home') }}">Learn More <x-site.icon name="arrow" /></a>
                </div>
            </article>
            <article class="service" id="commercial-water-purifier">
                <img src="{{ asset('assets/frontend/images/service/2.webp') }}" alt="Commercial Water Purifier" width="169" height="307" loading="lazy">
                <div>
                    <h2>Commercial Water Purifier</h2>
                    <p>Elevate your business standards with our commercial water purifier service. Ensure the highest quality water for your establishment, promoting health and satisfaction among your customers and employees.</p>
                    <a class="more" href="{{ route('water-purifier') }}">Learn More <x-site.icon name="arrow" /></a>
                </div>
            </article>
            <article class="service" id="industrial-water-purifier">
                <img src="{{ asset('assets/frontend/images/service/3.webp') }}" alt="Industrial Water Purifier" width="169" height="307" loading="lazy">
                <div>
                    <h2>Industrial Water Purifier</h2>
                    <p>Optimize industrial processes with our cutting-edge water purifier service. Enhance efficiency and reliability by ensuring a constant supply of purified water for your industrial operations.</p>
                    <a class="more" href="{{ route('ro-water-plant') }}">Learn More <x-site.icon name="arrow" /></a>
                </div>
            </article>
            <article class="service" id="water-softener">
                <img src="{{ asset('assets/frontend/images/service/4.webp') }}" alt="Water Softener" width="169" height="307" loading="lazy">
                <div>
                    <h2>Water Softener</h2>
                    <p>Transform your water quality with our premium water softener – we are the authorized dealer of Alkara, ensuring top-notch solutions for a smoother and gentler water experience.</p>
                    <a class="more" href="{{ route('water-softener') }}">Learn More <x-site.icon name="arrow" /></a>
                </div>
            </article>
            <article class="service" id="sand-filtration-system">
                <img src="{{ asset('assets/frontend/images/service/5.webp') }}" alt="Sand Filtration System" width="169" height="307" loading="lazy">
                <div>
                    <h2>Sand Filtration System</h2>
                    <p>Revitalize your water quality with our sand filtration system. Engineered for purity, it removes impurities, providing clean and clear water. Trust us for efficient and reliable filtration solutions.</p>
                    <a class="more" href="{{ route('contact') }}">Contact Us <x-site.icon name="arrow" /></a>
                </div>
            </article>
            <article class="service" id="water-conditioner">
                <img src="{{ asset('assets/frontend/images/service/6.webp') }}" alt="Water Conditioner" width="169" height="307" loading="lazy">
                <div>
                    <h2>Water Conditioner</h2>
                    <p>Experience the luxury of softened water with our advanced water conditioner service. Say goodbye to hard water issues, and enjoy the benefits of silky-smooth, conditioned water at home.</p>
                    <a class="more" href="{{ route('soft-water-conditioner') }}">Learn More <x-site.icon name="arrow" /></a>
                </div>
            </article>
            <article class="service" id="stp-plant">
                <img src="{{ asset('assets/frontend/images/service/7.webp') }}" alt="STP Plant" width="169" height="307" loading="lazy">
                <div>
                    <h2>STP Plant</h2>
                    <p>Ensure eco-friendly wastewater treatment with our STP Plant service. We deliver efficient solutions for sustainable water management, promoting environmental responsibility for a cleaner future.</p>
                    <a class="more" href="{{ route('contact') }}">Contact Us <x-site.icon name="arrow" /></a>
                </div>
            </article>
            <article class="service" id="etp-plant">
                <img src="{{ asset('assets/frontend/images/service/8.webp') }}" alt="ETP Plant" width="169" height="307" loading="lazy">
                <div>
                    <h2>ETP Plant</h2>
                    <p>Elevate your environmental stewardship with our ETP Plant service. We provide tailored solutions for effective industrial wastewater treatment, ensuring compliance and sustainability for your business.</p>
                    <a class="more" href="{{ route('contact') }}">Contact Us <x-site.icon name="arrow" /></a>
                </div>
            </article>
        </div>
    </section>

    <x-site.cta title="Contact Us">Mannarpuram, Tiruchirapalli. Mon - Sat - 10.00 am - 7.00 pm</x-site.cta>
@endsection
