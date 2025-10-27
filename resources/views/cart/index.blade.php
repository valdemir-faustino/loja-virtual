@extends('layouts.app')

@section('title', 'Carrinho de Compras')

@section('content')
<h1>Carrinho de Compras</h1>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(count($cart) > 0)
<table class="table">
    <thead>
        <tr>
            <th>Produto</th>
            <th>Preço</th>
            <th>Quantidade</th>
            <th>Total</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        @php $grandTotal = 0; @endphp
        @foreach($cart as $id => $item)
            @php $total = $item['price'] * $item['quantity']; $grandTotal += $total; @endphp
            <tr>
                <td>
                    @if($item['image'])
                        <img src="{{ asset('storage/' . $item['image']) }}" width="50" class="me-2">
                    @endif
                    {{ $item['name'] }}
                </td>
                <td>R$ {{ number_format($item['price'], 2, ',', '.') }}</td>
                <td>{{ $item['quantity'] }}</td>
                <td>R$ {{ number_format($total, 2, ',', '.') }}</td>
                <td>
                    <form action="{{ route('cart.remove', $id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm">Remover</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
<h4>Total: R$ {{ number_format($grandTotal, 2, ',', '.') }}</h4>

<form action="{{ route('cart.clear') }}" method="POST">
    @csrf
    <button type="submit" class="btn btn-warning">Esvaziar Carrinho</button>
</form>

@else
<p>O carrinho está vazio.</p>
@endif

<a href="{{ route('products.index') }}" class="btn btn-secondary mt-3">Continuar Comprando</a>
@endsection
