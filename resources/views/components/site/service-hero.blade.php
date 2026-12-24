{{--
    Top of a service page: the offer on the left, a picture with the visit details on the right.
    fit: null crops the picture to fill, "whole" shows all of it (pictures with writing),
    "tall" stands an upright picture on a tint, "cut" tints a product shot on white
--}}
@props(['title', 'image', 'alt', 'width', 'height', 'heading' => null, 'fit' => null])
<section class="page-hero service-hero">
    <x-site.pool />
    <div class="wrap">
        <div>
            <nav class="crumbs" aria-label="Breadcrumb">
                <a href="{{ route('index') }}">Home</a>
                <a href="{{ route('service') }}">Services</a>
                <span aria-current="page">{{ $title }}</span>
            </nav>
            <h1>{{ $title }}</h1>
            @if ($heading)
                <h2>{{ $heading }}</h2>
            @endif
            <p class="lead">{{ $slot }}</p>
            <div class="actions">
                <a class="btn btn-primary" href="{{ route('contact') }}">Contact Us</a>
                <a class="link" href="tel:+919344330043">+91 93443 30043</a>
            </div>
        </div>
        <div class="visit">
            <figure class="{{ $fit }}"><img src="{{ asset('assets/frontend/' . $image) }}" alt="{{ $alt }}" width="{{ $width }}" height="{{ $height }}" fetchpriority="high"></figure>
            <ul>
                <li><x-site.icon name="pin" />Mannarpuram, Tiruchirapalli</li>
                <li><x-site.icon name="clock" />Mon - Sat - 10.00 am - 7.00 pm</li>
            </ul>
        </div>
    </div>
    <x-site.waves class="shallows" />
</section>
