@extends('layouts.auth')

@section('content')
<link href="{{ asset('css/admin-form.css') }}?v={{ filemtime(public_path('css/admin-form.css')) }}" rel="stylesheet" type="text/css">
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <form class="aform" id="blog-form" autocomplete="off" method="POST" action="{{ route('blog.store') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="blog_date" value="{{ $today }}">
                <input type="hidden" name="quotes" value="0">

                <div class="aform-head">
                    <h4>New Blog</h4>
                    <div>
                        <a class="aform-btn ghost" href="{{ route('blog.index') }}">Cancel</a>
                        <button type="submit" class="aform-btn">Save now</button>
                    </div>
                </div>

                <div class="aform-grid">
                    <div>
                        <section class="aform-card">
                            <label for="title">Title <i>*</i></label>
                            <input type="text" class="form-control big" id="title" name="title" placeholder="Enter here" maxlength="255" required>

                            <label for="slug_url">Slug URL <i>*</i></label>
                            <input type="text" class="form-control" id="slug_url" name="slug_url" placeholder="Enter here" maxlength="255" required>

                            <label for="short_content">Short Content <i>*</i></label>
                            <textarea class="form-control" id="short_content" name="short_content" rows="3" placeholder="Enter here" required></textarea>
                        </section>

                        <section class="aform-card">
                            <label for="blog_content">Blog Content <i>*</i></label>
                            <textarea class="form-control tinymce-editor" id="blog_content" name="blog_content" rows="14" placeholder="Enter here"></textarea>
                            <p class="aform-error" id="content-error" role="alert" hidden>Please write the blog content before saving.</p>
                        </section>
                    </div>

                    <div>
                        <section class="aform-card">
                            <label for="blog_image">Blog Image <i>*</i></label>
                            <div class="aform-drop">
                                <img alt="" hidden>
                                <p><i class="uil uil-image-upload"></i><b>Choose an image</b><span>or drop it here</span></p>
                                <input type="file" id="blog_image" name="blog_image" accept="image/*" required>
                            </div>

                            <label for="image_alt">Image Alt <i>*</i></label>
                            <input type="text" class="form-control" id="image_alt" name="image_alt" placeholder="Enter here" required>
                        </section>

                        <section class="aform-card">
                            <label for="master_blog_id">Master Blog Tag</label>
                            <select class="form-control js-example-basic-single" id="master_blog_id" name="master_blog_id" style="width: 100%">
                                <option value="" disabled selected hidden>Select master blog</option>
                                @foreach ($blogmaster as $blogmasters)
                                    <option value="{{ $blogmasters->id }}">{{ $blogmasters->master_name }}</option>
                                @endforeach
                            </select>

                            <label for="meta_keywords">Keywords <i>*</i></label>
                            <input type="text" class="form-control" id="meta_keywords" name="meta_keywords" placeholder="Enter here" maxlength="255" required>
                        </section>

                        <section class="aform-card">
                            <label for="writer_name">Writer Name <i>*</i></label>
                            <input type="text" class="form-control" id="writer_name" name="writer_name" placeholder="Enter here" maxlength="255" required>

                            <label for="writer_mail_address">Writer Mail Address <i>*</i></label>
                            <input type="email" class="form-control" id="writer_mail_address" name="writer_mail_address" placeholder="Enter here" maxlength="255" value="blog@zworktechnology.com" required>

                            <label for="writer_web_address_address">Writer Web Address <i>*</i></label>
                            <input type="url" class="form-control" id="writer_web_address_address" name="writer_web_address_address" placeholder="Enter here" maxlength="255" value="https://zworktechnology.com" required>
                        </section>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    (function () {
        var form = document.getElementById('blog-form');
        var title = form.elements.title, slug = form.elements.slug_url;

        // The slug follows the title until someone types their own
        var own = false;
        slug.addEventListener('input', function () { own = slug.value !== ''; });
        title.addEventListener('input', function () {
            if (!own) slug.value = title.value.toLowerCase().replace(/[^\p{L}\p{M}\p{N}]+/gu, '-').replace(/^-+|-+$/g, '');
        });

        // Show the chosen picture
        var drop = form.querySelector('.aform-drop'), picture = drop.querySelector('img'), file = form.elements.blog_image;
        file.addEventListener('change', function () {
            if (picture.src) URL.revokeObjectURL(picture.src);
            var chosen = file.files[0];
            picture.hidden = !chosen;
            drop.classList.toggle('filled', !!chosen);
            if (chosen) picture.src = URL.createObjectURL(chosen); else picture.removeAttribute('src');
            drop.querySelector('b').textContent = chosen ? chosen.name : 'Choose an image';
            drop.querySelector('span').textContent = chosen ? 'Click to change' : 'or drop it here';
        });
        ['dragenter', 'dragover'].forEach(function (n) { drop.addEventListener(n, function () { drop.classList.add('over'); }); });
        ['dragleave', 'drop'].forEach(function (n) { drop.addEventListener(n, function () { drop.classList.remove('over'); }); });

        // The editor hides its textarea, so the browser cannot check it for us
        form.addEventListener('submit', function (e) {
            var editor = window.tinymce && tinymce.get('blog_content');
            if (editor) editor.save();
            var empty = !form.elements.blog_content.value.trim();
            document.getElementById('content-error').hidden = !empty;
            if (!empty) return;
            e.preventDefault();
            if (editor) editor.focus(); else form.elements.blog_content.focus();
            document.getElementById('content-error').scrollIntoView({ block: 'center' });
        });
    })();
</script>
@endsection
