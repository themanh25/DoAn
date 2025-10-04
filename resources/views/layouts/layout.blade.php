<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý sản phẩm</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">Mạnh LuxuryCars</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Trang chủ</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('Admin.products.index') }}">Quản lí Sản phẩm</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('gioithieu') }}">Giới thiệu</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('lienhe') }}">Liên hệ</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('welcome') }}">Đăng nhập</a></li>
                </ul>
            </div>
        </div>
    </nav>
    @yield('content')
    <footer class="footer py-4 text-center bg-light mt-5">
        <div class="container">
            <span class="text-muted">© Nguyễn Thế Mạnh</span>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>