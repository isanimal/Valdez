<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    private function authorizeAdmin(Request $request): void
    {
        abort_unless($request->user()?->isAdmin(), 403);
    }

    public function dashboard(Request $request)
    {
        $this->authorizeAdmin($request);

        return view('admin.dashboard', [
            'productsCount' => Product::count(),
            'postsCount' => BlogPost::count(),
            'ordersCount' => Order::count(),
            'revenue' => Order::sum('total'),
            'orders' => Order::latest()->take(6)->get(),
        ]);
    }

    public function products(Request $request)
    {
        $this->authorizeAdmin($request);

        return view('admin.products', [
            'products' => Product::with('category')->latest()->paginate(12),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function storeProduct(Request $request)
    {
        $this->authorizeAdmin($request);

        $data = $this->validateProduct($request);
        $data['slug'] = Str::slug($data['name']).'-'.Str::lower(Str::random(5));
        $data['is_featured'] = $request->boolean('is_featured');
        $data['image_path'] = $this->storeImage($request, 'image', 'products');

        Product::create($data);

        return back()->with('status', 'Produk dibuat.');
    }

    public function updateProduct(Request $request, Product $product)
    {
        $this->authorizeAdmin($request);

        $data = $this->validateProduct($request);
        $data['is_featured'] = $request->boolean('is_featured');

        if ($path = $this->storeImage($request, 'image', 'products')) {
            $data['image_path'] = $path;
        }

        $product->update($data);

        return back()->with('status', 'Produk diperbarui.');
    }

    public function destroyProduct(Request $request, Product $product)
    {
        $this->authorizeAdmin($request);
        $product->delete();

        return back()->with('status', 'Produk dihapus.');
    }

    public function posts(Request $request)
    {
        $this->authorizeAdmin($request);

        return view('admin.posts', [
            'posts' => BlogPost::latest()->paginate(12),
        ]);
    }

    public function storePost(Request $request)
    {
        $this->authorizeAdmin($request);

        $data = $this->validatePost($request);
        $data['slug'] = Str::slug($data['title']).'-'.Str::lower(Str::random(5));
        $data['user_id'] = $request->user()->id;
        $data['published_at'] = now();
        $data['image_path'] = $this->storeImage($request, 'image', 'blog');

        BlogPost::create($data);

        return back()->with('status', 'Post dibuat.');
    }

    public function destroyPost(Request $request, BlogPost $post)
    {
        $this->authorizeAdmin($request);
        $post->delete();

        return back()->with('status', 'Post dihapus.');
    }

    public function orders(Request $request)
    {
        $this->authorizeAdmin($request);

        return view('admin.orders', [
            'orders' => Order::with('user')->latest()->paginate(15),
        ]);
    }

    public function updateOrder(Request $request, Order $order)
    {
        $this->authorizeAdmin($request);

        $data = $request->validate([
            'status' => ['required', 'in:pending,paid,shipped,cancelled'],
        ]);

        $order->update($data);

        return back()->with('status', 'Status order diperbarui.');
    }

    private function validateProduct(Request $request): array
    {
        return $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:160'],
            'description' => ['required', 'string', 'max:3000'],
            'price' => ['required', 'integer', 'min:1000'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }

    private function validatePost(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'excerpt' => ['required', 'string', 'max:240'],
            'body' => ['required', 'string', 'max:10000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }

    private function storeImage(Request $request, string $field, string $directory): ?string
    {
        if (! $request->hasFile($field)) {
            return null;
        }

        $file = $request->file($field);
        $filename = Str::uuid().'.'.$file->extension();

        return $file->storeAs($directory, $filename, 'public');
    }
}
