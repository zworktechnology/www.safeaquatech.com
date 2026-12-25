<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log In | Safe Aqua Tech</title>
    <meta name="robots" content="noindex">
    <meta name="theme-color" content="#0b1457">
    <link rel="shortcut icon" href="{{ asset('assets/frontend/images/favlogo.webp') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Marcellus&family=Red+Hat+Text:wght@400..700&display=swap">
    <link rel="stylesheet" href="{{ asset('assets/site/site.css') }}?v={{ filemtime(public_path('assets/site/site.css')) }}">
</head>

<body>
    <main class="login">
        <section class="login-brand">
            <x-site.pool />
            <a href="{{ route('index') }}"><img src="{{ asset('assets/frontend/images/logo.webp') }}" alt="Safe Aqua Tech – home" width="600" height="200"></a>
            <img class="login-product" src="{{ asset('assets/frontend/images/1.webp') }}" alt="" width="357" height="557">
            <p>Empowering Well-being through Pure Water</p>
        </section>

        <section class="login-side">
            <form class="login-card" method="POST" action="{{ route('login') }}">
                @csrf
                <span class="login-badge"><x-site.icon name="user" /></span>
                <h1>Welcome Back !</h1>
                <p>Sign in to continue.</p>

                <label for="email">Email</label>
                <div class="login-field">
                    <x-site.icon name="mail" />
                    <input id="email" type="email" name="email" placeholder="Enter email" value="{{ old('email') }}" autocomplete="username" required autofocus @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                </div>
                @error('email')
                    <p class="form-error" id="email-error" role="alert">{{ $message }}</p>
                @enderror

                <label for="password">Password</label>
                <div class="login-field secret">
                    <x-site.icon name="lock" />
                    <input id="password" type="password" name="password" placeholder="Enter password" autocomplete="current-password" required @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                    <button type="button" aria-label="Show password" aria-pressed="false" aria-controls="password"><x-site.icon name="eye" /></button>
                </div>
                @error('password')
                    <p class="form-error" id="password-error" role="alert">{{ $message }}</p>
                @enderror

                <button class="btn btn-primary" type="submit">Log In</button>
            </form>
        </section>
    </main>

    <script src="{{ asset('assets/site/site.js') }}?v={{ filemtime(public_path('assets/site/site.js')) }}" defer></script>
</body>

</html>
