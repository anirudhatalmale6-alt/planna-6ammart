<?php

namespace App\Http\Controllers;

use App\Models\EventServiceVendor;
use App\Support\EventPlanningBlueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EventPlanningController extends Controller
{
    protected array $categoryMap = [
        'Event Hall' => ['hall', 'venue', 'event hall', 'space', 'center', 'grounds'],
        'Caterer' => ['catering', 'caterer', 'food', 'chef', 'buffet', 'meal'],
        'DJ' => ['dj', 'disc jockey', 'music', 'sound', 'band', 'live music', 'entertainment'],
        'MC' => ['mc', 'host', 'master of ceremonies', 'compere', 'anchor', 'presenter', 'emcee'],
        'Decorator' => ['decorator', 'decoration', 'floral', 'design', 'styling', 'draping'],
        'Photographer' => ['photographer', 'photo', 'coverage', 'shoot', 'picture'],
        'Videographer' => ['videographer', 'video', 'cinema', 'film', 'recording'],
        'Wedding Planner' => ['wedding planner', 'event planner', 'coordinator', 'planning'],
        'Bridal Wear' => ['bridal', 'wedding dress', 'gown', 'bridal shop', 'wedding attire'],
        'Groom Wear' => ['groom', 'suit', 'tailor', 'tuxedo', 'men wear', 'gents fashion'],
        'Makeup Artist' => ['makeup', 'makeup artist', 'mua', 'beauty', 'cosmetics'],
        'Hair Stylist' => ['hair', 'hair stylist', 'hairdresser', 'salon', 'braids', 'weaves'],
        'Cake Designer' => ['cake', 'cake designer', 'bakery', 'confectionery', 'pastry'],
        'Cake Vendor' => ['cake', 'cake vendor', 'bakery', 'confectionery', 'pastry'],
        'Beverage Supplier' => ['beverage', 'drink', 'wine', 'champagne', 'juice', 'bar', 'liquor', 'soft drink'],
        'Beverage Vendor' => ['beverage', 'drink', 'wine', 'champagne', 'juice', 'bar', 'liquor', 'soft drink'],
        'Chair/Table Rentals' => ['rental', 'chair', 'table', 'furniture', 'linen', 'tent'],
        'Event Rentals' => ['rental', 'chair', 'table', 'furniture', 'linen', 'tent', 'canopy'],
        'AV / Sound Engineer' => ['av', 'sound', 'audio', 'lighting', 'stage light', 'sound engineer', 'pa system'],
        'AV Engineer' => ['av', 'sound', 'audio', 'visual', 'projector', 'screen', 'microphone'],
        'Security Services' => ['security', 'bouncer', 'guard', 'protection', 'safety'],
        'Security Firm' => ['security', 'bouncer', 'guard', 'protection', 'safety', 'perimeter'],
        'Ushering Agency' => ['usher', 'ushering', 'protocol', 'guest relations', 'greeter'],
        'Car Hire' => ['car hire', 'transport', 'chauffeur', 'limo', 'shuttle', 'rental car'],
        'Funeral Transport' => ['hearse', 'funeral transport', 'burial car', 'funeral vehicle'],
        'Jewelry Vendor' => ['jewelry', 'jeweller', 'ring', 'gold', 'diamond', 'accessories'],
        'Gift Vendor' => ['gift', 'souvenir', 'favor', 'keepsake', 'present', 'branded item'],
        'Travel Agency' => ['travel', 'honeymoon', 'tour', 'vacation', 'flight', 'hotel booking'],
        'Party Venue' => ['party venue', 'party hall', 'event space', 'lounge', 'club house'],
        'Food Vendor' => ['food', 'catering', 'snack', 'meal', 'chef', 'kitchen'],
        'Entertainment Rentals' => ['rental', 'bouncy castle', 'photo booth', 'game', 'inflatable', 'arcade'],
        'Kids Entertainment' => ['kids', 'children', 'face painting', 'clown', 'magician', 'puppet', 'bounce'],
        'Conference Center' => ['conference', 'convention', 'meeting room', 'seminar', 'business center'],
        'Event Tech Provider' => ['tech', 'registration', 'check-in', 'badge', 'event app', 'digital'],
        'Printing & Branding' => ['printing', 'branding', 'banner', 'backdrop', 'flyer', 'signage', 'logo'],
        'Branding Agency' => ['branding', 'brand', 'design agency', 'creative agency', 'marketing'],
        'Event Production' => ['production', 'stage', 'rigging', 'set design', 'technical production'],
        'Streaming Services' => ['stream', 'live stream', 'broadcast', 'virtual', 'online', 'webinar'],
        'Corporate Caterer' => ['catering', 'corporate', 'business lunch', 'coffee break', 'buffet'],
        'Corporate Photographer' => ['photographer', 'corporate', 'business', 'professional photo', 'headshot'],
        'Corporate Hostess' => ['hostess', 'reception', 'protocol', 'corporate host', 'registration desk'],
        'Speaker Agency' => ['speaker', 'keynote', 'motivational speaker', 'panelist', 'expert', 'lecturer'],
        'Cemetery Services' => ['cemetery', 'burial ground', 'grave', 'funeral home', 'mortuary'],
        'Casket Vendor' => ['casket', 'coffin', 'funeral supply', 'burial vessel'],
        'Minimal Decorator' => ['decorator', 'minimal', 'funeral decor', 'wreath', 'floral tribute'],
        'Program Printer' => ['printer', 'printing', 'program', 'obituary', 'funeral program', 'bulletin'],
        'Choir / Band' => ['choir', 'band', 'gospel', 'music group', 'singer', 'musician'],
        'Event Photographer' => ['photographer', 'event', 'funeral photo', 'memorial'],
        'Romantic Setup Planner' => ['proposal', 'romantic', 'setup', 'surprise', 'date planner'],
        'Live Musician' => ['musician', 'saxophonist', 'violinist', 'guitarist', 'pianist', 'live band'],
        'Florist' => ['florist', 'flower', 'bouquet', 'rose', 'petals', 'floral'],
        'Private Chef' => ['private chef', 'personal chef', 'home dining', 'intimate dining'],
        'Event Space' => ['event space', 'venue', 'hall', 'lounge', 'function room'],
        'Fashion Designer' => ['fashion', 'designer', 'tailor', 'outfit', 'attire', 'couture'],
        'Themed Decorator' => ['decorator', 'themed', 'baby decor', 'party decor', 'theme'],
        'Event Host' => ['host', 'mc', 'games host', 'party host', 'entertainer'],
        'PR Agency' => ['pr', 'public relations', 'media', 'press', 'publicity', 'communications'],
        'Talent Agency' => ['talent', 'influencer', 'celebrity', 'model', 'brand ambassador'],
        'Live Band' => ['band', 'live band', 'musician', 'group', 'orchestra'],
    ];

    public function start()
    {
        $eventTypes = EventPlanningBlueprint::eventTypeOptions();

        return view('event-planning.start', compact('eventTypes'));
    }

    public function blueprint(Request $request)
    {
        $request->validate([
            'event_type' => 'required|string',
            'location' => 'nullable|string|max:255',
            'budget' => 'nullable|numeric|min:0',
        ]);

        $eventType = $request->input('event_type');
        $location = $request->input('location');
        $budget = $request->input('budget');

        $tasks = EventPlanningBlueprint::tasksFor($eventType);
        $checklist = [];

        foreach ($tasks as $task) {
            $category = $task['category'];
            $vendors = $this->findVendorsForCategory($category, $location, $budget);

            $minPrice = $vendors->min('minimum_price') ?? 0;
            $maxPrice = $vendors->max('maximum_price') ?? 0;

            $checklist[] = [
                'item' => $category,
                'task' => $task['name'],
                'description' => $task['description'],
                'min_price' => $minPrice,
                'max_price' => $maxPrice,
                'vendor_count' => $vendors->count(),
                'vendor_url' => route('vendors.index', [
                    'category' => $this->getCategorySlug($category),
                    'location' => $location,
                    'max_price' => $budget,
                ]),
                'status' => $vendors->count() > 0 ? 'not done' : 'pending',
                'is_custom' => false,
            ];
        }

        // Merge any custom items from session
        $sessionKey = 'event_planning_custom_'.md5($eventType.'|'.($location ?? '').'|'.($budget ?? ''));
        $customItems = session($sessionKey, []);
        foreach ($customItems as $custom) {
            $vendors = $this->findVendorsForCategory($custom['category'], $location, $budget);
            $checklist[] = [
                'item' => $custom['category'],
                'task' => $custom['task_name'],
                'description' => $custom['description'] ?? 'Custom vendor requirement.',
                'min_price' => $vendors->min('minimum_price') ?? 0,
                'max_price' => $vendors->max('maximum_price') ?? 0,
                'vendor_count' => $vendors->count(),
                'vendor_url' => route('vendors.index', [
                    'category' => $this->getCategorySlug($custom['category']),
                    'location' => $location,
                    'max_price' => $budget,
                ]),
                'status' => $vendors->count() > 0 ? 'not done' : 'pending',
                'is_custom' => true,
            ];
        }

        $eventTypeLabel = EventPlanningBlueprint::eventTypeOptions()[$eventType] ?? ucfirst(str_replace('_', ' ', $eventType));

        return view('event-planning.blueprint', compact('eventType', 'eventTypeLabel', 'checklist', 'location', 'budget', 'sessionKey'));
    }

    public function addCustomItem(Request $request)
    {
        $request->validate([
            'session_key' => 'required|string',
            'task_name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'event_type' => 'required|string',
            'location' => 'nullable|string',
            'budget' => 'nullable|numeric',
        ]);

        $sessionKey = $request->input('session_key');
        $customItems = session($sessionKey, []);

        $customItems[] = [
            'task_name' => $request->input('task_name'),
            'category' => $request->input('category'),
            'description' => $request->input('description'),
        ];

        session([$sessionKey => $customItems]);

        return redirect()->route('event-planning.blueprint', [
            'event_type' => $request->input('event_type'),
            'location' => $request->input('location'),
            'budget' => $request->input('budget'),
        ])->with('success', 'Custom item added to your checklist.');
    }

    public function removeCustomItem(Request $request)
    {
        $request->validate([
            'session_key' => 'required|string',
            'index' => 'required|integer|min:0',
            'event_type' => 'required|string',
            'location' => 'nullable|string',
            'budget' => 'nullable|numeric',
        ]);

        $sessionKey = $request->input('session_key');
        $customItems = session($sessionKey, []);
        $index = $request->input('index');

        if (isset($customItems[$index])) {
            array_splice($customItems, $index, 1);
            session([$sessionKey => $customItems]);
        }

        return redirect()->route('event-planning.blueprint', [
            'event_type' => $request->input('event_type'),
            'location' => $request->input('location'),
            'budget' => $request->input('budget'),
        ])->with('success', 'Item removed from your checklist.');
    }

    private function findVendorsForCategory(string $category, ?string $location, ?float $budget)
    {
        $slugs = $this->categoryMap[$category] ?? [strtolower($category)];

        $query = EventServiceVendor::query()
            ->where('is_active', true);

        $query->where(function ($q) use ($slugs, $category) {
            foreach ($slugs as $slug) {
                $q->orWhereRaw('LOWER(service_category) LIKE ?', ['%'.$slug.'%']);
            }
            $q->orWhereRaw('LOWER(vendor_name) LIKE ?', ['%'.strtolower($category).'%']);
        });

        if ($location) {
            $query->whereRaw('LOWER(service_location) LIKE ?', ['%'.strtolower($location).'%']);
        }

        if ($budget && $budget > 0) {
            $query->where(function ($q) use ($budget) {
                $q->whereNull('minimum_price')
                    ->orWhere('minimum_price', '<=', $budget);
            });
        }

        return $query->orderBy('minimum_price', 'asc')->get();
    }

    private function getCategorySlug(string $category): string
    {
        return Str::slug($category);
    }
}
