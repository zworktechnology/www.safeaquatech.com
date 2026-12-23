<section class="brands" aria-label="Brands we work with">
    <div class="wrap">
        <p class="brands-title">Worldwide Trusted Brands</p>
        <ul>
            @foreach (['Opor', 'Alkara Water Solutions', 'Kent Mineral RO', 'Aquaguard', 'Livpure'] as $i => $brand)
                <li><img src="{{ asset('assets/frontend/images/brand/' . ($i + 1) . '.png') }}" alt="{{ $brand }}" width="143" height="42" loading="lazy"></li>
            @endforeach
        </ul>
    </div>
</section>
