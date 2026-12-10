<?php
// Debug script to check current state
require 'vendor/autoload.php';

$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

// Bootstrap the application
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Get categories
$categories = App\Models\Category::all(['id', 'name', 'slug']);
echo "Categories:\n";
foreach ($categories as $c) {
    echo "  ID:{$c->id} | Name:{$c->name} | slug:{$c->slug}\n";
}

// Get products
$products = App\Models\Product::all(['id', 'name', 'sku', 'price', 'image', 'category_id']);
echo "\nProducts:\n";
foreach ($products as $p) {
    $catName = $p->category ? $p->category->name : 'no category';
    echo "  ID:{$p->id} | Name:{$p->name} | SKU:{$p->sku} | Price:Rp".number_format($p->price, 0, ',', '.') . " | Image:{$p->image} | Category:{$catName}\n";
}