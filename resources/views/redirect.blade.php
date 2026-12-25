@extends('layouts.site')
@section('title', 'Safe Aqua Tech | Redirect')

@section('content')
    <section class="thanks">
        <x-site.pool />
        <div class="wrap">
            <h1>Thank You!</h1>
            <p class="lead">Thank you for contacting us. We will get back to you soon.</p>
            <p>For Quick Call &amp; Details Reach Us On <a href="tel:+919842869957">+91 98428 69957</a></p>
            <div class="actions"><a class="btn btn-primary" href="{{ route('index') }}">Home</a></div>
        </div>
    </section>
@endsection
