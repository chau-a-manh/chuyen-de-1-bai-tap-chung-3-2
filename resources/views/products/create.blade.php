@extends('layout.master')

@section('content')
    <h2>Thêm Sản Phẩm Mới</h2>

    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div style="margin-bottom: 10px;">
            <label>Tên sản phẩm:</label><br>
            <input type="text" name="name" required>
        </div>

        <div style="margin-bottom: 10px;">
            <label>Giá:</label><br>
            <input type="number" step="0.01" name="price" required>
        </div>

        <div style="margin-bottom: 10px;">
            <label>Số lượng:</label><br>
            <input type="number" name="quantity" required>
        </div>

        <div style="margin-bottom: 10px;">
            <label>Danh mục:</label><br>
            <select name="category_id" required>
                <option value="">-- Chọn danh mục --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom: 10px;">
            <label>Ảnh sản phẩm:</label><br>
            <input type="file" name="image" accept="image/*">
        </div>

        <button type="submit">Lưu sản phẩm</button>
        <a href="{{ route('products.index') }}">Quay lại</a>
    </form>
@endsection
