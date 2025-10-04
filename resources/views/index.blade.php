@extends('layouts.layout')
@section('content')
<div class="container">
    <h2 class="mb-4">Quản lí danh sách sản phẩm</h2>
    <a href="{{ route('Admin.products.create') }}" class="btn btn-success mb-3">Thêm sản phẩm</a>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>Tên</th>
                <th>Mô tả</th>
                <th>Giá</th>
                <th>Chỉnh sửa</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td>{{ $product->name }}</td>
                <td>{{ $product->mota }}</td>
                <td>{{ number_format($product->price, 0, ',', '.') }} VNĐ</td>
                <td>
                    <a href="{{ route('Admin.products.edit', $product) }}" class="btn btn-primary btn-sm">Sửa</a>
                    <form action="{{ route('Admin.products.destroy', $product) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Xác nhận xóa?')">Xóa</button>
                    </form>
                    <a href="{{ route('Admin.products.show', $product) }}" class="btn btn-info btn-sm">Xem</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection