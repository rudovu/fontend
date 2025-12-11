@extends('admin.layout')

@section('content')
<h2>Thêm danh mục</h2>

<form method="POST" action="{{ route('categories.store') }}">
    @csrf

    <div class="mb-3">
        <label class="form-label">Tên danh mục</label>
        <input type="text" class="form-control" name="name">
    </div>

    <button class="btn btn-success">Lưu</button>
</form>
@endsection
