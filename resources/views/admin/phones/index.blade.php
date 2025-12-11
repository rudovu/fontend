@extends('admin.layout')

@section('content')
<h2>Điện thoại</h2>

<a href="{{ route('phones.create') }}" class="btn btn-primary mb-3">Thêm mới</a>

<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Ảnh</th>
        <th>Tên</th>
        <th>Giá</th>
        <th>Danh mục</th>
        <th>Hành động</th>
    </tr>

    @foreach ($data as $p)
    <tr>
        <td>{{ $p->id }}</td>
        <td>
            <img src="{{ asset('storage/' . $p->image) }}" width="60">
        </td>
        <td>{{ $p->name }}</td>
        <td>{{ number_format($p->price) }} đ</td>
        <td>{{ $p->category->name }}</td>
        <td>
            <a href="{{ route('phones.edit', $p->id) }}" class="btn btn-warning btn-sm">Sửa</a>

            <form class="d-inline" method="POST" action="{{ route('phones.destroy', $p->id) }}">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm">Xóa</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

@endsection
