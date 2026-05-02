<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        $existing = DB::table('event_service_categories')->pluck('name')->toArray();

        $categories = [
            ['name' => 'Wedding Planner', 'description' => 'Professional event planners specializing in weddings and coordination.'],
            ['name' => 'Videographer', 'description' => 'Cinematic video coverage, filming, and event documentation.'],
            ['name' => 'Bridal Wear', 'description' => 'Wedding gowns, bridal dresses, and accessories.'],
            ['name' => 'Groom Wear', 'description' => 'Suits, tuxedos, traditional groom attire, and tailoring.'],
            ['name' => 'Makeup Artist', 'description' => 'Bridal and event makeup, beauty, and cosmetics services.'],
            ['name' => 'Hair Stylist', 'description' => 'Hair styling, braiding, weaves, and salon services for events.'],
            ['name' => 'Cake Designer', 'description' => 'Custom cakes, wedding cakes, and confectionery design.'],
            ['name' => 'Cake Vendor', 'description' => 'Birthday cakes, celebration cakes, and pastry vendors.'],
            ['name' => 'Beverage Supplier', 'description' => 'Drinks, wine, champagne, soft drinks, and bar services.'],
            ['name' => 'Beverage Vendor', 'description' => 'Juices, mocktails, water, and beverage supply for events.'],
            ['name' => 'Chair/Table Rentals', 'description' => 'Furniture rentals, chairs, tables, linens, and tents.'],
            ['name' => 'Event Rentals', 'description' => 'Canopies, seating, temporary shelter, and event equipment.'],
            ['name' => 'AV / Sound Engineer', 'description' => 'Audio-visual, lighting, PA systems, and sound engineering.'],
            ['name' => 'AV Engineer', 'description' => 'Projectors, screens, microphones, and corporate AV.'],
            ['name' => 'Security Services', 'description' => 'Event security, bouncers, guards, and safety personnel.'],
            ['name' => 'Security Firm', 'description' => 'Professional security firms for corporate and large events.'],
            ['name' => 'Ushering Agency', 'description' => 'Ushers, protocol officers, greeters, and guest relations.'],
            ['name' => 'Car Hire', 'description' => 'Luxury car rentals, chauffeurs, bridal cars, and shuttles.'],
            ['name' => 'Funeral Transport', 'description' => 'Hearse rentals, funeral cars, and burial transport services.'],
            ['name' => 'Jewelry Vendor', 'description' => 'Wedding rings, engagement rings, gold, and diamond jewelry.'],
            ['name' => 'Gift Vendor', 'description' => 'Souvenirs, party favors, keepsakes, and event gifts.'],
            ['name' => 'Travel Agency', 'description' => 'Honeymoon packages, travel bookings, tours, and vacations.'],
            ['name' => 'Party Venue', 'description' => 'Party halls, lounges, club houses, and small event spaces.'],
            ['name' => 'Food Vendor', 'description' => 'Food supply, snacks, meal prep, and kitchen services.'],
            ['name' => 'Entertainment Rentals', 'description' => 'Bouncy castles, photo booths, games, and inflatable rentals.'],
            ['name' => 'Kids Entertainment', 'description' => 'Face painting, clowns, magicians, and children party acts.'],
            ['name' => 'Conference Center', 'description' => 'Conference halls, meeting rooms, and business centers.'],
            ['name' => 'Event Tech Provider', 'description' => 'Digital check-in, event apps, registration systems, and badges.'],
            ['name' => 'Printing & Branding', 'description' => 'Banners, backdrops, flyers, signage, and branded materials.'],
            ['name' => 'Branding Agency', 'description' => 'Brand experience design, creative agencies, and marketing.'],
            ['name' => 'Event Production', 'description' => 'Stage build, rigging, set design, and technical production.'],
            ['name' => 'Streaming Services', 'description' => 'Live streaming, virtual events, webinars, and broadcast.'],
            ['name' => 'Corporate Caterer', 'description' => 'Business lunches, coffee breaks, and corporate hospitality.'],
            ['name' => 'Corporate Photographer', 'description' => 'Professional business photography, headshots, and press.'],
            ['name' => 'Corporate Hostess', 'description' => 'Registration desk, corporate reception, and protocol.'],
            ['name' => 'Speaker Agency', 'description' => 'Keynote speakers, motivational speakers, and panelists.'],
            ['name' => 'Cemetery Services', 'description' => 'Cemetery plots, burial grounds, funeral homes, and mortuaries.'],
            ['name' => 'Casket Vendor', 'description' => 'Caskets, coffins, and funeral supply vendors.'],
            ['name' => 'Minimal Decorator', 'description' => 'Respectful funeral decor, wreaths, and floral tributes.'],
            ['name' => 'Program Printer', 'description' => 'Funeral programs, obituaries, bulletins, and hymn sheets.'],
            ['name' => 'Choir / Band', 'description' => 'Gospel choirs, bands, musicians, and singers for services.'],
            ['name' => 'Event Photographer', 'description' => 'Event and memorial photography services.'],
            ['name' => 'Romantic Setup Planner', 'description' => 'Proposal planners, romantic date setup, and surprise design.'],
            ['name' => 'Live Musician', 'description' => 'Saxophonists, violinists, guitarists, and live solo musicians.'],
            ['name' => 'Florist', 'description' => 'Flower arrangements, bouquets, rose petals, and floral design.'],
            ['name' => 'Private Chef', 'description' => 'Personal chefs, home dining, and intimate culinary experiences.'],
            ['name' => 'Event Space', 'description' => 'Versatile event spaces, function rooms, and lounges.'],
            ['name' => 'Fashion Designer', 'description' => 'Couture, custom outfits, attire design, and tailoring.'],
            ['name' => 'Themed Decorator', 'description' => 'Theme-based decor, baby showers, and specialized styling.'],
            ['name' => 'Event Host', 'description' => 'Party hosts, game hosts, entertainers, and program guides.'],
            ['name' => 'PR Agency', 'description' => 'Public relations, media coordination, press, and publicity.'],
            ['name' => 'Talent Agency', 'description' => 'Influencers, celebrities, models, and brand ambassadors.'],
            ['name' => 'Live Band', 'description' => 'Live music bands, orchestras, and group performances.'],
        ];

        $inserts = [];
        $sortOrder = count($existing) + 1;

        foreach ($categories as $category) {
            if (in_array($category['name'], $existing, true)) {
                continue;
            }
            $inserts[] = [
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                'description' => $category['description'],
                'sort_order' => $sortOrder++,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        if (! empty($inserts)) {
            DB::table('event_service_categories')->insert($inserts);
        }
    }

    public function down(): void
    {
        $names = [
            'Wedding Planner', 'Videographer', 'Bridal Wear', 'Groom Wear', 'Makeup Artist',
            'Hair Stylist', 'Cake Designer', 'Cake Vendor', 'Beverage Supplier', 'Beverage Vendor',
            'Chair/Table Rentals', 'Event Rentals', 'AV / Sound Engineer', 'AV Engineer',
            'Security Services', 'Security Firm', 'Ushering Agency', 'Car Hire', 'Funeral Transport',
            'Jewelry Vendor', 'Gift Vendor', 'Travel Agency', 'Party Venue', 'Food Vendor',
            'Entertainment Rentals', 'Kids Entertainment', 'Conference Center', 'Event Tech Provider',
            'Printing & Branding', 'Branding Agency', 'Event Production', 'Streaming Services',
            'Corporate Caterer', 'Corporate Photographer', 'Corporate Hostess', 'Speaker Agency',
            'Cemetery Services', 'Casket Vendor', 'Minimal Decorator', 'Program Printer',
            'Choir / Band', 'Event Photographer', 'Romantic Setup Planner', 'Live Musician',
            'Florist', 'Private Chef', 'Event Space', 'Fashion Designer', 'Themed Decorator',
            'Event Host', 'PR Agency', 'Talent Agency', 'Live Band',
        ];

        DB::table('event_service_categories')->whereIn('name', $names)->delete();
    }
};
