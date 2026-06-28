<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MetaMini</title>
    <link rel="icon" type="image/png" href="{{ asset('public/uploads/icons/metamini.png?v=3') }}">
    <link rel="stylesheet" href="{{ asset('public/css/trangchu.css') }}">
    <link rel="stylesheet" href="{{ asset('public/css/sidebar.css') }}">
    <meta name="app-url" content="{{ rtrim(url(''), '/') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('public/css/chat.css') }}">

    <meta name="auth-id" content="{{ Auth::id() }}">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    @stack('styles')
</head>


<body>


    @include('layouts.navbar')

    @yield('full')

    <div class="container">
        @if (Route::currentRouteName() == 'trangchu' && !Request::is('admin*'))
            @include('layouts.sidebar-left')
        @endif

        <main class="main">
            @yield('content')
        </main>
        @if (Route::currentRouteName() == 'trangchu' && !Request::is('admin*'))
            @include('layouts.sidebar-right')
        @endif

    </div>


    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true
        });
    </script>
    <script src="{{ asset('public/js/sangtoi.js') }}"></script>


</body>

</html>
