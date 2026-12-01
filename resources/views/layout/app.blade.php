<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <title>@yield('title', 'Conference System')</title></head>

<body>

    <nav>
        <a href="/conferences"
           class="{{ request()->is('conferences', 'list') ? 'active' : '' }}">List</a> |

        <a href="/conferences/create"
           class="{{ request()->is('conferences/create') ? 'active' : '' }}">Create</a> |

        <a href="/login"
           class="{{ request()->is('login') ? 'active' : '' }}">Login</a> |
    </nav>

    <main>
        @yield('content')
    </main>

    <div>
        @yield('login-form')
        @yield('create-form')
    </div>


</body>
</html>
