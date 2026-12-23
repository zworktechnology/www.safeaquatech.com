<section class="brands" aria-label="Brands we work with">
    <p class="wrap brands-title">Worldwide Trusted Brands</p>
    {{-- The list is repeated so the strip can loop without a gap; screen readers get it once --}}
    <div class="brands-strip">
        <div class="brands-track">
            @for ($copy = 0; $copy < 4; $copy++)
                <ul @if ($copy) aria-hidden="true" @endif>
                    @foreach (['Opor', 'Alkara Water Solutions', 'Kent Mineral RO', 'Aquaguard', 'Livpure'] as $i => $brand)
                        <li><img src="{{ asset('assets/frontend/images/brand/' . ($i + 1) . '.png') }}" alt="{{ $copy ? '' : $brand }}" width="143" height="42"></li>
                    @endforeach
                </ul>
            @endfor
        </div>
    </div>
</section>
