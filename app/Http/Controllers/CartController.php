<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Mostrar itens do carrinho
    public function index(Request $request)
    {
        $cart = $request->session()->get('cart', []);
        return view('cart.index', compact('cart'));
    }

    // Adicionar produto ao carrinho
    public function add(Request $request, Product $product)
    {
        $cart = $request->session()->get('cart', []);

        // Quantidade atual do produto no carrinho
        $currentQty = isset($cart[$product->id]) ? $cart[$product->id]['quantity'] : 0;

        // Checar estoque disponível
        if ($currentQty + 1 > $product->stock) {
            return redirect()->back()->with('error', 'Não há estoque suficiente para este produto.');
        }

        // Se o produto já existir, aumenta a quantidade
        if(isset($cart[$product->id])) {
            $cart[$product->id]['quantity']++;
        } else {
            $cart[$product->id] = [
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => 1,
                'image' => $product->image,
            ];
        }

        $request->session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Produto adicionado ao carrinho!');
    }

    // Remover produto do carrinho
    public function remove(Request $request, $id)
    {
        $cart = $request->session()->get('cart', []);
        if(isset($cart[$id])) {
            unset($cart[$id]);
            $request->session()->put('cart', $cart);
        }
        return redirect()->back()->with('success', 'Produto removido do carrinho!');
    }

    // Limpar todo o carrinho
    public function clear(Request $request)
    {
        $request->session()->forget('cart');
        return redirect()->back()->with('success', 'Carrinho esvaziado!');
    }
}