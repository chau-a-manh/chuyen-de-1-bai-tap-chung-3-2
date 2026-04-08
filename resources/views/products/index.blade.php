@extends('layout.master')

@section('content')
    <div>
        <h3>Dashboard</h3>
        <p>Tổng Sản phẩm: {{ $totalProducts }} | Tổng Danh mục: {{ $totalCategories }}</p>
    </div>

    <form method="GET" action="{{ route('products.index') }}">
        <input type="text" name="search" placeholder="Tìm tên..." value="{{ request('search') }}">
        <select name="sort">
            <option value="asc" {{ request('sort') == 'asc' ? 'selected' : '' }}>Giá tăng dần</option>
            <option value="desc" {{ request('sort') == 'desc' ? 'selected' : '' }}>Giá giảm dần</option>
        </select>
        <button type="submit">Lọc</button>
    </form>

    <a href="{{ route('products.create') }}">Thêm Sản phẩm</a>

    <table border="1">
        <tr>
            <th>Tên</th>
            <th>Giá</th>
            <th>Danh mục</th>
            <th>Ảnh</th>
            <th>Hành động</th>
        </tr>
        @foreach ($products as $product)
            <tr>
                <td>{{ $product->name }}</td>
                <td>{{ $product->price }}</td>
                <td>{{ $product->category->name }}</td>
                <td>
                    @if ($product->image)
                        <img src="{{ asset('storage/products/' . $product->image) }}" width="50">
                    @endif
                </td>
                <td>
                    <a href="{{ route('products.edit', $product->id) }}">Sửa</a>
                    <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                        onsubmit="return confirm('Bạn có chắc chắn xóa?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Xóa</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>

    {{ $products->links() }}
@endsection
