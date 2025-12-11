<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="/admin/dashboard">Admin Panel</a>
        <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a href="/admin/categories" class="nav-link">Danh mục</a></li>
            <li class="nav-item"><a href="/admin/phones" class="nav-link">Điện thoại</a></li>
            <li class="nav-item">
                <form method="POST" action="/logout">
                    @csrf
                    <button class="btn btn-sm btn-danger">Logout</button>
                </form>
            </li>
        </ul>
    </div>
</nav>

<div class="container">
    @yield('content')
</div>

</body>
</html>
