<section class="brands" aria-label="Brands we work with">
    <h2 class="wrap center">Worldwide Trusted Brands</h2>
    {{-- The list is repeated so the strip can loop without a gap; screen readers get it once --}}
    <div class="brands-strip">
        <div class="brands-track">
            @for ($copy = 0; $copy < 4; $copy++)
                <ul @if ($copy) aria-hidden="true" @endif>
                    @foreach (['Opor', 'Alkara Water Solutions', 'Kent Mineral RO', 'Aquaguard', 'Livpure'] as $i => $brand)
                        <li><img src="{{ asset('assets/frontend/images/brand/' . ($i + 1) . '.webp') }}" alt="{{ $copy ? '' : $brand }}" width="480" height="200"></li>
                    @endforeach
                </ul>
            @endfor
        </div>
    </div>
</section>
