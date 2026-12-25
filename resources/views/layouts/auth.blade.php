<!doctype html>
<html lang="en">

<head>
    @include('components.app.header')
</head>

<body>
    <section>
        <div id="layout-wrapper">

            <div id="topbar">
                @include('components.app.topbar')
            </div>

            <div id="leftbar">
                @include('components.app.leftbar')
            </div>

            <div id="content">
                @yield('content')
            </div>

            <div id="footer">
                @include('components.app.footer')
            </div>

            <div id="rightbar">
                @include('components.app.rightbar')
            </div>
        </div>
    </section>
    <script>
        tinymce.init({
            selector: 'textarea.tinymce-editor',
            height: 500,
            menubar: true,
            plugins: [
                'advlist', 'anchor', 'autolink', 'codesample', 'fullscreen', 'help',
                'image', 'lists', 'link', 'media', 'preview',
                'searchreplace', 'table', 'template', 'visualblocks', 'wordcount'
            ],
            toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link media table | align lineheight | numlist bullist indent outdent | removeformat',
        });
    </script>
</body>

<div id="script">
    @include('components.app.script')
</div>

</html>
