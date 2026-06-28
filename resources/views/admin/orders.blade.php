@extends('layouts.app')

@section('content')
<section class="page-head">
    <p class="eyebrow">Admin</p>
    <h1>Orders</h1>
</section>
<section class="panel">
    @foreach($orders as $order)
        <div class="order-row">
            <span>#{{ $order->id }}</span>
            <span>{{ $order->customer_name }}</span>
            <strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong>
            <form method="POST" action="/admin/orders/{{ $order->id }}" class="inline-form">
                @csrf
                @method('PATCH')
                <select name="status">
                    @foreach(['pending', 'paid', 'shipped', 'cancelled'] as $status)
                        <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
                <button class="button button-light">Save</button>
            </form>
        </div>
    @endforeach
    {{ $orders->links() }}
</section>
@endsection
