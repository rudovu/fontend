@extends('layouts.master')
@section('title',$product->name)
@section('content')
<div style="display:flex; gap:20px;">
  <div style="width:50%;">
    <img src="{{ $product->image ? asset('storage/'.$product->image) : asset('images/default.jpg') }}" style="width:100%; object-fit:cover;">
  </div>
  <div style="flex:1;">
    <h1>{{ $product->name }}</h1>
    <p>Thương hiệu: {{ $product->brand }}</p>
    <p>Danh mục: {{ $product->category->name ?? '-' }}</p>
    <p>Giá: <strong>{{ number_format($product->price) }} VND</strong></p>
    <hr>
    <p>{!! nl2br(e($product->description)) !!}</p>
  </div>
</div>
@endsection
