@extends('admin.layout')

@section('content')
<h2>Thêm điện thoại</h2>

<form method="POST" action="{{ route('phones.store') }}" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label class="form-label">Tên</label>
        <input type="text" class="form-control" name="name">
    </div>

    <div class="mb-3">
        <label class="form-label">Giá</label>
        <input type="number" class="form-control" name="price">
    </div>

    <div class="mb-3">
        <label class="form-label">Danh mục</label>
        <select class="form-control" name="category_id">
            @foreach ($categories as $cat)
            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Mô tả</label>
        <textarea class="form-control" name="description"></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Hình ảnh</label>
        <input type="file" class="form-control" name="image">
    </div>

    <button class="btn btn-success">Lưu</button>
</form>
@endsection
