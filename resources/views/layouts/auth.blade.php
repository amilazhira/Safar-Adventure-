<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') · Safar Adventure</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/images/favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/safar.css') }}">
</head>
<body>
<div class="login-page">

    <div class="login-left">
        <div class="login-logo">
            <img src="{{ asset('assets/images/logo-safar.svg') }}" alt="Safar Adventure">
        </div>

        <div class="login-form-wrap">
            <p class="eyebrow">@yield('eyebrow')</p>
            <h1 class="login-title">@yield('heading')</h1>
            <p class="login-subtitle">@yield('subheading')</p>

            @if (session('status'))
                <div class="alert-success-box">{{ session('status') }}</div>
            @endif

            @if ($errors->has('login'))
                <div class="alert-error">{{ $errors->first('login') }}</div>
            @endif

            @yield('form')

            <p class="login-footer">Safar Adventure · Workspace operasional</p>
        </div>
    </div>

    <div class="login-right">
        <div class="mobile-logo">
            <img src="{{ asset('assets/images/logo-safar.svg') }}" alt="Safar Adventure">
        </div>
        <img class="hero" src="{{ asset('assets/images/login-hero.png') }}" alt="Pegunungan">
    </div>

</div>
</body>
</html>
