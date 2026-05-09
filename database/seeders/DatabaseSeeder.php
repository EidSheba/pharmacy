<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@pharmacare.com'],
            [
                'name' => 'Admin PharmaCare',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'phone' => '+20-100-000-0001',
            ]
        );

        // Sample customers
        $customers = [];
        $names = ['Ahmed Hassan', 'Sara Khalil', 'Mahmoud Ali', 'Fatima Nour', 'Omar Youssef', 'Nora Ibrahim', 'Khaled Samir', 'Reem Mohamed'];
        foreach ($names as $i => $name) {
            $customers[] = User::firstOrCreate(
                ['email' => 'customer' . ($i + 1) . '@example.com'],
                [
                    'name' => $name,
                    'password' => Hash::make('password'),
                    'role' => 'customer',
                    'phone' => '+20-10' . rand(0, 9) . '-' . rand(1000000, 9999999),
                ]
            );
        }

        // Categories
        $categories = [];
        $cats = [
            ['name' => 'Medicines & Prescriptions', 'slug' => 'medicines',     'icon' => '💊'],
            ['name' => 'Vitamins & Supplements',    'slug' => 'vitamins',       'icon' => '🌿'],
            ['name' => 'Skin & Beauty Care',         'slug' => 'skin-care',     'icon' => '✨'],
            ['name' => 'Baby & Mother',              'slug' => 'baby-mother',   'icon' => '👶'],
            ['name' => 'Medical Devices',            'slug' => 'medical-devices','icon' => '🩺'],
            ['name' => 'Personal Care',              'slug' => 'personal-care', 'icon' => '🧴'],
        ];
        foreach ($cats as $cat) {
            $categories[] = Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        // Create sample products
        $createdProducts = [];
        $sampleProducts = [
            [
                'name' => 'Vitamin C 1000mg',
                'brand' => 'HealthPlus',
                'category_id' => $categories[0]->id, // Medicines & Prescriptions
                'price' => 14.99,
                'original_price' => 19.99,
                'discount' => 30,
                'description' => 'PharmaCare Vitamin C 1000mg provides a potent dose of ascorbic acid, the body\'s key antioxidant vitamin.',
                'ingredients' => 'Ascorbic Acid (Vitamin C) 1000mg, Microcrystalline Cellulose, Stearic Acid',
                'how_to_use' => 'Take one tablet daily with a meal',
                'stock' => 47,
                'sku' => 'VIT-C-1000',
                'featured' => true,
                'active' => true,
            ],
            [
                'name' => 'Omega-3 Fish Oil',
                'brand' => 'NutriCore',
                'category_id' => $categories[1]->id, // Vitamins & Supplements
                'price' => 22.50,
                'original_price' => 29.99,
                'discount' => 25,
                'description' => 'Each softgel delivers 1200mg of fish oil concentrate providing 360mg EPA and 240mg DHA.',
                'ingredients' => 'Fish Oil Concentrate 1200mg (EPA 360mg, DHA 240mg), Gelatin, Glycerin',
                'how_to_use' => 'Take one softgel three times daily with meals',
                'stock' => 32,
                'sku' => 'OMG-3-90',
                'featured' => true,
                'active' => true,
            ],
            [
                'name' => 'Deep Hydration Cream',
                'brand' => 'DermaCare',
                'category_id' => $categories[2]->id, // Skin & Beauty
                'price' => 28.00,
                'original_price' => 38.00,
                'discount' => 26,
                'description' => 'DermaCare Deep Hydration Cream combines a multi-layered moisturizing system with hyaluronic acid.',
                'ingredients' => 'Aqua, Glycerin, Hyaluronic Acid, Ceramide NP, Niacinamide',
                'how_to_use' => 'Apply to cleansed face and neck morning and evening',
                'stock' => 89,
                'sku' => 'SKN-HYD-001',
                'featured' => true,
                'active' => true,
            ],
            [
                'name' => 'Complete Multivitamin',
                'brand' => 'HealthPlus',
                'category_id' => $categories[1]->id, // Vitamins & Supplements
                'price' => 24.99,
                'original_price' => 34.99,
                'discount' => 29,
                'description' => 'HealthPlus Complete Multivitamin provides a full spectrum of essential vitamins and minerals.',
                'ingredients' => 'Vitamin A, B-complex, C, D, E, K, Calcium, Iron, Magnesium, Zinc',
                'how_to_use' => 'Take one tablet daily with a meal',
                'stock' => 65,
                'sku' => 'MUL-COMP-001',
                'featured' => false,
                'active' => true,
            ],
            [
                'name' => 'First Aid Kit',
                'brand' => 'MediCare',
                'category_id' => $categories[4]->id, // Medical Devices
                'price' => 35.00,
                'original_price' => 45.00,
                'discount' => 22,
                'description' => 'Complete first aid kit with all essential medical supplies for home and travel.',
                'ingredients' => 'Bandages, Antiseptic wipes, Gauze pads, Medical tape, Scissors, Gloves',
                'how_to_use' => 'Use supplies as needed for minor injuries and emergencies',
                'stock' => 15,
                'sku' => 'FAK-001',
                'featured' => false,
                'active' => true,
            ],
        ];

        foreach ($sampleProducts as $productData) {
            $baseSlug = \Str::slug($productData['name']);
            $productData['slug'] = $baseSlug . '-' . substr(md5(microtime()), 0, 8);
            if (!empty($productData['sku'])) {
                $productData['sku'] = $productData['sku'] . '-' . substr(md5(microtime()), 0, 4);
            }
            $product = Product::create($productData);
            $createdProducts[] = $product;
        }

        // Sample Orders
        $statuses      = ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'];
        $statusWeights = [5, 10, 8, 15, 55, 7];

        for ($i = 0; $i < 60; $i++) {
            if (empty($createdProducts)) break;
            
            $customer   = $customers[array_rand($customers)];
            $product    = $createdProducts[array_rand($createdProducts)];
            $qty        = rand(1, 5);
            $subtotal   = $product->price * $qty;
            $discount   = rand(0, 1) ? round($subtotal * 0.1, 2) : 0;
            $total      = $subtotal - $discount;
            $shipping   = $total >= 200 ? 0 : 30;
            $statusIdx  = $this->weightedRandom($statusWeights);
            $daysAgo    = rand(0, 90);

            $order = Order::create([
                'user_id'          => $customer->id,
                'order_number'     => 'ORD-' . strtoupper(Str::random(8)),
                'status'           => $statuses[$statusIdx],
                'subtotal'         => $subtotal,
                'discount'         => $discount,
                'shipping'         => $shipping,
                'total'            => $total + $shipping,
                'customer_name'    => $customer->name,
                'customer_email'   => $customer->email,
                'payment_method'   => rand(0, 1) ? 'cash' : 'card',
                'payment_status'   => $statuses[$statusIdx] === 'delivered' ? 'paid' : 'pending',
                'notes'            => null,
                'created_at'       => Carbon::now()->subDays($daysAgo)->subHours(rand(0, 23)),
                'updated_at'       => Carbon::now()->subDays($daysAgo),
            ]);

            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $product->id,
                'quantity'   => $qty,
                'price'      => $product->price,
            ]);
        }

        // Settings — all English
        $settings = [
            ['key' => 'phone_1',            'value' => '+20-100-123-4567'],
            ['key' => 'phone_2',            'value' => '+20-111-987-6543'],
            ['key' => 'email',              'value' => 'info@pharmacare.com'],
            ['key' => 'address',            'value' => '123 Health Street, Cairo, Egypt'],
            ['key' => 'facebook',           'value' => 'https://facebook.com/pharmacare'],
            ['key' => 'instagram',          'value' => 'https://instagram.com/pharmacare'],
            ['key' => 'twitter',            'value' => 'https://twitter.com/pharmacare'],
            ['key' => 'whatsapp',           'value' => '+201001234567'],
            ['key' => 'offer_active',       'value' => '1'],
            ['key' => 'offer_title',        'value' => 'Summer Sale — Up to 50% Off!'],
            ['key' => 'offer_subtitle',     'value' => 'Exclusive discounts on top health & wellness products'],
            ['key' => 'offer_discount',     'value' => '50'],
            ['key' => 'offer_end_date',     'value' => Carbon::now()->addDays(7)->toDateTimeString()],
            ['key' => 'free_shipping_amount','value' => '200'],
        ];

        foreach ($settings as $s) {
            Setting::updateOrCreate(['key' => $s['key']], ['value' => $s['value']]);
        }
    }

    private function weightedRandom(array $weights): int
    {
        $total      = array_sum($weights);
        $rand       = rand(1, $total);
        $cumulative = 0;
        foreach ($weights as $i => $w) {
            $cumulative += $w;
            if ($rand <= $cumulative) return $i;
        }
        return count($weights) - 1;
    }
}
