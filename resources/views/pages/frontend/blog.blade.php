@extends('layouts.site')

@section('content')
    <x-site.page-hero title="Blog" />

    <section class="section services">
        <div class="wrap">
            @foreach ($latestblog as $post)
                <article class="post lead-post">
                    <a class="photo" href="{{ route('read-blog', ['title' => $post->slug_url, 'id' => $post->random_id]) }}" tabindex="-1" aria-hidden="true"><img src="{{ asset('assets/backend/blog/blog_image/' . $post->blog_image) }}" alt=""></a>
                    <div>
                        <p class="meta">By {{ $post->writer_name }} / {{ date('d M Y', strtotime($post->blog_date)) }}</p>
                        <h2><a href="{{ route('read-blog', ['title' => $post->slug_url, 'id' => $post->random_id]) }}">{{ $post->title }}</a></h2>
                        <a class="link" href="{{ route('read-blog', ['title' => $post->slug_url, 'id' => $post->random_id]) }}">Continue Reading</a>
                    </div>
                </article>
            @endforeach

            @php $counts = $data->countBy('master_blog_id'); @endphp
            <div class="blog-layout">
                <aside class="cats" data-for="posts">
                    <h2 id="cats-title">Categories</h2>
                    <button class="cats-toggle" type="button" aria-expanded="false" aria-controls="cats-list"><span>Categories</span><b>All</b></button>
                    <div class="cats-list" id="cats-list" role="group" aria-labelledby="cats-title">
                        <button type="button" value="all" aria-pressed="true"><span>All</span><b>{{ $data->count() }}</b></button>
                        @foreach ($masterblogdata as $category)
                            @if ($counts->has($category->id))
                                <button type="button" value="{{ $category->id }}" aria-pressed="false"><span>{{ $category->master_name }}</span><b>{{ $counts[$category->id] }}</b></button>
                            @endif
                        @endforeach
                    </div>
                </aside>

                <div class="posts" id="posts">
                    @foreach ($data as $post)
                        <article class="post" data-cat="{{ $post->master_blog_id }}">
                            <a class="photo" href="{{ route('read-blog', ['title' => $post->slug_url, 'id' => $post->random_id]) }}" tabindex="-1" aria-hidden="true"><img src="{{ asset('assets/backend/blog/blog_image/' . $post->blog_image) }}" alt="{{ $post->image_alt }}" loading="lazy"></a>
                            <p class="meta">{{ date('d M Y', strtotime($post->blog_date)) }} / {{ optional($post->blogmaster)->master_name }}</p>
                            <h2><a href="{{ route('read-blog', ['title' => $post->slug_url, 'id' => $post->random_id]) }}">{{ $post->title }}</a></h2>
                            <a class="link" href="{{ route('read-blog', ['title' => $post->slug_url, 'id' => $post->random_id]) }}">Continue Reading</a>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
