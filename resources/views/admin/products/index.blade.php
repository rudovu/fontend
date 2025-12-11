@extends('layouts.master')
@section('title','Quản lý sản phẩm')
@section('content')
<h2>Sản phẩm</h2>
<a href="{{ route('admin.products.create') }}">Thêm sản phẩm</a>
<table border="1" width="100%" cellpadding="6">
<tr><th>ID</th><th>Ảnh</th><th>Tên</th><th>Danh mục</th><th>Giá</th><th>Action</th></tr>
@foreach($products as $p)
<tr>
  <td>{{ $p->id }}</td>
  <td><img src="{{ $p->image ? asset('storage/'.$p->image) : asset('images/default.jpg') }}" style="width:80px;height:60px;object-fit:cover;"></td>
  <td>{{ $p->name }}</td>
  <td>{{ $p->category->name ?? '-' }}</td>
  <td>{{ number_format($p->price) }}</td>
  <td>
    <a href="{{ route('admin.products.edit', $p) }}">Sửa</a>
    <form action="{{ route('admin.products.destroy', $p) }}" method="POST" style="display:inline">@csrf @method('DELETE')
      <button type="submit" onclick="return confirm('Xóa?')">Xóa</button>
    </form>
  </td>
</tr>
@endforeach
</table>
{{ $products->links() }}
@endsection
