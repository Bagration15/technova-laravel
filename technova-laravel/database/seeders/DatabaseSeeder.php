<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Crear usuario admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@technova.test',
            'password' => Hash::make('password'),
            'is_admin' => true
        ]);
        
        // Crear usuario de prueba
        User::create([
            'name' => 'Julian Test',
            'email' => 'julian@test.com',
            'password' => Hash::make('12345678'),
            'is_admin' => false
        ]);

        // Crear productos
        $products = [
            // Laptops
            [
                'name' => 'Laptop UltraBook Pro',
                'description' => 'Laptop ultradelgada con procesador Intel Core i7, 16GB RAM, 512GB SSD',
                'price' => 1299.99,
                'discount_price' => 999.99,
                'image' => '/images/laptop.png',
                'stock' => 15,
                'sku' => 'LAP-001',
                'category' => 'Laptops',
                'featured' => true,
                'active' => true,
            ],
            [
                'name' => 'Gaming Laptop X15',
                'description' => 'Laptop gaming con RTX 4060, Intel i9, 32GB RAM, pantalla 144Hz',
                'price' => 2499.99,
                'discount_price' => null,
                'image' => '/images/laptop.png',
                'stock' => 8,
                'sku' => 'LAP-002',
                'category' => 'Laptops',
                'featured' => true,
                'active' => true,
            ],
            
            // Smartphones
            [
                'name' => 'Smartphone Pro Max',
                'description' => 'Smartphone flagship con cámara de 108MP, 256GB almacenamiento',
                'price' => 999.00,
                'discount_price' => 849.00,
                'image' => '/images/phone.png',
                'stock' => 25,
                'sku' => 'PHN-001',
                'category' => 'Smartphones',
                'featured' => true,
                'active' => true,
            ],
            [
                'name' => 'Smartphone Lite',
                'description' => 'Smartphone económico con buena relación calidad-precio',
                'price' => 299.00,
                'discount_price' => null,
                'image' => '/images/phone.png',
                'stock' => 50,
                'sku' => 'PHN-002',
                'category' => 'Smartphones',
                'featured' => false,
                'active' => true,
            ],
            
            // Accesorios
            [
                'name' => 'Auriculares Inalámbricos Pro',
                'description' => 'Auriculares con cancelación de ruido activa, 30h batería',
                'price' => 249.99,
                'discount_price' => 199.99,
                'image' => '/images/headphones.png',
                'stock' => 30,
                'sku' => 'ACC-001',
                'category' => 'Accesorios',
                'featured' => true,
                'active' => true,
            ],
            [
                'name' => 'Mouse Gaming RGB',
                'description' => 'Mouse gaming con 16000 DPI, iluminación RGB personalizable',
                'price' => 79.99,
                'discount_price' => null,
                'image' => '/images/mouse.png',
                'stock' => 40,
                'sku' => 'ACC-002',
                'category' => 'Accesorios',
                'featured' => false,
                'active' => true,
            ],
            [
                'name' => 'Teclado Mecánico',
                'description' => 'Teclado mecánico con switches azules, retroiluminación',
                'price' => 149.99,
                'discount_price' => 129.99,
                'image' => '/images/keyboard.png',
                'stock' => 20,
                'sku' => 'ACC-003',
                'category' => 'Accesorios',
                'featured' => false,
                'active' => true,
            ],
            
            // Tablets
            [
                'name' => 'Tablet Pro 12.9"',
                'description' => 'Tablet profesional con pantalla 12.9", 128GB, compatible con stylus',
                'price' => 899.00,
                'discount_price' => null,
                'image' => '/images/tablet.png',
                'stock' => 12,
                'sku' => 'TAB-001',
                'category' => 'Tablets',
                'featured' => true,
                'active' => true,
            ],
            
            // Monitores
            [
                'name' => 'Monitor 4K 27"',
                'description' => 'Monitor 4K IPS con 99% sRGB, ideal para diseño',
                'price' => 599.99,
                'discount_price' => 499.99,
                'image' => '/images/monitor.png',
                'stock' => 10,
                'sku' => 'MON-001',
                'category' => 'Monitores',
                'featured' => false,
                'active' => true,
            ],
            [
                'name' => 'Monitor Gaming 144Hz',
                'description' => 'Monitor gaming 27" Full HD, 144Hz, 1ms respuesta',
                'price' => 399.99,
                'discount_price' => null,
                'image' => '/images/monitor.png',
                'stock' => 3,
                'sku' => 'MON-002',
                'category' => 'Monitores',
                'featured' => false,
                'active' => true,
            ],
        ];
        
        foreach ($products as $product) {
            Product::create(array_merge($product, [
                'created_at' => now(),
                'updated_at' => now()
            ]));
        }
    }
}

