@extends('layouts.app')

@section('content')
<section class="page-head">
    <p class="eyebrow">Admin</p>
    <h1>Store dashboard</h1>
</section>
<section class="stats-grid">
    <div class="stat"><span>Products</span><strong>{{ $productsCount }}</strong></div>
    <div class="stat"><span>Posts</span><strong>{{ $postsCount }}</strong></div>
    <div class="stat"><span>Orders</span><strong>{{ $ordersCount }}</strong></div>
    <div class="stat"><span>Revenue</span><strong>Rp {{ number_format($revenue, 0, ',', '.') }}</strong></div>
</section>
<section class="panel">
    <div class="admin-tabs">
        <a href="/admin/products">Products</a>
        <a href="/admin/posts">Blog</a>
        <a href="/admin/orders">Orders</a>
    </div>
    @foreach($orders as $order)
        <div class="order-row">
            <span>#{{ $order->id }}</span>
            <span>{{ $order->customer_name }}</span>
            <span>{{ ucfirst($order->status) }}</span>
            <strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong>
        </div>
    @endforeach
</section>
@endsection
