@extends('layouts.master')
@section('title','Danh sách điện thoại')
@section('content')
<div style="display:flex; gap:20px;">
  <aside style="width:220px;">
    <form method="GET">
      <input type="text" name="q" value="{{ $q ?? '' }}" placeholder="Tìm kiếm..." />
      <button type="submit">Tìm</button>
    </form>
    <h4>Danh mục</h4>
    <ul>
      <li><a href="{{ route('home') }}">Tất cả</a></li>
      @foreach($categories as $c)
        <li><a href="{{ route('categories.show', $c) }}">{{ $c->name }}</a></li>
      @endforeach
    </ul>
  </aside>

  <main style="flex:1;">
    <div style="display:grid; grid-template-columns: repeat(3,1fr); gap:16px;">
      @foreach($products as $p)
        <div style="border:1px solid #eee; padding:12px;">
          <a href="{{ route('products.show', $p) }}">
            <img src="{{ $p->image ? asset('storage/'.$p->image) : asset('images/default.jpg') }}" style="width:100%; height:180px; object-fit:cover;">
            <h3>{{ $p->name }}</h3>
          </a>
          <p>Thương hiệu: {{ $p->brand }}</p>
          <p>Giá: {{ number_format($p->price) }} VND</p>
        </div>
      @endforeach
    </div>

    <div style="margin-top:16px;">{{ $products->links() }}</div>
  </main>
</div>
@endsection
