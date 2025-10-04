{{-- filepath: c:\xampp\DoAn\resources\views\lienhe.blade.php --}}
@extends('layouts.layout')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">Liên hệ với chúng tôi</h2>
    <form>
        <div class="mb-3">
            <label for="name" class="form-label">Họ và tên</label>
            <input type="text" class="form-control" id="name" placeholder="Nhập họ tên của bạn">
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" placeholder="Nhập email của bạn">
        </div>
        <div class="mb-3">
            <label for="message" class="form-label">Nội dung</label>
            <textarea class="form-control" id="message" rows="5" placeholder="Nhập nội dung liên hệ"></textarea>
        </div>
        <button type="submit" class="btn btn-secondary">Gửi liên hệ</button>
    </form>
    <div class="mt-5">
        <h5>Thông tin liên hệ</h5>
        <p>Địa chỉ: 120 Yên Lãng</p>
        <p>Điện thoại: 0398248034</p>
        <p>Email: ManhLuxuryCars@gmail.com</p>
    </div>
</div>
@endsection