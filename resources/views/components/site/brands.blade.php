<section class="brands" aria-label="Brands we work with">
    <h2 class="wrap center">Worldwide Trusted Brands</h2>
    {{-- The list is repeated so the strip can loop without a gap; screen readers get it once --}}
    <div class="brands-strip">
        <div class="brands-track">
            @for ($copy = 0; $copy < 4; $copy++)
                <ul @if ($copy) aria-hidden="true" @endif>
                    @foreach (['1.webp' => 'Opor', '2.webp' => 'Alkara Water Solutions', '3.svg' => 'Kent', '4.webp' => 'Aquaguard', '5.webp' => 'Livpure'] as $file => $brand)
                        <li><img src="{{ asset('assets/frontend/images/brand/' . $file) }}" alt="{{ $copy ? '' : $brand }}" width="720" height="300"></li>
                    @endforeach
                </ul>
            @endfor
        </div>
    </div>
</section>
