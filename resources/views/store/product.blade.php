@extends('layouts.app')

@section('content')
<section class="product-detail">
    <div class="detail-media">
        <img src="{{ $product->image_path ? asset('storage/'.$product->image_path) : 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?auto=format&fit=crop&w=1200&q=85' }}" alt="{{ $product->name }}">
    </div>
    <div class="detail-copy">
        <p class="eyebrow">{{ $product->category->name }}</p>
        <h1>{{ $product->name }}</h1>
        <p>{{ $product->description }}</p>
        <strong class="price">Rp {{ number_format($product->price, 0, ',', '.') }}</strong>
        <form method="POST" action="/cart/{{ $product->slug }}" class="inline-form">
            @csrf
            <input type="number" name="quantity" min="1" max="20" value="1">
            <button class="button button-dark">Add to cart</button>
        </form>
    </div>
</section>

@if($related->isNotEmpty())
<section class="content-section">
    <h2>Related products</h2>
    <div class="product-grid">
        @foreach($related as $product)
            @include('components.product-card', ['product' => $product])
        @endforeach
    </div>
</section>
@endif
@endsection
