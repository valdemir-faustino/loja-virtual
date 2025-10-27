@extends('layouts.app')

@section('title', 'Produtos')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h1>Produtos</h1>
        <a href="{{ route('products.create') }}" class="btn btn-primary">Adicionar Produto</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        @forelse($products as $product)
            <div class="col-md-3 mb-4">
                <div class="card h-100">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}">
                    @endif
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text">R$ {{ number_format($product->price, 2, ',', '.') }}</p>
                        <div class="mt-auto">
                            <a href="{{ route('products.show', $product) }}" class="btn btn-info btn-sm w-100 mb-1">Ver</a>
                            <a href="{{ route('products.edit', $product) }}"
                                class="btn btn-warning btn-sm w-100 mb-1">Editar</a>
                            <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline w-100">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm w-100"
                                    onclick="return confirm('Tem certeza?')">Deletar</button>
                            </form>
                            <form action="{{ route('cart.add', $product->id) }}" method="POST" class="w-100 mb-1">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm w-100">
                                    Adicionar ao Carrinho
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <p>Nenhum produto cadastrado.</p>
        @endforelse
    </div>
@endsection