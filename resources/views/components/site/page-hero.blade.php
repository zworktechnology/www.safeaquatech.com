@props(['title', 'crumb' => null, 'parent' => null, 'parentUrl' => null])
<section class="page-hero">
    <div class="wrap">
        <nav class="crumbs" aria-label="Breadcrumb">
            <a href="{{ route('index') }}">Home</a>
            @if ($parent)
                <span aria-hidden="true">/</span><a href="{{ $parentUrl }}">{{ $parent }}</a>
            @endif
            <span aria-hidden="true">/</span><span aria-current="page">{{ $crumb ?? $title }}</span>
        </nav>
        <h1>{{ $title }}</h1>
        {{ $slot }}
    </div>
    <x-site.waves />
</section>
