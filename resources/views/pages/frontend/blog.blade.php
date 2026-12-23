@extends('layouts.site')

@section('content')
    <x-site.page-hero title="Blog" />

    <section class="section" style="padding-top: 3rem">
        <div class="wrap">
            @foreach ($latestblog as $post)
                <article class="post lead-post" style="margin-bottom: clamp(3rem, 6vw, 5rem)">
                    <a class="photo" href="{{ route('read-blog', ['title' => $post->slug_url, 'id' => $post->random_id]) }}" tabindex="-1" aria-hidden="true"><img src="{{ asset('assets/backend/blog/blog_image/' . $post->blog_image) }}" alt=""></a>
                    <div>
                        <p class="meta">By {{ $post->writer_name }} / {{ date('d M Y', strtotime($post->blog_date)) }}</p>
                        <h2><a href="{{ route('read-blog', ['title' => $post->slug_url, 'id' => $post->random_id]) }}">{{ $post->title }}</a></h2>
                        <a class="more" href="{{ route('read-blog', ['title' => $post->slug_url, 'id' => $post->random_id]) }}">Continue Reading <x-site.icon name="arrow" /></a>
                    </div>
                </article>
            @endforeach

            <div class="chips" data-for="posts" role="group" aria-label="Categories">
                <button type="button" value="all" aria-pressed="true">All</button>
                @foreach ($masterblogdata as $category)
                    @if ($data->contains('master_blog_id', $category->id))
                        <button type="button" value="{{ $category->id }}" aria-pressed="false">{{ $category->master_name }}</button>
                    @endif
                @endforeach
            </div>

            <div class="posts" id="posts">
                @foreach ($data as $post)
                    <article class="post" data-cat="{{ $post->master_blog_id }}">
                        <a class="photo" href="{{ route('read-blog', ['title' => $post->slug_url, 'id' => $post->random_id]) }}" tabindex="-1" aria-hidden="true"><img src="{{ asset('assets/backend/blog/blog_image/' . $post->blog_image) }}" alt="{{ $post->image_alt }}" loading="lazy"></a>
                        <p class="meta">{{ date('d M Y', strtotime($post->blog_date)) }} / {{ optional($post->blogmaster)->master_name }}</p>
                        <h2><a href="{{ route('read-blog', ['title' => $post->slug_url, 'id' => $post->random_id]) }}">{{ $post->title }}</a></h2>
                        <a class="more" href="{{ route('read-blog', ['title' => $post->slug_url, 'id' => $post->random_id]) }}">Continue Reading <x-site.icon name="arrow" /></a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
