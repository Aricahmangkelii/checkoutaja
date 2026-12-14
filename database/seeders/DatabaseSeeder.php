<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Banner;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        // 1. Akun Admin
        $admin = User::create([
            'name' => 'Admin CHECKOUTAJA',
            'email' => 'admin@checkoutaja.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '081234567890',
            'address' => 'Jakarta, Indonesia'
        ]);

        // 2. Akun Seller 1
        $seller1 = User::create([
            'name' => 'Budi Store',
            'email' => 'budi@checkoutaja.com',
            'password' => Hash::make('password'),
            'role' => 'seller',
            'phone' => '081298765432',
            'address' => 'Bandung, Jawa Barat'
        ]);

        // 3. Kategori Produk
        $categories = [
            ['name' => 'Buku',          'slug' => 'buku',          'icon' => 'fas fa-book'],
            ['name' => 'Elektronik',    'slug' => 'elektronik',    'icon' => 'fas fa-laptop'],
            ['name' => 'Fashion',       'slug' => 'fashion',       'icon' => 'fas fa-shirt'],
            ['name' => 'Hobi',          'slug' => 'hobi',          'icon' => 'fas fa-palette'],
            ['name' => 'Jasa',          'slug' => 'jasa',          'icon' => 'fas fa-screwdriver-wrench'],
            ['name' => 'Kecantikan',    'slug' => 'kecantikan',    'icon' => 'fas fa-spa'],
            ['name' => 'Kerajinan',     'slug' => 'kerajinan',     'icon' => 'fas fa-hands'],
            ['name' => 'Mainan',        'slug' => 'mainan',        'icon' => 'fas fa-puzzle-piece'],
            ['name' => 'Makanan',       'slug' => 'makanan',       'icon' => 'fas fa-utensils'],
            ['name' => 'Minuman',       'slug' => 'minuman',       'icon' => 'fas fa-mug-hot'],
            ['name' => 'Olahraga',      'slug' => 'olahraga',      'icon' => 'fas fa-futbol'],
            ['name' => 'Otomotif',      'slug' => 'otomotif',      'icon' => 'fas fa-car'],
            ['name' => 'Rumah Tangga',  'slug' => 'rumah-tangga',  'icon' => 'fas fa-house'],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        // 4. Produk Contoh
        $product = Product::create([
            'user_id' => $seller1->id,
            'category_id' => Category::where('slug', 'elektronik')->value('id'),
            'name' => 'Smartphone Android 5G',
            'slug' => 'smartphone-android-5g',
            'description' => 'Smartphone canggih RAM besar baterai tahan lama.',
            'price' => 2500000,
            'stock' => 15,
            'city' => 'Bandung',
            'province' => 'Jawa Barat',
            'is_active' => true
        ]);

        ProductImage::create([
            'product_id' => $product->id,
            'image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=600&auto=format&fit=crop&q=80'
        ]);

        // 5. Banner Promosi
        Banner::create([
            'title' => 'Temukan Produk Favoritmu di CHECKOUTAJA',
            'subtitle' => 'Belanja lebih mudah dan mulai jual produkmu sendiri.',
            'image' => 'https://images.unsplash.com/photo-1607083206869-4c7672e72a8a?w=1200&auto=format&fit=crop&q=80',
            'is_active' => true
        ]);
    }
}