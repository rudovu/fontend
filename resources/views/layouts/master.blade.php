<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title', 'Phone Store')</title>

<!-- Bootstrap 5 CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- CSS riêng (nếu muốn) -->
<link href="{{ asset('css/app.css') }}" rel="stylesheet">

<style>
/* Navbar custom */
.navbar-custom {
    border-bottom: 1px solid #ddd;
    padding: 10px 20px;
    background-color: #f8f9fa;
}

.navbar-custom a {
    margin-right: 15px;
    text-decoration: none;
    color: #333;
}

.navbar-custom a:hover {
    color: #0d6efd;
}

/* Container content */
.container-main {
    max-width: 1100px;
    margin: 30px auto;
}

/* Alert messages */
.alert-success, .alert-error {
    border-radius: 8px;
    padding: 10px 15px;
    margin-bottom: 20px;
}

.alert-error {
    background-color: #f8d7da;
    color: #842029;
}

.alert-success {
    background-color: #d1e7dd;
    color: #0f5132;
}

/* Footer */
footer {
    text-align: center;
    padding: 20px;
    border-top: 1px solid #eee;
    background-color: #f8f9fa;
}

/* Admin form */
.admin-form {
    max-width: 700px;
    margin: 0 auto;
    padding: 25px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.admin-form h2 {
    text-align: center;
    margin-bottom: 25px;
}

.admin-form label {
    font-weight: 500;
}

.admin-form input,
.admin-form select,
.admin-form textarea {
    width: 100%;
    padding: 8px 10px;
    margin-bottom: 15px;
    border-radius: 6px;
    border: 1px solid #ced4da;
    box-sizing: border-box;
}

.admin-form button {
    background-color: #0d6efd;
    color: white;
    border: none;
    padding: 10px 18px;
    border-radius: 6px;
    cursor: pointer;
}

.admin-form button:hover {
    background-color: #0b5ed7;
}

/* Thu nhỏ pagination Bootstrap */
.pagination-sm {
    --bs-pagination-padding-y: 0.25rem;
    --bs-pagination-padding-x: 0.5rem;
    --bs-pagination-font-size: 0.875rem; /* nhỏ hơn font mặc định */
}

.pagination-sm .page-link {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
}

</style>
</head>

<body>
<!-- Navbar -->
<nav class="navbar-custom">
    <a href="{{ route('home') }}">Trang chủ</a>
    <a href="{{ route('home') }}">Điện thoại</a>
    @auth
        @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.products.index') }}">Admin</a>
        @endif
        <span>Xin chào {{ auth()->user()->name }}</span>
        <form class="d-inline" action="{{ route('logout') }}" method="POST">@csrf
            <button type="submit" class="btn btn-sm btn-outline-secondary">Đăng xuất</button>
        </form>
    @else
        <a href="{{ route('login') }}">Đăng nhập</a>
        <a href="{{ route('register') }}">Đăng ký</a>
    @endauth
</nav>

<!-- Main content -->
<div class="container-main">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @yield('content')
</div>

<!-- Footer -->
<footer>
    © Phone Store
</footer>

<!-- Bootstrap JS (tùy chọn nếu cần) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
