@extends('layouts.site')

@php
    // [image, name, type, filter]
    $products = [
        ['0.1', 'PUROSIS', 'Domestic Water Purifier', 'domestic'],
        ['0.2', 'BRIO', 'Domestic Water Purifier', 'domestic'],
        ['1.1', 'TAGO', 'Domestic Water Purifier', 'domestic'],
        ['1.2', 'HYDRO CLEAN', 'Domestic Water Purifier', 'domestic'],
        ['1.3', 'AQUA NINE - BLACK', 'Domestic Water Purifier', 'domestic'],
        ['1.4', 'MDRO - GOLD', 'Domestic Water Purifier', 'domestic'],
        ['1.5', 'NOBACT UNDERSINK', 'Domestic Water Purifier', 'domestic'],
        ['1.6', 'NO BACT (NORMAL + HOT)', 'Domestic Water Purifier', 'domestic'],
        ['1.7', 'MERLIN MATRIX - COPPER', 'Domestic Water Purifier', 'domestic'],
        ['1.8', 'WAVE 5G PRO (HOT & COLD)', 'Domestic Water Purifier', 'domestic'],
        ['1.9', 'ORG TODI', 'Domestic Water Purifier', 'domestic'],
        ['2.1', 'WHALE 25 LPH', 'Commercial Water Purifier', 'commercial'],
        ['2.2', 'OPEN SS SKID 50 LPH', 'Commercial Water Purifier', 'commercial'],
        ['2.3', '50 LPH SS AUTO', 'Commercial Water Purifier', 'commercial'],
        ['3.1', '100 LPH OPEN SYSTEM', 'Industrial Water Purifier', 'industrial'],
        ['3.2', '250 LPH OPEN SYSTEM', 'Industrial Water Purifier', 'industrial'],
        ['3.3', '500 LPH OPEN SYSTEM', 'Industrial Water Purifier', 'industrial'],
        ['3.4', '1000 LPH OPEN SYSTEM', 'Industrial Water Purifier', 'industrial'],
        ['3.5', '2000 LPH OPEN SYSTEM', 'Industrial Water Purifier', 'industrial'],
        ['4.1', 'ALKARA', 'Water Softener & Water Conditioner', 'treatment'],
        ['4.2', 'Custom Branding', 'Sand Filtration', 'treatment'],
        ['4.3', 'Custom Branding', 'Sand Filtration and Iron Remover', 'treatment'],
        ['4.4', 'ALKARA', 'Water Softener', 'treatment'],
    ];
    // key => [label, icon]
    $filters = [
        'all' => ['All Products', 'grid'],
        'domestic' => ['Domestic', 'home'],
        'commercial' => ['Commercial', 'building'],
        'industrial' => ['Industrial', 'tank'],
        'treatment' => ['Softeners & Filtration', 'drop'],
    ];
    $counts = ['all' => count($products)] + array_count_values(array_column($products, 3));
@endphp

@section('content')
    <x-site.page-hero title="Products" />

    <section class="section services">
        <div class="wrap">
            <div class="chips" data-for="products" role="group" aria-label="Filter products">
                @foreach ($filters as $key => [$label, $icon])
                    <button type="button" value="{{ $key }}" aria-pressed="{{ $key === 'all' ? 'true' : 'false' }}"><x-site.icon :name="$icon" />{{ $label }}<b>{{ $counts[$key] }}</b></button>
                @endforeach
            </div>
            <div class="products" id="products">
                @foreach ($products as [$image, $name, $type, $cat])
                    <article class="product" data-cat="{{ $cat }}">
                        <div class="pic"><img src="{{ asset("assets/frontend/images/product/$image.webp") }}" alt="{{ $name }} – {{ $type }}" width="169" height="307" loading="lazy"></div>
                        <h2>{{ $name }}</h2>
                        <p>{{ $type }}</p>
                        <a href="https://api.whatsapp.com/send/?phone=%2B919344330043&text={{ rawurlencode("Hi there, If this $name product is available.") }}" target="_blank" rel="noopener">Ask on WhatsApp<span class="sr"> about {{ $name }}</span><x-site.icon name="whatsapp" /></a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <x-site.cta title="Contact Us">Mannarpuram, Tiruchirapalli. Mon - Sat - 10.00 am - 7.00 pm</x-site.cta>
@endsection
