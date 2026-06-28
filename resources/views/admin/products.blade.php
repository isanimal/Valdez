@extends('layouts.app')

@section('content')
<section class="page-head">
    <p class="eyebrow">Admin</p>
    <h1>Products</h1>
</section>
<section class="admin-grid">
    <form method="POST" action="/admin/products" enctype="multipart/form-data" class="form-panel">
        @csrf
        <h2>New product</h2>
        <label>Category <select name="category_id" required>@foreach($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach</select></label>
        <label>Name <input name="name" required></label>
        <label>Description <textarea name="description" required></textarea></label>
        <label>Price <input type="number" name="price" min="1000" required></label>
        <label>Stock <input type="number" name="stock" min="0" required></label>
        <label>Image <input type="file" name="image" accept="image/jpeg,image/png,image/webp"></label>
        <label class="check"><input type="checkbox" name="is_featured" value="1"> Featured</label>
        <button class="button button-dark">Save</button>
    </form>
    <div class="panel">
        @foreach($products as $product)
            <details class="admin-item">
                <summary>{{ $product->name }} <span>Rp {{ number_format($product->price, 0, ',', '.') }}</span></summary>
                <form method="POST" action="/admin/products/{{ $product->slug }}" enctype="multipart/form-data" class="compact-form">
                    @csrf
                    @method('PATCH')
                    <select name="category_id">@foreach($categories as $category)<option value="{{ $category->id }}" @selected($product->category_id === $category->id)>{{ $category->name }}</option>@endforeach</select>
                    <input name="name" value="{{ $product->name }}" required>
                    <textarea name="description" required>{{ $product->description }}</textarea>
                    <input type="number" name="price" value="{{ $product->price }}" min="1000" required>
                    <input type="number" name="stock" value="{{ $product->stock }}" min="0" required>
                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp">
                    <label class="check"><input type="checkbox" name="is_featured" value="1" @checked($product->is_featured)> Featured</label>
                    <button class="button button-light">Update</button>
                </form>
                <form method="POST" action="/admin/products/{{ $product->slug }}">
                    @csrf
                    @method('DELETE')
                    <button class="button button-danger">Delete</button>
                </form>
            </details>
        @endforeach
        {{ $products->links() }}
    </div>
</section>
@endsection
