<!DOCTYPE html>
<html>
<head>
    <title>Mobile Store</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="/">Mobile Store</a>

        <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a href="/" class="nav-link">Trang chủ</a></li>
            <li class="nav-item"><a href="/phones" class="nav-link">Điện thoại</a></li>

            @auth
                <li class="nav-item"><span class="nav-link">{{ auth()->user()->name }}</span></li>
                <li class="nav-item">
                    <form method="POST" action="/logout">
                        @csrf
                        <button class="btn btn-danger btn-sm">Logout</button>
                    </form>
                </li>
            @else
                <li class="nav-item"><a href="/login" class="nav-link">Đăng nhập</a></li>
                <li class="nav-item"><a href="/register" class="nav-link">Đăng ký</a></li>
            @endauth
        </ul>
    </div>
</nav>

<div class="container">
    @yield('content')
</div>

</body>
</html>
