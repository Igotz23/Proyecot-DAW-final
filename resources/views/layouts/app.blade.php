<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" href="/media/adminTools_black.png" />
    <script src="https://cdn.tailwindcss.com"></script>
    <title>@yield('title')</title>
</head>
<body class="bg-gradient-to-b from-zinc-900 to-fuchsia-950 min-h-screen mb-8">
    @include('partials.menu')
    @yield('content')
    @include('partials.footer')
</body>
</html>