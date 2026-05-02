<?php

namespace Database\Seeders;

use App\Models\Module;
use App\Models\Store;
use App\Models\Vendor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class EventMarketplaceSellerSeeder extends Seeder
{
    public function run(): void
    {
        $module = Module::query()->first();

        if (! $module) {
            return;
        }

        $profiles = [
            [
                'vendor' => [
                    'f_name' => 'Ayo',
                    'l_name' => 'Catering',
                    'phone' => '+101511111121',
                    'email' => 'ayo.catering@example.com',
                    'password' => bcrypt('Password123!'),
                    'status' => 1,
                ],
                'store' => [
                    'name' => 'Ayo Catering Collective',
                    'phone' => '+101511111221',
                    'email' => 'ayo.catering@example.com',
                    'address' => 'Lekki Phase 1, Lagos',
                    'slug' => 'ayo-catering-collective',
                ],
                'items' => [
                    ['name' => 'Signature Wedding Buffet', 'price' => 850000, 'description' => 'Premium buffet package for weddings and large private celebrations.'],
                    ['name' => 'Corporate Cocktail Service', 'price' => 320000, 'description' => 'Light bites and drinks service for launches and networking events.'],
                ],
            ],
            [
                'vendor' => [
                    'f_name' => 'Velvet',
                    'l_name' => 'Spaces',
                    'phone' => '+101511111122',
                    'email' => 'velvet.spaces@example.com',
                    'password' => bcrypt('Password123!'),
                    'status' => 1,
                ],
                'store' => [
                    'name' => 'Velvet Hall Spaces',
                    'phone' => '+101511111222',
                    'email' => 'velvet.spaces@example.com',
                    'address' => 'Wuse 2, Abuja',
                    'slug' => 'velvet-hall-spaces',
                ],
                'items' => [
                    ['name' => 'Grand Hall Booking', 'price' => 2200000, 'description' => 'Full-day event hall booking with stage, lighting, and concierge support.'],
                    ['name' => 'Boardroom Event Package', 'price' => 480000, 'description' => 'Smaller executive venue setup for launches, press briefings, and receptions.'],
                ],
            ],
            [
                'vendor' => [
                    'f_name' => 'Pixel',
                    'l_name' => 'Frame',
                    'phone' => '+101511111123',
                    'email' => 'pixel.frame@example.com',
                    'password' => bcrypt('Password123!'),
                    'status' => 1,
                ],
                'store' => [
                    'name' => 'Pixel Frame Events',
                    'phone' => '+101511111223',
                    'email' => 'pixel.frame@example.com',
                    'address' => 'GRA, Port Harcourt',
                    'slug' => 'pixel-frame-events',
                ],
                'items' => [
                    ['name' => 'Event Photography Coverage', 'price' => 450000, 'description' => 'Still photography package for weddings, launches, and curated events.'],
                    ['name' => 'Highlight Video Reel', 'price' => 550000, 'description' => 'Cinematic highlight video production for social and recap delivery.'],
                ],
            ],
        ];

        foreach ($profiles as $profile) {
            $vendor = Vendor::query()->updateOrCreate(
                ['email' => $profile['vendor']['email']],
                $profile['vendor']
            );

            $storeData = array_merge([
                'minimum_order' => 0,
                'schedule_order' => 1,
                'status' => 1,
                'vendor_id' => $vendor->id,
                'free_delivery' => 0,
                'delivery' => 1,
                'take_away' => 1,
                'item_section' => 1,
                'tax' => 0,
                'reviews_section' => 1,
                'active' => 1,
                'off_day' => '',
                'self_delivery_system' => 0,
                'pos_system' => 0,
                'minimum_shipping_charge' => 0,
                'delivery_time' => '30-40',
                'veg' => 1,
                'non_veg' => 1,
                'order_count' => 0,
                'total_order' => 0,
                'module_id' => $module->id,
                'order_place_to_schedule_interval' => 0,
                'featured' => 1,
                'per_km_shipping_charge' => 0,
                'prescription_order' => 0,
                'cutlery' => 0,
                'announcement' => 0,
                'store_business_model' => 'commission',
            ], $profile['store']);

            $store = Store::query()->updateOrCreate(
                ['vendor_id' => $vendor->id],
                $storeData
            );

            foreach ($profile['items'] as $item) {
                DB::table('items')->updateOrInsert(
                    ['store_id' => $store->id, 'name' => $item['name']],
                    [
                        'description' => $item['description'],
                        'price' => $item['price'],
                        'tax' => 0,
                        'tax_type' => 'percent',
                        'discount' => 0,
                        'discount_type' => 'percent',
                        'veg' => 1,
                        'status' => 1,
                        'order_count' => 0,
                        'avg_rating' => 0,
                        'rating_count' => 0,
                        'module_id' => $module->id,
                        'stock' => 100,
                        'slug' => Str::slug($item['name']),
                        'recommended' => 1,
                        'purchase_mode' => 'service_booking',
                        'allow_multiple_bookings_per_day' => 1,
                        'is_approved' => 1,
                        'is_halal' => 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }

        $this->call(EventMarketplaceVendorSeeder::class);
    }
}