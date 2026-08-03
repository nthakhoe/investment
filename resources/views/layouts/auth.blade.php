<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>@yield('title')</title>

    <link rel="icon"
          href="{{ asset('images/favicon.png') }}">

    <link rel="stylesheet"
          href="{{ asset('css/auth.css') }}">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

</head>

<body>

    @yield('content')

    <script src="{{ asset('js/auth.js') }}"></script>

</body>

</html>