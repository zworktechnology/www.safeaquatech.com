@props(['title', 'crumb' => null, 'parent' => null, 'parentUrl' => null])
<section class="page-hero">
    <x-site.pool />
    <div class="wrap">
        <h1>{{ $title }}</h1>
        {{ $slot }}
        <nav class="crumbs" aria-label="Breadcrumb">
            <a href="{{ route('index') }}">Home</a>
            @if ($parent)
                <a href="{{ $parentUrl }}">{{ $parent }}</a>
            @endif
            <span aria-current="page">{{ $crumb ?? $title }}</span>
        </nav>
    </div>
</section>
