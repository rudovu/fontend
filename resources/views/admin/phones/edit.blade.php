@extends('admin.layout')

@section('content')
<h2>Sửa điện thoại</h2>

<form method="POST" action="{{ route('phones.update', $phone->id) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Tên</label>
        <input type="text" class="form-control" name="name" value="{{ $phone->name }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Giá</label>
        <input type="number" class="form-control" name="price" value="{{ $phone->price }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Danh mục</label>
        <select class="form-control" name="category_id">
            @foreach ($categories as $cat)
            <option value="{{ $cat->id }}" @if($cat->id == $phone->category_id) selected @endif>
                {{ $cat->name }}
            </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Mô tả</label>
        <textarea class="form-control" name="description">{{ $phone->description }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Hình ảnh hiện tại</label><br>
        <img src="{{ asset('storage/' . $phone->image) }}" width="100">
    </div>

    <div class="mb-3">
        <label class="form-label">Đổi ảnh (nếu muốn)</label>
        <input type="file" class="form-control" name="image">
    </div>

    <button class="btn btn-success">Cập nhật</button>
</form>
@endsection
