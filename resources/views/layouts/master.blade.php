<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&family=Outfit:wght@300;400;500&display=swap"
        rel="stylesheet" />
    @yield('styles')
</head>

<body>
    <div class="page">

        <!-- Include Header From Partials -->
        @include('partials.header')
        <!-- Include aside From Partials -->
        @include('partials.aside')
        @yield('main')
        <!-- Include footer From Partials -->
        @include('partials.footer')
    </div>
</body>

</html>
