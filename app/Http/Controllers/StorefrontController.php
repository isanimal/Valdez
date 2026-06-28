<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class StorefrontController extends Controller
{
    public function home()
    {
        return view('store.home', [
            'featuredProducts' => Product::with('category')->where('is_featured', true)->take(6)->get(),
            'posts' => BlogPost::latest('published_at')->take(3)->get(),
        ]);
    }

    public function products(Request $request)
    {
        $products = Product::with('category')
            ->when($request->filled('q'), fn ($query) => $query->where('name', 'like', '%'.$request->q.'%'))
            ->when($request->filled('category'), fn ($query) => $query->whereHas('category', fn ($category) => $category->where('slug', $request->category)))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('store.products', [
            'products' => $products,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function product(Product $product)
    {
        return view('store.product', [
            'product' => $product->load('category'),
            'related' => Product::where('category_id', $product->category_id)->whereKeyNot($product->id)->take(3)->get(),
        ]);
    }

    public function blog()
    {
        return view('store.blog', [
            'posts' => BlogPost::latest('published_at')->paginate(6),
        ]);
    }

    public function post(BlogPost $post)
    {
        return view('store.post', ['post' => $post->load('user')]);
    }
}
