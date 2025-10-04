@extends('layouts.layout')
@section('content')
<style>
  .car-card {
    transition: transform 0.3s, box-shadow 0.3s;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08); 
  }
  .car-card:hover {
    transform: translateY(-10px) scale(1.04);
    box-shadow: 0 16px 40px rgba(0,0,0,0.28); 
    z-index: 2;
  }
</style>
 
{{--   <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
    <div class="container">
      <a class="navbar-brand fw-bold text-uppercase" href="#"><i class="fas fa-car"></i>Mạnh LuxuryCars</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link active" href="#">Trang chủ</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('Admin.products.index') }}">Sản phẩm</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('gioithieu') }}">Giới thiệu</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('lienhe') }}">Liên hệ</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('welcome') }}">Đăng nhập</a></li>
        </ul>
      </div>
    </div>
  </nav> --}}
  <!-- Hero Section -->
  <section class="hero text-center">
    <div class="container">
      <h1>Khám phá siêu xe đỉnh cao</h1>
      <p class="lead">Đẳng Cấp - Tốc Độ - Sang Trọng</p>
      <a href="#sanpham" class="btn btn-primary btn-secondary"><i class="fas fa-car-side"></i> Xem bộ sưu tập</a>
    </div>
  </section>

  <!-- Giới thiệu -->
  <section class="py-5">
    <div class="container text-center">
      <h2 class="fw-bold mb-4">Về chúng tôi</h2>
      <p class="text-muted">Mạnh LuxuryCars là nơi hội tụ những mẫu siêu xe hàng đầu thế giới. Chúng tôi cam kết mang đến trải nghiệm mua sắm hoàn hảo với chất lượng vượt trội, dịch vụ chuyên nghiệp và sự sang trọng trong từng chi tiết.</p>
    </div>
  </section>

  <!-- Sản phẩm -->
  <section id="sanpham" class="py-5 bg-light">
    <div class="container">
      <h2 class="text-center fw-bold mb-5">Bộ sưu tập xe</h2>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="card shadow car-card">
            <img src="{{ asset('images/ferrari.jpg') }}" class="card-img-top" alt="Ferrari">
            <div class="card-body">
              <h5 class="card-title">Ferrari LaFerrari</h5>
              <p class="card-text">Sự kết hợp hoàn hảo giữa tốc độ, hiệu suất và thiết kế tinh tế.</p>
              <a href="#" class="btn btn-secondary"><i class="fas fa-shopping-cart"></i> Mua ngay</a>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card shadow car-card">
            <img src="images/lambo.jpg" class="card-img-top" alt="Lamborghini">
            <div class="card-body">
              <h5 class="card-title">Lamborghini Veneno Roadster</h5>
              <p class="card-text">Siêu xe biểu tượng với sức mạnh động cơ V12 và vẻ đẹp không tuổi.</p>
              <a href="#" class="btn btn-secondary"><i class="fas fa-shopping-cart"></i> Mua ngay</a>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card shadow car-card">
            <img src="images/porsche.jpg" class="card-img-top" alt="Porsche">
            <div class="card-body">
              <h5 class="card-title">Porsche 911 Turbo S</h5>
              <p class="card-text">Đẳng cấp thể thao, tốc độ ấn tượng và trải nghiệm lái tuyệt vời.</p>
              <a href="#" class="btn btn-secondary"><i class="fas fa-shopping-cart"></i> Mua ngay</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
{{--   <footer class="footer py-4 text-center">
    <div class="container">
      <p class="mb-1">© Nguyễn Thế Mạnh.</p>
      <div>
        <a href="#" class="text-white me-3"><i class="fab fa-facebook fa-lg"></i></a>
        <a href="#" class="text-white me-3"><i class="fab fa-instagram fa-lg"></i></a>
        <a href="#" class="text-white"><i class="fab fa-youtube fa-lg"></i></a>
      </div>
    </div>
  </footer> --}}

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endsection