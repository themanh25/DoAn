@extends('layouts.layout')
@section('content')
<div class="container py-5">
    <h2 class="mb-4">Đăng nhập</h2>
    <form class="col-md-6 mx-auto">
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Mật khẩu</label>
            <input type="password" class="form-control" required>
        </div>
        <button class="btn btn-primary">Đăng nhập</button>
    </form>
</div>
@endsection