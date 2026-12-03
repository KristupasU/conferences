
<!doctype html>
<html lang="lt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <title>@yield('title', __('messages.app_title'))</title>
</head>

<body>

<nav>

    <a href="/conferences"
       class="{{ request()->is('conferences', 'list') ? 'active' : '' }}">
        {{ __('messages.list') }}
    </a> |

    @guest
        <a href="/login"
           class="{{ request()->is('login') ? 'active' : '' }}">
            {{ __('messages.login') }}
        </a> |
    @endguest

    @auth
        <a href="/conferences/create"
           class="{{ request()->is('conferences/create') ? 'active' : '' }}">
            {{ __('messages.create') }}
        </a> |

        <form method="post" action="{{ route('logout.submit') }}" style="display:inline;">
            @csrf
            <button type="submit" style="color:white">
                {{ __('messages.logout') }}
            </button>
        </form>
    @endauth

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
