@extends('layouts.app')

@section('content')
<section class="page-head">
    <p class="eyebrow">Orders</p>
    <h1>Purchase history</h1>
</section>
<section class="panel">
    @forelse($orders as $order)
        <a class="order-row" href="/orders/{{ $order->id }}">
            <span>#{{ $order->id }}</span>
            <span>{{ ucfirst($order->status) }}</span>
            <strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong>
        </a>
    @empty
        <p>Belum ada order.</p>
    @endforelse
    {{ $orders->links() }}
</section>
@endsection
