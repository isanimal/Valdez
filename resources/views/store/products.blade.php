@extends('layouts.app')

@section('content')
<section class="page-head">
    <p class="eyebrow">Products</p>
    <h1>Skincare essentials</h1>
    <form class="filter-bar" method="GET" action="/products">
        <input name="q" value="{{ request('q') }}" placeholder="Search products">
        <select name="category">
            <option value="">All categories</option>
            @foreach($categories as $category)
                <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
            @endforeach
        </select>
        <button class="button button-dark">Filter</button>
    </form>
</section>

<section class="content-section">
    <div class="product-grid">
        @foreach($products as $product)
            @include('components.product-card', ['product' => $product])
        @endforeach
    </div>
    {{ $products->links() }}
</section>
@endsection
