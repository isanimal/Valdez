@extends('layouts.app')

@section('content')
<section class="page-head">
    <p class="eyebrow">Cart</p>
    <h1>Your selection</h1>
</section>

<section class="panel">
    @forelse($items as $item)
        <div class="cart-row">
            <div>
                <strong>{{ $item->product->name }}</strong>
                <p>Rp {{ number_format($item->product->price, 0, ',', '.') }}</p>
            </div>
            <form method="POST" action="/cart/items/{{ $item->id }}" class="inline-form">
                @csrf
                @method('PATCH')
                <input type="number" name="quantity" min="1" max="20" value="{{ $item->quantity }}">
                <button class="button button-light">Update</button>
            </form>
            <form method="POST" action="/cart/items/{{ $item->id }}">
                @csrf
                @method('DELETE')
                <button class="button button-danger">Remove</button>
            </form>
        </div>
    @empty
        <p>Cart masih kosong.</p>
    @endforelse

    <div class="summary">
        <span>Subtotal</span>
        <strong>Rp {{ number_format($subtotal, 0, ',', '.') }}</strong>
    </div>
    <a class="button button-dark" href="/checkout">Checkout</a>
</section>
@endsection
