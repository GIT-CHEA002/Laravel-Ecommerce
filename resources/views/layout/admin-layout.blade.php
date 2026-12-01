<!DOCTYPE html>
<html lang="en" x-data="theme" :class="{'dark': darkMode}">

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
    <div class="flex min-h-screen">
        <x-aside.admin-aside.admin-sidebar />
        <main class="w-full h-auto">
            <div class="sticky z-50 top-0 bg-violet-50">
                <x-header.admin-header.admin-header />
            </div>
            <div class="px-6 md:px-8 py-4 md:py-6   ">
                @yield('content')
            </div>
        </main>
    </div>
</body>

</html>