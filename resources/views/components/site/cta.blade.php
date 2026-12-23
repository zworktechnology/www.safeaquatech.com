@props(['title'])
<section class="cta">
    <x-site.pool />
    <div class="wrap">
        <h2>{{ $title }}</h2>
        <p class="lead">{{ $slot }}</p>
        <div class="actions">
            <a class="btn btn-primary" href="{{ route('contact') }}">Contact Us</a>
            <a class="link" href="tel:+919344330043">+91 93443 30043</a>
        </div>
    </div>
</section>
