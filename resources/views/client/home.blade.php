@extends('client.layout')

@section('content')
<h2>Điện thoại mới nhất</h2>

<div class="row">
@foreach ($phones as $p)
<div class="col-md-3 mb-4">
    <div class="card">
        <img src="{{ asset('storage/' . $p->image) }}" class="card-img-top">
        <div class="card-body">
            <h5>{{ $p->name }}</h5>
            <p>{{ number_format($p->price) }} đ</p>
            <a href="/phones/{{ $p->id }}" class="btn btn-primary">Xem chi tiết</a>
        </div>
    </div>
</div>
@endforeach
</div>
@endsection
