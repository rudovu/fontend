@extends('client.layout')

@section('content')

<div class="row">
    <div class="col-md-5">
        <img src="{{ asset('storage/' . $phone->image) }}" class="img-fluid">
    </div>

    <div class="col-md-7">
        <h2>{{ $phone->name }}</h2>
        <h4>{{ number_format($phone->price) }} đ</h4>
        <p>{{ $phone->description }}</p>
        <a class="btn btn-success">Thêm vào giỏ (tùy chọn)</a>
    </div>
</div>

@endsection
