@extends('layouts.app')

@section('content')
<section class="page-head">
    <p class="eyebrow">Checkout</p>
    <h1>Shipping details</h1>
</section>

<section class="checkout-grid">
    <form method="POST" action="/checkout" class="form-panel">
        @csrf
        <label>Name <input name="customer_name" value="{{ old('customer_name', auth()->user()->name) }}" required></label>
        <label>Email <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required></label>
        <label>Phone <input name="phone" value="{{ old('phone') }}"></label>
        <label>Shipping address <textarea name="shipping_address" required>{{ old('shipping_address') }}</textarea></label>
        <button class="button button-dark">Place order</button>
    </form>
    <aside class="panel">
        <h2>Order summary</h2>
        @foreach($items as $item)
            <div class="row-between">
                <span>{{ $item->product->name }} x {{ $item->quantity }}</span>
                <strong>Rp {{ number_format($item->quantity * $item->product->price, 0, ',', '.') }}</strong>
            </div>
        @endforeach
        <div class="summary"><span>Shipping</span><strong>Rp {{ number_format($shippingFee, 0, ',', '.') }}</strong></div>
        <div class="summary"><span>Total</span><strong>Rp {{ number_format($subtotal + $shippingFee, 0, ',', '.') }}</strong></div>
    </aside>
</section>
@endsection
