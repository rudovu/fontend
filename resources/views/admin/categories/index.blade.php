@extends('admin.layout')

@section('content')
<h2>Danh mục</h2>
<a href="{{ route('categories.create') }}" class="btn btn-primary mb-3">Thêm mới</a>

<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Tên danh mục</th>
        <th>Hành động</th>
    </tr>

    @foreach ($data as $cat)
    <tr>
        <td>{{ $cat->id }}</td>
        <td>{{ $cat->name }}</td>
        <td>
            <a href="{{ route('categories.edit', $cat->id) }}" class="btn btn-sm btn-warning">Sửa</a>

            <form method="POST" action="{{ route('categories.destroy', $cat->id) }}" class="d-inline">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-danger">Xóa</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
