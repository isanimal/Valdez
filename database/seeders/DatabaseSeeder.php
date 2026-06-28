<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Valdez Admin',
            'email' => 'admin@valdez.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Valdez Seller',
            'email' => 'seller@valdez.test',
            'password' => Hash::make('password'),
            'role' => 'seller',
        ]);

        User::create([
            'name' => 'Valdez Customer',
            'email' => 'customer@valdez.test',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        $categories = collect([
            ['name' => 'Cleanser', 'description' => 'Gentle daily face wash and cleansing balm.'],
            ['name' => 'Serum', 'description' => 'Targeted actives for hydration and glow.'],
            ['name' => 'Moisturizer', 'description' => 'Barrier care for daily comfort.'],
            ['name' => 'Sunscreen', 'description' => 'Lightweight daytime protection.'],
        ])->mapWithKeys(fn ($category) => [
            $category['name'] => Category::create($category + ['slug' => Str::slug($category['name'])]),
        ]);

        $products = [
            ['Hydra Cloud Cleanser', 'Cleanser', 79000, 42, true, 'A soft gel cleanser that removes sunscreen and daily buildup without leaving skin tight.'],
            ['Barrier Milk Moisturizer', 'Moisturizer', 129000, 35, true, 'A cushiony cream with ceramide complex and hyaluronic acid for daily barrier support.'],
            ['Dewdrop Hyaluronic Serum', 'Serum', 149000, 28, true, 'A fast-absorbing serum that layers hydration for plump-looking skin.'],
            ['Bright C Daily Serum', 'Serum', 169000, 21, false, 'A gentle vitamin C derivative formula for an even-looking glow.'],
            ['Soft Shield SPF 50', 'Sunscreen', 139000, 50, true, 'A lightweight sunscreen with a comfortable satin finish.'],
            ['Night Repair Cream', 'Moisturizer', 159000, 18, false, 'An evening moisturizer with peptides and nourishing lipids.'],
        ];

        foreach ($products as [$name, $category, $price, $stock, $featured, $description]) {
            Product::create([
                'category_id' => $categories[$category]->id,
                'name' => $name,
                'slug' => Str::slug($name),
                'description' => $description,
                'price' => $price,
                'stock' => $stock,
                'is_featured' => $featured,
            ]);
        }

        foreach ([
            ['How to layer hydrating serum', 'A simple routine for cleanser, serum, moisturizer, and SPF.', 'Start with freshly cleansed skin, apply a small amount of serum while the skin is slightly damp, then seal it with moisturizer. In the morning, finish with sunscreen.'],
            ['Choosing moisturizer by texture', 'Gel, lotion, and cream textures serve different routines.', 'Gel textures are useful for humid mornings, lotions fit most daily routines, and richer creams work well at night or for dry patches.'],
            ['A practical sunscreen routine', 'Daily SPF works best when it is easy to repeat.', 'Keep sunscreen near your morning essentials and apply generously before outdoor exposure. Reapply when sweating or after extended sun exposure.'],
        ] as [$title, $excerpt, $body]) {
            BlogPost::create([
                'user_id' => $admin->id,
                'title' => $title,
                'slug' => Str::slug($title),
                'excerpt' => $excerpt,
                'body' => $body,
                'published_at' => now(),
            ]);
        }
    }
}
