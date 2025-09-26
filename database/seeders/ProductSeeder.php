<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {

        $electronics = Category::where('slug', 'electronics')->first();
        $smartphones = Category::where('slug', 'smartphones')->first();
        $laptops = Category::where('slug', 'laptops')->first();
        $clothing = Category::where('slug', 'clothing')->first();


        if ($smartphones) {

            Product::create([
                'name' => 'iPhone 15 Pro',
                'description' => 'Latest iPhone with A17 Pro chip, titanium design, and advanced camera system. Features a 6.1-inch Super Retina XDR display.',
                'price' => 999.99,
                'image_url' => 'https://images.unsplash.com/photo-1592750475338-74b7b21085ab?w=500',
                'inventory_count' => 25,
                'category_id' => $smartphones->id,
            ]);

            Product::create([
                'name' => 'Samsung Galaxy S24 Ultra',
                'description' => 'Premium Android smartphone with S Pen, 200MP camera, and 6.8-inch Dynamic AMOLED display. Perfect for productivity and creativity.',
                'price' => 1199.99,
                'image_url' => 'https://images.unsplash.com/photo-1610945265064-0e34e5519bbf?w=500',
                'inventory_count' => 18,
                'category_id' => $smartphones->id,
            ]);

            Product::create([
                'name' => 'Google Pixel 8',
                'description' => 'Pure Android experience with Google Tensor G3 chip and exceptional camera AI. Features 6.2-inch Actua display.',
                'price' => 699.99,
                'image_url' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=500',
                'inventory_count' => 22,
                'category_id' => $smartphones->id,
            ]);

            Product::create([
                'name' => 'OnePlus 12',
                'description' => 'Flagship killer with Snapdragon 8 Gen 3, 100W fast charging, and OxygenOS. Premium performance at competitive price.',
                'price' => 799.99,
                'image_url' => 'https://images.unsplash.com/photo-1598300042247-d088f8ab3a91?w=500',
                'inventory_count' => 15,
                'category_id' => $smartphones->id,
            ]);
        }

        // Laptops
        if ($laptops) {
            Product::create([
                'name' => 'MacBook Pro 16-inch M3 Pro',
                'description' => 'Professional laptop with M3 Pro chip, 18GB RAM, 512GB SSD. Perfect for creative professionals and developers.',
                'price' => 2499.99,
                'image_url' => 'https://images.unsplash.com/photo-1541807084-5c52b6b3adef?w=500',
                'inventory_count' => 12,
                'category_id' => $laptops->id,
            ]);

            Product::create([
                'name' => 'Dell XPS 13',
                'description' => 'Ultra-portable laptop with Intel Core i7, 16GB RAM, 1TB SSD. Premium build quality with InfinityEdge display.',
                'price' => 1299.99,
                'image_url' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=500',
                'inventory_count' => 20,
                'category_id' => $laptops->id,
            ]);

            Product::create([
                'name' => 'ThinkPad X1 Carbon',
                'description' => 'Business laptop with military-grade durability, Intel Core i7, 32GB RAM. Legendary ThinkPad keyboard and reliability.',
                'price' => 1899.99,
                'image_url' => 'https://images.unsplash.com/photo-1588872657578-7efd1f1555ed?w=500',
                'inventory_count' => 8,
                'category_id' => $laptops->id,
            ]);

            Product::create([
                'name' => 'HP Spectre x360',
                'description' => '2-in-1 convertible laptop with OLED display, Intel Evo platform, and premium design. Perfect for versatile computing.',
                'price' => 1399.99,
                'image_url' => 'https://images.unsplash.com/photo-1587614387466-0a72ca909e16?w=500',
                'inventory_count' => 14,
                'category_id' => $laptops->id,
            ]);

            Product::create([
                'name' => 'ASUS ROG Zephyrus G16',
                'description' => 'Gaming laptop with RTX 4070, AMD Ryzen 9, 32GB RAM. Ultra-slim design meets high-performance gaming.',
                'price' => 2199.99,
                'image_url' => 'https://images.unsplash.com/photo-1603302576837-37561b2e2302?w=500',
                'inventory_count' => 6,
                'category_id' => $laptops->id,
            ]);
        }

        // Electronics (general)
        if ($electronics) {
            Product::create([
                'name' => 'iPad Pro 12.9-inch',
                'description' => 'Professional tablet with M2 chip, Liquid Retina XDR display, and Apple Pencil support. Perfect for digital art and productivity.',
                'price' => 1099.99,
                'image_url' => 'https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?w=500',
                'inventory_count' => 16,
                'category_id' => $electronics->id,
            ]);

            Product::create([
                'name' => 'Sony WH-1000XM5',
                'description' => 'Premium noise-canceling headphones with industry-leading noise cancellation and 30-hour battery life.',
                'price' => 399.99,
                'image_url' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=500',
                'inventory_count' => 35,
                'category_id' => $electronics->id,
            ]);

            Product::create([
                'name' => 'Apple Watch Series 9',
                'description' => 'Advanced health and fitness tracking with ECG, blood oxygen monitoring, and comprehensive workout tracking.',
                'price' => 399.99,
                'image_url' => 'https://images.unsplash.com/photo-1434493789847-2f02dc6ca35d?w=500',
                'inventory_count' => 28,
                'category_id' => $electronics->id,
            ]);

            Product::create([
                'name' => 'Nintendo Switch OLED',
                'description' => 'Portable gaming console with vibrant OLED screen, enhanced audio, and versatile gaming modes.',
                'price' => 349.99,
                'image_url' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=500',
                'inventory_count' => 42,
                'category_id' => $electronics->id,
            ]);
        }

        // Clothing
        if ($clothing) {
            Product::create([
                'name' => 'Premium Cotton T-Shirt',
                'description' => '100% organic cotton t-shirt with comfortable fit. Available in multiple colors and sizes.',
                'price' => 29.99,
                'image_url' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=500',
                'inventory_count' => 150,
                'category_id' => $clothing->id,
            ]);

            Product::create([
                'name' => 'Denim Jacket',
                'description' => 'Classic denim jacket with modern fit. Made from premium denim with vintage-inspired details.',
                'price' => 89.99,
                'image_url' => 'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=500',
                'inventory_count' => 75,
                'category_id' => $clothing->id,
            ]);

            Product::create([
                'name' => 'Wireless Running Shoes',
                'description' => 'High-performance running shoes with responsive cushioning and breathable mesh upper.',
                'price' => 129.99,
                'image_url' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500',
                'inventory_count' => 88,
                'category_id' => $clothing->id,
            ]);

            Product::create([

                'name' => 'Wool Blend Sweater',
                'description' => 'Cozy wool blend sweater perfect for cooler weather. Soft, warm, and stylish design.',
                'price' => 79.99,
                'image_url' => 'https://images.unsplash.com/photo-1434389677669-e08b4cac3105?w=500',
                'inventory_count' => 64,
                'category_id' => $clothing->id,
            ]);

            Product::create([
                'name' => 'Designer Sunglasses',
                'description' => 'Premium sunglasses with UV protection and polarized lenses. Stylish frames with superior craftsmanship.',
                'price' => 199.99,
                'image_url' => 'https://images.unsplash.com/photo-1508296695146-257a814070b4?w=500',
                'inventory_count' => 45,
                'category_id' => $clothing->id,
            ]);
        }

        // Some low inventory items for testing
        if ($electronics) {
            Product::create([
                'name' => 'Limited Edition Gaming Controller',
                'description' => 'Special edition wireless gaming controller with customizable buttons and RGB lighting. Limited stock available.',
                'price' => 79.99,
                'image_url' => 'https://images.unsplash.com/photo-1592840062661-f4fbb03ad5a8?w=500',
                'inventory_count' => 3,
                'category_id' => $electronics->id,
            ]);

            Product::create([
                'name' => 'Vintage Mechanical Keyboard',
                'description' => 'Retro-style mechanical keyboard with Cherry MX switches and customizable keycaps. Perfect for enthusiasts.',
                'price' => 149.99,
                'image_url' => 'https://images.unsplash.com/photo-1541140532154-b024d705b90a?w=500',
                'inventory_count' => 2,
                'category_id' => $electronics->id,
            ]);

            Product::create([
                'name' => '4K Webcam Pro',
                'description' => 'Professional 4K webcam with auto-focus, noise reduction, and studio-quality video for content creators.',
                'price' => 199.99,
                'image_url' => 'https://images.unsplash.com/photo-1587825140708-dfaf72ae4b04?w=500',
                'inventory_count' => 1,
                'category_id' => $electronics->id,
            ]);

            Product::create([
                'name' => 'Smart Home Hub',
                'description' => 'Central control hub for smart home devices with voice control and app integration.',
                'price' => 129.99,
                'image_url' => 'https://images.unsplash.com/photo-1558618047-3c8c76ca7d13?w=500',
                'inventory_count' => 67,
                'category_id' => $electronics->id,
            ]);

        }
    }
}
