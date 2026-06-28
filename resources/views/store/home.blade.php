@extends('layouts.app')

@section('content')
<section class="hero">
    <div class="hero-copy">
        <p class="eyebrow">Daily skin care</p>
        <h1>modern and affordable basic cosmetics</h1>
        <p>Clean formulas for bright, elastic, and comfortable skin routines.</p>
        <div class="actions">
            <a class="button button-dark" href="/products">Buy</a>
            <a class="button button-light" href="/blog">More info</a>
        </div>
    </div>
    <div class="hero-image">
        <img src="https://images.unsplash.com/photo-1596462502278-27bfdc403348?auto=format&fit=crop&w=1200&q=85" alt="Cosmetic serum and skincare products">
    </div>
</section>

<section class="section-grid">
    <div>
        <p class="eyebrow">Advantages</p>
        <h2>6 reasons to fall in love with Valdez</h2>
    </div>
    <div class="feature-list">
        <p>Balanced hydration for morning and evening use.</p>
        <p>Light textures that layer cleanly below makeup.</p>
        <p>Simple routines for dry, normal, and combination skin.</p>
    </div>
</section>

<section class="content-section">
    <div class="row-between section-title">
        <h2>Top products</h2>
        <a href="/products">View all</a>
    </div>
    <div class="product-grid">
        @foreach($featuredProducts as $product)
            @include('components.product-card', ['product' => $product])
        @endforeach
    </div>
</section>

<section class="content-section">
    <div class="row-between section-title">
        <h2>Skin journal</h2>
        <a href="/blog">Read blog</a>
    </div>
    <div class="blog-grid">
        @foreach($posts as $post)
            <article class="blog-card">
                <img src="{{ $post->image_path ? asset('storage/'.$post->image_path) : 'https://images.unsplash.com/photo-1612817288484-6f916006741a?auto=format&fit=crop&w=900&q=80' }}" alt="{{ $post->title }}">
                <h3><a href="/blog/{{ $post->slug }}">{{ $post->title }}</a></h3>
                <p>{{ $post->excerpt }}</p>
            </article>
        @endforeach
    </div>
</section>
@endsection
