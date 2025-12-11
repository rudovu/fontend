@extends('layouts.master')
@section('title','Chỉnh sửa sản phẩm')
@section('content')
<h2>Chỉnh sửa sản phẩm</h2>

<!-- Form dùng method POST nhưng thêm @method('PUT') để Laravel hiểu là PUT -->
<form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <label>Tên</label>
    <input type="text" name="name" value="{{ old('name', $product->name) }}" required>
    @error('name')<div>{{ $message }}</div>@enderror

    <label>Danh mục</label>
    <select name="category_id">
        @foreach($categories as $c)
            <option value="{{ $c->id }}" {{ old('category_id', $product->category_id) == $c->id ? 'selected' : '' }}>
                {{ $c->name }}
            </option>
        @endforeach
    </select>

    <label>Thương hiệu</label>
    <input type="text" name="brand" value="{{ old('brand', $product->brand) }}" required>
    @error('brand')<div>{{ $message }}</div>@enderror

    <label>Giá</label>
    <input type="number" name="price" value="{{ old('price', $product->price) }}" required>
    @error('price')<div>{{ $message }}</div>@enderror

    <label>Mô tả</label>
    <textarea name="description">{{ old('description', $product->description) }}</textarea>
    @error('description')<div>{{ $message }}</div>@enderror

    <label>Ảnh</label>
    @if($product->image)
        <div>
            <img src="{{ asset('storage/' . $product->image) }}" alt="Ảnh sản phẩm" width="100">
        </div>
    @endif
    <input type="file" name="image" accept="image/*">

    <button type="submit">Cập nhật</button>
</form>
@endsection
