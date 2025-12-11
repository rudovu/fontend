@extends('admin.layout')

@section('content')
<h2>Sửa danh mục</h2>

<form method="POST" action="{{ route('categories.update', $cat->id) }}">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Tên danh mục</label>
        <input type="text" class="form-control" name="name" value="{{ $cat->name }}">
    </div>

    <button class="btn btn-success">Cập nhật</button>
@endsection
