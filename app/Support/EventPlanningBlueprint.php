<?php

namespace App\Support;

class EventPlanningBlueprint
{
    public static function eventTypeOptions(): array
    {
        return [
            'wedding' => 'Wedding',
            'birthday' => 'Birthday Party',
            'corporate' => 'Corporate Conference',
            'burial' => 'Burial / Funeral',
            'proposal' => 'Proposal',
            'engagement' => 'Engagement Party',
            'baby_shower' => 'Baby Shower',
            'launch_opening' => 'Launch / Opening',
            'graduation' => 'Graduation',
            'anniversary' => 'Anniversary',
            'concert' => 'Concert or Festival',
            'private' => 'Private Event',
            'public' => 'Public Event',
        ];
    }

    public static function eventTypeEmoji(string $type): string
    {
        return match ($type) {
            'wedding' => '💍',
            'birthday' => '🎂',
            'corporate' => '🏢',
            'burial' => '⚰️',
            'proposal' => '💍',
            'engagement' => '💑',
            'baby_shower' => '🍼',
            'launch_opening' => '🚀',
            'graduation' => '🎓',
            'anniversary' => '🎉',
            'concert' => '🎵',
            'private' => '🥂',
            'public' => '🎪',
            default => '🎉',
        };
    }

    public static function taskTemplates(): array
    {
        return [
            'wedding' => [
                ['name' => 'Book event venue', 'category' => 'Event Hall', 'days_before' => 180, 'description' => 'Lock venue, accessibility, capacity, and availability.'],
                ['name' => 'Hire wedding planner', 'category' => 'Wedding Planner', 'days_before' => 150, 'description' => 'Engage a professional planner to coordinate the entire event.'],
                ['name' => 'Confirm caterer shortlist', 'category' => 'Caterer', 'days_before' => 150, 'description' => 'Collect menu and per-guest quotes from catering vendors.'],
                ['name' => 'Hire MC / Host', 'category' => 'MC', 'days_before' => 120, 'description' => 'Select a host who matches the wedding tone and crowd size.'],
                ['name' => 'Hire DJ / Live Band', 'category' => 'DJ', 'days_before' => 120, 'description' => 'Secure sound, playlist planning, and reception timing support.'],
                ['name' => 'Approve decorator', 'category' => 'Decorator', 'days_before' => 100, 'description' => 'Review decor concept, floral styling, and stage plan.'],
                ['name' => 'Book photographer', 'category' => 'Photographer', 'days_before' => 90, 'description' => 'Confirm photo coverage and delivery expectations.'],
                ['name' => 'Book videographer', 'category' => 'Videographer', 'days_before' => 90, 'description' => 'Secure cinematic video coverage of the ceremony and reception.'],
                ['name' => 'Source bridal wear', 'category' => 'Bridal Wear', 'days_before' => 90, 'description' => 'Select wedding gown, accessories, and fitting schedule.'],
                ['name' => 'Source groom wear', 'category' => 'Groom Wear', 'days_before' => 90, 'description' => 'Arrange suit or traditional attire with tailoring.'],
                ['name' => 'Book makeup artist', 'category' => 'Makeup Artist', 'days_before' => 60, 'description' => 'Schedule trial sessions and finalize bridal look.'],
                ['name' => 'Book hair stylist', 'category' => 'Hair Stylist', 'days_before' => 60, 'description' => 'Plan bridal hair, bridal party styling, and touch-ups.'],
                ['name' => 'Order wedding cake', 'category' => 'Cake Designer', 'days_before' => 45, 'description' => 'Design, flavor selection, and tier planning.'],
                ['name' => 'Arrange drinks & beverages', 'category' => 'Beverage Supplier', 'days_before' => 45, 'description' => 'Source wine, champagne, soft drinks, and custom cocktails.'],
                ['name' => 'Rent chairs & tables', 'category' => 'Chair/Table Rentals', 'days_before' => 30, 'description' => 'Confirm guest seating, VIP tables, and linens.'],
                ['name' => 'Book lighting & sound', 'category' => 'AV / Sound Engineer', 'days_before' => 30, 'description' => 'Stage lighting, dance floor lights, and audio setup.'],
                ['name' => 'Arrange security', 'category' => 'Security Services', 'days_before' => 30, 'description' => 'Guest safety, crowd control, and VIP protection.'],
                ['name' => 'Hire ushers', 'category' => 'Ushering Agency', 'days_before' => 21, 'description' => 'Coordinate guest seating, program distribution, and directions.'],
                ['name' => 'Book transportation', 'category' => 'Car Hire', 'days_before' => 21, 'description' => 'Bridal car, guest shuttles, and chauffeur services.'],
                ['name' => 'Purchase wedding rings', 'category' => 'Jewelry Vendor', 'days_before' => 14, 'description' => 'Final ring selection, engraving, and sizing.'],
                ['name' => 'Order souvenirs & gifts', 'category' => 'Gift Vendor', 'days_before' => 14, 'description' => 'Branded keepsakes, guest favors, and thank-you gifts.'],
                ['name' => 'Plan honeymoon', 'category' => 'Travel Agency', 'days_before' => 30, 'description' => 'Flights, hotels, itinerary, and travel insurance.'],
            ],
            'birthday' => [
                ['name' => 'Reserve party venue', 'category' => 'Party Venue', 'days_before' => 90, 'description' => 'Select a venue that fits guest count and entertainment plan.'],
                ['name' => 'Choose decorator', 'category' => 'Decorator', 'days_before' => 45, 'description' => 'Finalize theme styling, balloons, and installation plan.'],
                ['name' => 'Order birthday cake', 'category' => 'Cake Vendor', 'days_before' => 30, 'description' => 'Design, flavor, and size based on guest count.'],
                ['name' => 'Confirm catering', 'category' => 'Food Vendor', 'days_before' => 45, 'description' => 'Compare food packages and serving logistics.'],
                ['name' => 'Book DJ', 'category' => 'DJ', 'days_before' => 30, 'description' => 'Secure music and sound setup for the party experience.'],
                ['name' => 'Hire MC / Host', 'category' => 'MC', 'days_before' => 30, 'description' => 'Engage an energetic host to keep the party lively.'],
                ['name' => 'Book photographer', 'category' => 'Photographer', 'days_before' => 21, 'description' => 'Plan event coverage and special-moment capture.'],
                ['name' => 'Rent entertainment equipment', 'category' => 'Entertainment Rentals', 'days_before' => 21, 'description' => 'Bouncy castles, photo booths, games, and kids attractions.'],
                ['name' => 'Book kids entertainment', 'category' => 'Kids Entertainment', 'days_before' => 21, 'description' => 'Face painting, magicians, clowns, and interactive acts.'],
                ['name' => 'Order souvenirs', 'category' => 'Gift Vendor', 'days_before' => 14, 'description' => 'Party favors, goody bags, and branded items.'],
                ['name' => 'Arrange drinks', 'category' => 'Beverage Supplier', 'days_before' => 14, 'description' => 'Soft drinks, juices, mocktails, and water.'],
            ],
            'corporate' => [
                ['name' => 'Secure conference venue', 'category' => 'Conference Center', 'days_before' => 180, 'description' => 'Confirm breakout rooms, registration area, and AV support.'],
                ['name' => 'Set up registration system', 'category' => 'Event Tech Provider', 'days_before' => 120, 'description' => 'Digital check-in, badges, and attendee tracking.'],
                ['name' => 'Arrange branding & printing', 'category' => 'Printing & Branding', 'days_before' => 90, 'description' => 'Banners, backdrops, flyers, and branded materials.'],
                ['name' => 'Book stage & setup crew', 'category' => 'Event Production', 'days_before' => 90, 'description' => 'Stage design, rigging, and build-out.'],
                ['name' => 'Hire AV engineers', 'category' => 'AV Engineer', 'days_before' => 60, 'description' => 'Projectors, screens, microphones, and sound mixing.'],
                ['name' => 'Arrange live streaming', 'category' => 'Streaming Services', 'days_before' => 60, 'description' => 'Multi-camera stream, platform setup, and moderation.'],
                ['name' => 'Source corporate caterer', 'category' => 'Corporate Caterer', 'days_before' => 60, 'description' => 'Coffee breaks, lunch, and VIP hospitality.'],
                ['name' => 'Book corporate photographer', 'category' => 'Corporate Photographer', 'days_before' => 45, 'description' => 'Capture keynotes, networking, and sponsor activations.'],
                ['name' => 'Arrange security', 'category' => 'Security Firm', 'days_before' => 30, 'description' => 'Access control, badge verification, and perimeter security.'],
                ['name' => 'Hire corporate hostesses', 'category' => 'Corporate Hostess', 'days_before' => 30, 'description' => 'Registration desk, guest guidance, and protocol.'],
                ['name' => 'Book guest speakers', 'category' => 'Speaker Agency', 'days_before' => 90, 'description' => 'Keynote speakers, panelists, and moderators.'],
            ],
            'burial' => [
                ['name' => 'Arrange burial ground', 'category' => 'Cemetery Services', 'days_before' => 14, 'description' => 'Cemetery plot, permits, and burial scheduling.'],
                ['name' => 'Source casket', 'category' => 'Casket Vendor', 'days_before' => 7, 'description' => 'Select casket type, lining, and delivery.'],
                ['name' => 'Book hearse & funeral transport', 'category' => 'Funeral Transport', 'days_before' => 7, 'description' => 'Hearse, family cars, and guest transportation.'],
                ['name' => 'Rent tents & chairs', 'category' => 'Event Rentals', 'days_before' => 7, 'description' => 'Canopies, seating, and temporary shelter.'],
                ['name' => 'Arrange catering', 'category' => 'Food Vendor', 'days_before' => 7, 'description' => 'Reception meal, refreshments, and service staff.'],
                ['name' => 'Minimal decoration', 'category' => 'Minimal Decorator', 'days_before' => 5, 'description' => 'Floral wreaths, draping, and respectful styling.'],
                ['name' => 'Print service programs', 'category' => 'Program Printer', 'days_before' => 5, 'description' => 'Order of service, obituaries, and hymn sheets.'],
                ['name' => 'Book choir or band', 'category' => 'Choir / Band', 'days_before' => 7, 'description' => 'Musical accompaniment for service and reception.'],
                ['name' => 'Book photographer', 'category' => 'Event Photographer', 'days_before' => 5, 'description' => 'Document the service and family moments.'],
                ['name' => 'Arrange security', 'category' => 'Security Services', 'days_before' => 3, 'description' => 'Crowd management and parking coordination.'],
            ],
            'proposal' => [
                ['name' => 'Plan location setup', 'category' => 'Romantic Setup Planner', 'days_before' => 30, 'description' => 'Scout and design the perfect proposal setting.'],
                ['name' => 'Decorate the space', 'category' => 'Decorator', 'days_before' => 14, 'description' => 'Balloons, candles, drapes, and ambient lighting.'],
                ['name' => 'Book photographer', 'category' => 'Photographer', 'days_before' => 14, 'description' => 'Capture the moment discreetly and beautifully.'],
                ['name' => 'Book videographer', 'category' => 'Videographer', 'days_before' => 14, 'description' => 'Cinematic recording of the proposal.'],
                ['name' => 'Hire live musician', 'category' => 'Live Musician', 'days_before' => 14, 'description' => 'Saxophonist, violinist, or guitarist for ambiance.'],
                ['name' => 'Order flowers', 'category' => 'Florist', 'days_before' => 7, 'description' => 'Bouquet, rose petals, and floral arrangements.'],
                ['name' => 'Purchase engagement ring', 'category' => 'Jewelry Vendor', 'days_before' => 30, 'description' => 'Ring selection, sizing, and insurance.'],
                ['name' => 'Arrange private dinner', 'category' => 'Private Chef', 'days_before' => 14, 'description' => 'Intimate dining experience at the venue or home.'],
            ],
            'engagement' => [
                ['name' => 'Reserve event space', 'category' => 'Event Space', 'days_before' => 90, 'description' => 'Find a venue that fits the engagement party guest list and ambiance.'],
                ['name' => 'Choose decorator', 'category' => 'Decorator', 'days_before' => 45, 'description' => 'Finalize theme styling and romantic setup.'],
                ['name' => 'Confirm caterer', 'category' => 'Caterer', 'days_before' => 60, 'description' => 'Compare food packages and serving logistics for the celebration.'],
                ['name' => 'Hire photographer', 'category' => 'Photographer', 'days_before' => 30, 'description' => 'Capture the special moment and celebration.'],
                ['name' => 'Hire MC / Host', 'category' => 'MC', 'days_before' => 30, 'description' => 'Engage a host to guide the program and toast.'],
                ['name' => 'Book DJ / Band', 'category' => 'DJ', 'days_before' => 30, 'description' => 'Secure music and sound setup for the party atmosphere.'],
                ['name' => 'Order engagement cake', 'category' => 'Cake Vendor', 'days_before' => 21, 'description' => 'Design and flavor matching the celebration theme.'],
                ['name' => 'Source outfits', 'category' => 'Fashion Designer', 'days_before' => 45, 'description' => 'Couple attire, matching fabrics, and accessories.'],
                ['name' => 'Book makeup artist', 'category' => 'Makeup Artist', 'days_before' => 21, 'description' => 'Bridal glam and touch-up schedule.'],
            ],
            'baby_shower' => [
                ['name' => 'Reserve party venue', 'category' => 'Party Venue', 'days_before' => 60, 'description' => 'Select a cozy venue that fits the guest list.'],
                ['name' => 'Themed decoration', 'category' => 'Themed Decorator', 'days_before' => 30, 'description' => 'Baby-themed decor, colors, banners, and centerpieces.'],
                ['name' => 'Order baby shower cake', 'category' => 'Cake Vendor', 'days_before' => 21, 'description' => 'Design, gender reveal element, and flavor.'],
                ['name' => 'Confirm catering', 'category' => 'Food Vendor', 'days_before' => 30, 'description' => 'Light bites, refreshments, and dietary options.'],
                ['name' => 'Hire games host', 'category' => 'Event Host', 'days_before' => 21, 'description' => 'Interactive games, quizzes, and program flow.'],
                ['name' => 'Book photographer', 'category' => 'Photographer', 'days_before' => 21, 'description' => 'Capture memories, gift opening, and group photos.'],
                ['name' => 'Order souvenirs', 'category' => 'Gift Vendor', 'days_before' => 14, 'description' => 'Baby-themed favors and thank-you gifts.'],
                ['name' => 'Arrange drinks', 'category' => 'Beverage Vendor', 'days_before' => 14, 'description' => 'Mocktails, juices, water, and soft drinks.'],
            ],
            'launch_opening' => [
                ['name' => 'Secure event space', 'category' => 'Event Space', 'days_before' => 90, 'description' => 'Venue layout, capacity, and branding opportunities.'],
                ['name' => 'Engage branding agency', 'category' => 'Branding Agency', 'days_before' => 60, 'description' => 'Logo placement, signage, and brand experience design.'],
                ['name' => 'Book stage & production', 'category' => 'Event Production', 'days_before' => 60, 'description' => 'Stage build, lighting, and technical production.'],
                ['name' => 'Arrange media coverage', 'category' => 'PR Agency', 'days_before' => 45, 'description' => 'Press invites, media kits, and coverage coordination.'],
                ['name' => 'Book photographer', 'category' => 'Photographer', 'days_before' => 30, 'description' => 'Product shots, crowd, and key moment coverage.'],
                ['name' => 'Book videographer', 'category' => 'Videographer', 'days_before' => 30, 'description' => 'Promotional video, reels, and documentation.'],
                ['name' => 'Arrange live streaming', 'category' => 'Streaming Services', 'days_before' => 30, 'description' => 'Broadcast the launch to online audiences.'],
                ['name' => 'Source caterer', 'category' => 'Caterer', 'days_before' => 30, 'description' => 'Canapés, drinks, and hospitality stations.'],
                ['name' => 'Arrange security', 'category' => 'Security Firm', 'days_before' => 21, 'description' => 'VIP protection, access control, and crowd safety.'],
                ['name' => 'Engage influencers', 'category' => 'Talent Agency', 'days_before' => 30, 'description' => 'Influencer invites, content creation, and social buzz.'],
            ],
            'graduation' => [
                ['name' => 'Reserve event space', 'category' => 'Event Space', 'days_before' => 60, 'description' => 'Select a venue for the graduation celebration.'],
                ['name' => 'Decorate venue', 'category' => 'Decorator', 'days_before' => 30, 'description' => 'School colors, balloons, banners, and photo walls.'],
                ['name' => 'Book photographer', 'category' => 'Photographer', 'days_before' => 21, 'description' => 'Cap and gown portraits, group shots, and ceremony.'],
                ['name' => 'Confirm catering', 'category' => 'Food Vendor', 'days_before' => 30, 'description' => 'Reception meal, cake, and refreshments.'],
                ['name' => 'Order graduation cake', 'category' => 'Cake Vendor', 'days_before' => 21, 'description' => 'Custom design with school colors and year.'],
                ['name' => 'Book DJ', 'category' => 'DJ', 'days_before' => 21, 'description' => 'Background music, dance set, and announcements.'],
                ['name' => 'Order souvenirs', 'category' => 'Gift Vendor', 'days_before' => 14, 'description' => 'Graduation gifts, memory books, and keepsakes.'],
            ],
            'anniversary' => [
                ['name' => 'Reserve event space', 'category' => 'Event Space', 'days_before' => 60, 'description' => 'Intimate or grand venue matching the anniversary milestone.'],
                ['name' => 'Decorate venue', 'category' => 'Decorator', 'days_before' => 30, 'description' => 'Elegant styling, floral arrangements, and ambient lighting.'],
                ['name' => 'Confirm caterer', 'category' => 'Caterer', 'days_before' => 30, 'description' => 'Multi-course meal or buffet for the celebration.'],
                ['name' => 'Order anniversary cake', 'category' => 'Cake Vendor', 'days_before' => 21, 'description' => 'Custom tiered cake celebrating the milestone.'],
                ['name' => 'Book photographer', 'category' => 'Photographer', 'days_before' => 21, 'description' => 'Couple portraits, family photos, and event coverage.'],
                ['name' => 'Book live band or DJ', 'category' => 'DJ', 'days_before' => 21, 'description' => 'Music for dinner, dancing, and special dedications.'],
                ['name' => 'Outfit styling', 'category' => 'Fashion Designer', 'days_before' => 30, 'description' => 'Couple outfits, matching attire, and accessories.'],
                ['name' => 'Order gifts', 'category' => 'Gift Vendor', 'days_before' => 14, 'description' => 'Anniversary gifts, surprise presents, and keepsakes.'],
            ],
            'concert' => [
                ['name' => 'Book venue', 'category' => 'Event Hall', 'days_before' => 180, 'description' => 'Lock the venue and audience flow plan.'],
                ['name' => 'Hire stage host', 'category' => 'MC', 'days_before' => 120, 'description' => 'Secure a host for crowd energy and sponsor mentions.'],
                ['name' => 'Book headline DJ', 'category' => 'DJ', 'days_before' => 120, 'description' => 'Source the right entertainment vendor for the audience.'],
                ['name' => 'Approve stage decor', 'category' => 'Decorator', 'days_before' => 90, 'description' => 'Finalize stage design and experience branding.'],
                ['name' => 'Arrange coverage team', 'category' => 'Photographer', 'days_before' => 60, 'description' => 'Book photo and video for crowd and stage content.'],
            ],
            'private' => [
                ['name' => 'Shortlist venue', 'category' => 'Event Hall', 'days_before' => 120, 'description' => 'Find a venue that matches guest count and atmosphere.'],
                ['name' => 'Confirm caterer', 'category' => 'Caterer', 'days_before' => 75, 'description' => 'Compare food packages and service styles.'],
                ['name' => 'Book decorator', 'category' => 'Decorator', 'days_before' => 60, 'description' => 'Plan styling, table setup, and room experience.'],
                ['name' => 'Book photographer', 'category' => 'Photographer', 'days_before' => 45, 'description' => 'Secure event memory coverage.'],
            ],
            'public' => [
                ['name' => 'Lock venue', 'category' => 'Event Hall', 'days_before' => 150, 'description' => 'Confirm public access, staging, and crowd flow.'],
                ['name' => 'Hire host', 'category' => 'MC', 'days_before' => 90, 'description' => 'Book a strong host for sponsors and announcements.'],
                ['name' => 'Arrange catering', 'category' => 'Caterer', 'days_before' => 60, 'description' => 'Set refreshment or hospitality partner expectations.'],
                ['name' => 'Book photographer', 'category' => 'Photographer', 'days_before' => 45, 'description' => 'Capture stage, attendees, and sponsor moments.'],
            ],
        ];
    }

    public static function tasksFor(string $eventType): array
    {
        $templates = static::taskTemplates();

        return $templates[$eventType] ?? $templates['private'];
    }
}
