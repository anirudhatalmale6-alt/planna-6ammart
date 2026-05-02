<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_service_vendors', function (Blueprint $table) {
            $table->id();
            $table->string('service_category');
            $table->string('vendor_name');
            $table->text('short_description')->nullable();
            $table->decimal('minimum_price', 12, 2);
            $table->decimal('maximum_price', 12, 2);
            $table->string('contact_email')->nullable();
            $table->string('contact_phone')->nullable();
            $table->string('service_location')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });

        Schema::table('planner_event_vendor_assignments', function (Blueprint $table) {
            $table->foreign('event_service_vendor_id')->references('id')->on('event_service_vendors')->nullOnDelete();
        });

        DB::table('event_service_vendors')->insert([
            [
                'service_category' => 'MC',
                'vendor_name' => 'MC Tobi Gold',
                'short_description' => 'Energetic bilingual host for weddings, launches, and corporate events.',
                'minimum_price' => 250000,
                'maximum_price' => 500000,
                'contact_email' => 'hello@mctobigold.test',
                'contact_phone' => '08010000001',
                'service_location' => 'Lagos',
                'is_featured' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'service_category' => 'MC',
                'vendor_name' => 'MC Sapphire',
                'short_description' => 'Premium event compere for luxury weddings and executive galas.',
                'minimum_price' => 900000,
                'maximum_price' => 1500000,
                'contact_email' => 'bookings@mcsapphire.test',
                'contact_phone' => '08010000002',
                'service_location' => 'Abuja',
                'is_featured' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'service_category' => 'DJ',
                'vendor_name' => 'DJ Echo',
                'short_description' => 'Party DJ with live percussion add-on for energetic receptions.',
                'minimum_price' => 350000,
                'maximum_price' => 700000,
                'contact_email' => 'mix@djecho.test',
                'contact_phone' => '08010000003',
                'service_location' => 'Port Harcourt',
                'is_featured' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'service_category' => 'DJ',
                'vendor_name' => 'DJ Nova Live',
                'short_description' => 'High-production DJ set with lighting and stage coordination.',
                'minimum_price' => 1200000,
                'maximum_price' => 2200000,
                'contact_email' => 'hello@djnova.test',
                'contact_phone' => '08010000004',
                'service_location' => 'Lagos',
                'is_featured' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'service_category' => 'Caterer',
                'vendor_name' => 'Tayo Supreme Caterers',
                'short_description' => 'Buffet and plated service packages for mid-size celebrations.',
                'minimum_price' => 900000,
                'maximum_price' => 1600000,
                'contact_email' => 'events@tayosupreme.test',
                'contact_phone' => '08010000005',
                'service_location' => 'Ibadan',
                'is_featured' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'service_category' => 'Caterer',
                'vendor_name' => 'Royal Feast Caterers',
                'short_description' => 'Luxury catering for premium private and public events.',
                'minimum_price' => 2500000,
                'maximum_price' => 4200000,
                'contact_email' => 'chef@royalfeast.test',
                'contact_phone' => '08010000006',
                'service_location' => 'Lagos',
                'is_featured' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'service_category' => 'Event Hall',
                'vendor_name' => 'Anchor Grand Hall',
                'short_description' => 'Indoor hall with parking, staging, and flexible table layouts.',
                'minimum_price' => 1200000,
                'maximum_price' => 1800000,
                'contact_email' => 'book@anchorhall.test',
                'contact_phone' => '08010000007',
                'service_location' => 'Lagos',
                'is_featured' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'service_category' => 'Event Hall',
                'vendor_name' => 'Maple Grand Hall',
                'short_description' => 'Upscale hall for conferences, weddings, and launch events.',
                'minimum_price' => 3500000,
                'maximum_price' => 5000000,
                'contact_email' => 'events@maplegrand.test',
                'contact_phone' => '08010000008',
                'service_location' => 'Abuja',
                'is_featured' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'service_category' => 'Event Hall',
                'vendor_name' => 'Velvet Banquet Hall',
                'short_description' => 'Premium hall package with concierge entrance and premium decor support.',
                'minimum_price' => 4800000,
                'maximum_price' => 6500000,
                'contact_email' => 'hello@velvetbanquet.test',
                'contact_phone' => '08010000009',
                'service_location' => 'Lagos',
                'is_featured' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'service_category' => 'Decorator',
                'vendor_name' => 'Lumiere Decor Studio',
                'short_description' => 'Stage design, floral styling, and immersive event dressing.',
                'minimum_price' => 1400000,
                'maximum_price' => 2400000,
                'contact_email' => 'studio@lumieredecor.test',
                'contact_phone' => '08010000010',
                'service_location' => 'Lagos',
                'is_featured' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'service_category' => 'Photographer',
                'vendor_name' => 'Pixel Perfect Studios',
                'short_description' => 'Photo and video coverage with fast turnaround for social highlights.',
                'minimum_price' => 800000,
                'maximum_price' => 1400000,
                'contact_email' => 'hello@pixelperfect.test',
                'contact_phone' => '08010000011',
                'service_location' => 'Lagos',
                'is_featured' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::table('planner_event_vendor_assignments', function (Blueprint $table) {
            $table->dropForeign(['event_service_vendor_id']);
        });

        Schema::dropIfExists('event_service_vendors');
    }
};