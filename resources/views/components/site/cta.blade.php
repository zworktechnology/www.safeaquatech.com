@props(['title'])
<section class="cta">
    <div class="wrap">
        <div>
            <h2>{{ $title }}</h2>
            <p class="lead">{{ $slot }}</p>
        </div>
        <div class="actions">
            <a class="btn btn-light" href="{{ route('contact') }}">Contact Us</a>
            <a class="btn btn-ghost" href="tel:+919344330043"><x-site.icon name="phone" />+91 93443 30043</a>
        </div>
    </div>
</section>
