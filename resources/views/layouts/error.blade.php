<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Error')</title>
    <link rel="stylesheet" href="{{ asset('css/error/error.css') }}">
    @stack('styles')
</head>

<body class="error-body">
    <main class="error-wrapper">
        @yield('content')
    </main>
    @stack('scripts')
</body>

</html>