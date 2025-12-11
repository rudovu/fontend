@extends('layouts.master')
@section('title','Thêm sản phẩm')
@section('content')
<h2>Thêm sản phẩm</h2>
<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">@csrf
  <label>Tên</label><input type="text" name="name" value="{{ old('name') }}" required>@error('name')<div>{{ $message }}</div>@enderror
  <label>Danh mục</label>
  <select name="category_id">@foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select>
  <label>Thương hiệu</label><input type="text" name="brand" value="{{ old('brand') }}" required>
  <label>Giá</label><input type="number" name="price" value="{{ old('price') }}" required>
  <label>Mô tả</label><textarea name="description">{{ old('description') }}</textarea>
  <label>Ảnh</label><input type="file" name="image" accept="image/*">
  <button type="submit">Lưu</button>
</form>
@endsection
