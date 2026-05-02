<?php

namespace Database\Seeders;

use App\Models\EventServiceCategory;
use App\Models\EventServiceVendor;
use App\Models\Vendor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class EventMarketplaceVendorSeeder extends Seeder
{
    public function run(): void
    {
        $categories = EventServiceCategory::query()->pluck('id', 'slug');

        Vendor::query()
            ->with(['store.module'])
            ->whereHas('store')
            ->get()
            ->each(function (Vendor $vendor) use ($categories) {
                $store = $vendor->store;
                if (! $store) {
                    return;
                }

                $categorySlug = $this->resolveCategorySlug($store->name, $store->module?->module_name, $store->module?->module_type);
                $categoryId = $categories[$categorySlug] ?? $categories['caterer'] ?? EventServiceCategory::query()->value('id');

                $minimumPrice = 50000;
                $maximumPrice = 250000;

                if (method_exists($store, 'items') && $store->items()->exists()) {
                    $minimumPrice = max(10000, (int) floor(((float) $store->items()->min('price')) ?: $minimumPrice));
                    $maximumPrice = max($minimumPrice, (int) ceil(((float) $store->items()->max('price')) ?: $maximumPrice));
                }

                $itemSignals = DB::table('items')
                    ->where('store_id', $store->id)
                    ->orderBy('id')
                    ->get(['name', 'description']);
                $leadItemName = DB::table('items')
                    ->where('store_id', $store->id)
                    ->orderByDesc('recommended')
                    ->orderBy('id')
                    ->value('name');

                $categorySlug = $this->resolveCategorySlug(
                    $store->name,
                    $store->module?->module_name,
                    $store->module?->module_type,
                    $itemSignals->pluck('name')->implode(' '),
                    $itemSignals->pluck('description')->implode(' ')
                );
                $categoryId = $categories[$categorySlug] ?? $categories['caterer'] ?? EventServiceCategory::query()->value('id');

                EventServiceVendor::query()->updateOrCreate(
                    ['vendor_id' => $vendor->id],
                    [
                        'event_service_category_id' => $categoryId,
                        'service_category' => optional(EventServiceCategory::find($categoryId))->name ?: 'Caterer',
                        'vendor_name' => $store->name ?: trim($vendor->f_name.' '.$vendor->l_name) ?: 'Vendor',
                        'short_description' => $leadItemName
                            ? 'Seller-backed event profile featuring '.$leadItemName.' and related services for planners and direct clients.'
                            : 'Linked seller storefront available for event sourcing, direct booking, and planner collaboration on Planna.',
                        'minimum_price' => $minimumPrice,
                        'maximum_price' => max($minimumPrice, $maximumPrice),
                        'contact_email' => $vendor->email,
                        'contact_phone' => $vendor->phone,
                        'service_location' => $store->address,
                        'is_featured' => false,
                        'is_active' => true,
                    ]
                );
            });
    }

    private function resolveCategorySlug(?string $storeName, ?string $moduleName, ?string $moduleType, ?string $itemNames = null, ?string $itemDescriptions = null): string
    {
        $haystack = Str::lower(trim(implode(' ', array_filter([$storeName, $moduleName, $moduleType, $itemNames, $itemDescriptions]))));

        return match (true) {
            Str::contains($haystack, ['hall', 'venue', 'banquet', 'center', 'grounds', 'event space']) => 'event-hall',
            Str::contains($haystack, ['party venue', 'party hall', 'lounge', 'club']) => 'party-venue',
            Str::contains($haystack, ['decor', 'flower', 'styling', 'draping', 'floral']) => 'decorator',
            Str::contains($haystack, ['themed decor', 'baby decor', 'theme party']) => 'themed-decorator',
            Str::contains($haystack, ['minimal decor', 'funeral decor', 'wreath']) => 'minimal-decorator',
            Str::contains($haystack, ['photo', 'studio', 'camera', 'headshot', 'portrait']) => 'photographer',
            Str::contains($haystack, ['video', 'cinematic', 'reel', 'filming', 'videographer']) => 'videographer',
            Str::contains($haystack, ['corporate photo', 'business photo', 'press photo']) => 'corporate-photographer',
            Str::contains($haystack, ['event photo', 'memorial photo']) => 'event-photographer',
            Str::contains($haystack, ['dj', 'disc jockey']) => 'dj',
            Str::contains($haystack, ['live band', 'orchestra', 'music group']) => 'live-band',
            Str::contains($haystack, ['musician', 'saxophonist', 'violinist', 'guitarist', 'pianist']) => 'live-musician',
            Str::contains($haystack, ['choir', 'gospel', 'singer']) => 'choir-band',
            Str::contains($haystack, ['mc', 'emcee', 'compere']) => 'mc',
            Str::contains($haystack, ['host', 'anchor', 'presenter', 'games host', 'party host']) => 'event-host',
            Str::contains($haystack, ['corporate host', 'hostess', 'protocol', 'reception']) => 'corporate-hostess',
            Str::contains($haystack, ['usher', 'greeter', 'guest relations']) => 'ushering-agency',
            Str::contains($haystack, ['cater', 'food', 'chef', 'buffet', 'meal', 'kitchen']) => 'caterer',
            Str::contains($haystack, ['corporate cater', 'business lunch', 'coffee break']) => 'corporate-caterer',
            Str::contains($haystack, ['food vendor', 'snack', 'street food']) => 'food-vendor',
            Str::contains($haystack, ['cake', 'pastry', 'bakery', 'confectionery']) => 'cake-designer',
            Str::contains($haystack, ['beverage', 'drink', 'wine', 'champagne', 'juice', 'bar', 'liquor', 'soft drink', 'mocktail']) => 'beverage-supplier',
            Str::contains($haystack, ['wedding planner', 'event planner', 'coordinator']) => 'wedding-planner',
            Str::contains($haystack, ['proposal', 'romantic setup', 'surprise planner']) => 'romantic-setup-planner',
            Str::contains($haystack, ['bridal', 'wedding dress', 'gown', 'bridal shop']) => 'bridal-wear',
            Str::contains($haystack, ['groom', 'suit', 'tuxedo', 'men wear']) => 'groom-wear',
            Str::contains($haystack, ['fashion', 'couture', 'outfit', 'attire']) => 'fashion-designer',
            Str::contains($haystack, ['makeup', 'mua', 'beauty', 'cosmetic']) => 'makeup-artist',
            Str::contains($haystack, ['hair', 'hairdresser', 'salon', 'braid', 'weave']) => 'hair-stylist',
            Str::contains($haystack, ['rental', 'chair', 'table', 'furniture', 'linen', 'tent', 'canopy']) => 'chair-table-rentals',
            Str::contains($haystack, ['bouncy', 'photo booth', 'game', 'inflatable', 'arcade', 'entertainment rental']) => 'entertainment-rentals',
            Str::contains($haystack, ['av ', 'sound engineer', 'pa system', 'lighting', 'audio-visual']) => 'av-sound-engineer',
            Str::contains($haystack, ['projector', 'screen', 'microphone', 'corporate av']) => 'av-engineer',
            Str::contains($haystack, ['security', 'bouncer', 'guard', 'protection']) => 'security-services',
            Str::contains($haystack, ['car hire', 'chauffeur', 'limo', 'shuttle', 'transport']) => 'car-hire',
            Str::contains($haystack, ['hearse', 'funeral transport', 'burial car']) => 'funeral-transport',
            Str::contains($haystack, ['jewelry', 'jeweller', 'ring', 'gold', 'diamond']) => 'jewelry-vendor',
            Str::contains($haystack, ['gift', 'souvenir', 'favor', 'keepsake', 'present']) => 'gift-vendor',
            Str::contains($haystack, ['travel', 'honeymoon', 'tour', 'vacation', 'flight', 'hotel booking']) => 'travel-agency',
            Str::contains($haystack, ['kids', 'children', 'face painting', 'clown', 'magician', 'puppet']) => 'kids-entertainment',
            Str::contains($haystack, ['conference', 'convention', 'meeting room', 'seminar', 'business center']) => 'conference-center',
            Str::contains($haystack, ['tech', 'registration', 'check-in', 'badge', 'event app', 'digital']) => 'event-tech-provider',
            Str::contains($haystack, ['printing', 'banner', 'backdrop', 'flyer', 'signage', 'logo', 'branded material']) => 'printing-branding',
            Str::contains($haystack, ['branding agency', 'creative agency', 'marketing', 'brand design']) => 'branding-agency',
            Str::contains($haystack, ['production', 'stage build', 'rigging', 'set design', 'technical production']) => 'event-production',
            Str::contains($haystack, ['stream', 'broadcast', 'virtual', 'webinar', 'live stream']) => 'streaming-services',
            Str::contains($haystack, ['speaker', 'keynote', 'motivational speaker', 'panelist', 'lecturer']) => 'speaker-agency',
            Str::contains($haystack, ['cemetery', 'burial ground', 'grave', 'funeral home', 'mortuary']) => 'cemetery-services',
            Str::contains($haystack, ['casket', 'coffin', 'funeral supply']) => 'casket-vendor',
            Str::contains($haystack, ['printer', 'obituary', 'funeral program', 'bulletin', 'hymn']) => 'program-printer',
            Str::contains($haystack, ['florist', 'flower', 'bouquet', 'rose', 'petals']) => 'florist',
            Str::contains($haystack, ['private chef', 'personal chef', 'home dining', 'intimate dining']) => 'private-chef',
            Str::contains($haystack, ['pr ', 'public relations', 'media', 'press', 'publicity']) => 'pr-agency',
            Str::contains($haystack, ['talent', 'influencer', 'celebrity', 'model', 'brand ambassador']) => 'talent-agency',
            default => 'caterer',
        };
    }
}
