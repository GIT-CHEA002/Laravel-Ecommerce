<!DOCTYPE html>
<html lang="en">
<html lang="en" x-data="theme" :class="{'dark':darkMode}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" type="image/png" href="@yield('favicon', asset('images/favicons/login.png'))">
    <title>@yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@guest
    <x-shared.login-required-modal />
@endguest

<body>
    <x-shared.toast-message />
    {{-- call the client header --}}
    <x-header.client-header.client-header />
    <main>
        @yield('content')
    </main>
    <x-footer.client-footer.client-footer />
</body>

</html>