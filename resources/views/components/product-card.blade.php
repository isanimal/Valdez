<article class="product-card">
    <a href="/products/{{ $product->slug }}" class="product-media">
        <img src="{{ $product->image_path ? asset('storage/'.$product->image_path) : 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?auto=format&fit=crop&w=900&q=80' }}" alt="{{ $product->name }}">
    </a>
    <div class="product-copy">
        <p class="eyebrow">{{ $product->category->name ?? 'Skincare' }}</p>
        <h3><a href="/products/{{ $product->slug }}">{{ $product->name }}</a></h3>
        <p>{{ Str::limit($product->description, 90) }}</p>
        <div class="row-between">
            <strong>Rp {{ number_format($product->price, 0, ',', '.') }}</strong>
            <span>{{ $product->stock }} stock</span>
        </div>
    </div>
</article>
