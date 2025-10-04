@extends('layouts.app')
@section('content')
<div class="container">
    <h2>Chi tiết sản phẩm</h2>
    <p><strong>Tên:</strong> {{ $product->name }}</p>
    <p><strong>Mô tả:</strong> {{ $product->mota }}</p>
    <p><strong>Giá:</strong> {{ $product->price }}</p>
    <a href="{{ route('Admin.products.index') }}" class="btn btn-secondary">Quay lại</a>
</div>
@endsection