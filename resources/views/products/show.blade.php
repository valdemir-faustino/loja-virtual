@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="card mb-3">
    @if($product->image)
        <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}">
    @endif
    <div class="card-body">
        <h2 class="card-title">{{ $product->name }}</h2>
        <p class="card-text">R$ {{ number_format($product->price, 2, ',', '.') }}</p>
        <p class="card-text">{{ $product->description }}</p>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">Voltar</a>
        <a href="#" class="btn btn-success">Comprar</a>
    </div>
</div>
@endsection
