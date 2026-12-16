<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ asset('css/auth/auth.css') }}">
    @stack('styles')
</head>

<body class="auth-body">
    <main class="auth-wrapper">
        @yield('content')
    </main>
    @stack('scripts')
</body>

</html>