@extends('layouts.site')
@section('title', $data->title)
@section('description', $data->short_content)
@section('keywords', $data->meta_keywords)
@section('og_url', 'https://www.safeaquatech.com/' . $data->slug_url . '/' . $data->random_id)
@section('og_title', $data->title)
@section('og_description', $data->short_content)
@section('og_image', asset('assets/backend/blog/blog_image/' . $data->blog_image))

@section('content')
    <div class="article-hero">
        <x-site.page-hero :title="$data->title" crumb="Blog Details" parent="Blog" :parentUrl="route('blog')">
            <div class="post-meta">
                <span><x-site.icon name="user" />By {{ $data->writer_name }}</span>
                <span><x-site.icon name="calendar" />{{ date('d M Y', strtotime($data->blog_date)) }}</span>
                <span><x-site.icon name="drop" />{{ optional($data->blogmaster)->master_name }}</span>
            </div>
        </x-site.page-hero>
    </div>

    <section class="section" style="padding-top: 3rem">
        <div class="wrap article">
            <article>
                <img class="photo cover" src="{{ asset('assets/backend/blog/blog_image/' . $data->blog_image) }}" alt="{{ $data->image_alt }}">
                <div class="prose">
                    {!! $data->blog_content !!}
                </div>
            </article>
            <aside>
                @if ($latestblog->isNotEmpty())
                    <div>
                        <h2>Recent Post</h2>
                        @foreach ($latestblog as $post)
                            <div class="post">
                                <a class="photo" href="{{ route('read-blog', ['title' => $post->slug_url, 'id' => $post->random_id]) }}" tabindex="-1" aria-hidden="true"><img src="{{ asset('assets/backend/blog/blog_image/' . $post->blog_image) }}" alt="" loading="lazy"></a>
                                <a href="{{ route('read-blog', ['title' => $post->slug_url, 'id' => $post->random_id]) }}"><b>{{ $post->title }}</b></a>
                                <p class="meta">By {{ $post->writer_name }} / {{ date('d M Y', strtotime($post->blog_date)) }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
                <div>
                    <h2>Categories</h2>
                    <ul>
                        @foreach ($masterblogdata as $category)
                            <li><a href="{{ route('blog') }}#cat-{{ $category->id }}">{{ $category->master_name }}</a></li>
                        @endforeach
                    </ul>
                </div>
            </aside>
        </div>
    </section>
@endsection
