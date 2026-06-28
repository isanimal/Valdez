@extends('layouts.app')

@section('content')
<section class="page-head">
    <p class="eyebrow">Order #{{ $order->id }}</p>
    <h1>{{ ucfirst($order->status) }}</h1>
</section>
<section class="panel">
    @foreach($order->items as $item)
        <div class="row-between">
            <span>{{ $item->product_name }} x {{ $item->quantity }}</span>
            <strong>Rp {{ number_format($item->line_total, 0, ',', '.') }}</strong>
        </div>
    @endforeach
    <div class="summary"><span>Total</span><strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong></div>
    <p>{{ $order->shipping_address }}</p>
</section>
@endsection
