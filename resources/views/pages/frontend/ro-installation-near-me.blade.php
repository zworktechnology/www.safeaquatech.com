@extends('layouts.site')
@section('title', 'RO installation near me | Expert Solutions for Clean & Pure Water')
@section('description', 'Seeking RO installation near me? Look no further than local experts who guarantee efficient, affordable, and quality water purification solutions.')
@section('keywords', 'aquaguard water purifier trichy, water purifier in trichy, ro water purifier trichy, alkaline and copper water purifier, RO installation near me, reverse osmosis filter for home, ro filter for home')
@section('og_url', 'https://safeaquatech.com/ro-installation-near-me')
@section('og_title', 'Ro installation near me: Expert Services at Your Doorstep')
@section('og_description', 'Want the best RO installation near me? Choose local experts for efficient, affordable, and top-quality water purification solutions to ensure your family\'s safety.')
@section('og_image', 'https://www.safeaquatech.com/assets/frontend/img/ro-installation/1.webp')

@section('content')
    <section class="page-hero install">
        <x-site.pool />
        <div class="wrap">
            <div>
                <nav class="crumbs" aria-label="Breadcrumb">
                    <a href="{{ route('index') }}">Home</a>
                    <a href="{{ route('service') }}">Services</a>
                    <span aria-current="page">RO Installation</span>
                </nav>
                <h1>RO Installation</h1>
                <p class="lead">At Safe Aqua Tech, our team is dedicated to providing excellence in the installation of <a href="{{ route('water-purifiers') }}">water purifiers</a> and service. With our expertise and commitment to customer satisfaction, you can trust us to deliver the highest quality solutions for your water purification needs.</p>
                <div class="actions">
                    <a class="btn btn-primary" href="{{ route('contact') }}">Contact Us</a>
                    <a class="link" href="tel:+919344330043">+91 93443 30043</a>
                </div>
            </div>
            <div class="visit">
                <img src="{{ asset('assets/frontend/img/ro-installation/1.webp') }}" alt="Technician installing a water purifier" width="740" height="493" fetchpriority="high">
                <ul>
                    <li><x-site.icon name="pin" />Mannarpuram, Tiruchirapalli</li>
                    <li><x-site.icon name="clock" />Mon - Sat - 10.00 am - 7.00 pm</li>
                </ul>
            </div>
        </div>
        <x-site.waves class="shallows" />
    </section>

    <div class="solution">
        <section class="wrap">
            <h2 class="center">Our Experts Experience in Words</h2>
            <ul class="promises">
                <li>
                    <x-site.icon name="user" />
                    <h3>Experienced Professionals</h3>
                    <p>Our installation process is carried out by a team of experienced professionals who have a deep understanding of water purification technology. They will ensure that your water purifier is installed correctly and efficiently, minimizing any disruptions to your daily routine.</p>
                </li>
                <li class="team"><img src="{{ asset('assets/frontend/images/safe-aqua-tech-technician.webp') }}" alt="Safe Aqua Tech technician fitting a water filter system" width="864" height="1152" loading="lazy"></li>
                <li>
                    <x-site.icon name="wrench" />
                    <h3>Prompt and Reliable Service</h3>
                    <p>In addition to installation, our team is always ready to provide prompt and <a href="{{ route('service') }}">reliable service</a> for your water purifier. Whether it's routine maintenance, filter replacement, or troubleshooting, we will be there to address any concerns and keep your water purifier functioning at its best.</p>
                </li>
                <li>
                    <x-site.icon name="chat" />
                    <h3>Personalized Service</h3>
                    <p>We pride ourselves on offering personalized service and strive to exceed your expectations. Our team is trained to provide clear and helpful explanations about your water purifier, ensuring that you have a comprehensive understanding of its features and operation.</p>
                </li>
                <li>
                    <x-site.icon name="drop" />
                    <h3>Clean and Safe Drinking Water</h3>
                    <p>We believe in the importance of clean and safe drinking water for every household. That's why we are committed to delivering excellence in water purifier installation and service, so you can enjoy peace of mind knowing that your water is purified to the highest standards.</p>
                </li>
            </ul>
        </section>
    </div>

    <x-site.cta title="Contact Us">Mannarpuram, Tiruchirapalli. Mon - Sat - 10.00 am - 7.00 pm</x-site.cta>
@endsection
