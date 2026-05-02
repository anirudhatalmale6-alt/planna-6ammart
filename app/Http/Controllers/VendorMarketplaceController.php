<?php

namespace App\Http\Controllers;

use App\CentralLogics\Helpers;
use App\Models\EventServiceCategory;
use App\Models\EventServiceVendor;
use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class VendorMarketplaceController extends Controller
{
    public function dashboard(): View
    {
        $store = Helpers::get_store_data();
        $vendor = auth('vendor')->user() ?? auth('vendor_employee')->user()?->vendor;

        $ordersCount = Order::where('store_id', $store->id)->count();
        $pendingOrders = Order::where('store_id', $store->id)->where('order_status', 'pending')->count();
        $completedOrders = Order::where('store_id', $store->id)->where('order_status', 'delivered')->count();
        $cancelledOrders = Order::where('store_id', $store->id)->where('order_status', 'canceled')->count();

        $recentOrders = Order::where('store_id', $store->id)
            ->with(['customer'])
            ->latest()
            ->limit(5)
            ->get();

        $productsCount = $store->items()->count();
        $earnings = $store->order_transaction()->sum('store_amount') ?? 0;

        return view('vendor-portal.dashboard', compact(
            'store', 'vendor', 'ordersCount', 'pendingOrders', 'completedOrders', 'cancelledOrders',
            'recentOrders', 'productsCount', 'earnings'
        ));
    }

    public function profile(): View
    {
        $store = Helpers::get_store_data();
        $vendor = auth('vendor')->user() ?? auth('vendor_employee')->user()?->vendor;

        return view('vendor-portal.profile', compact('store', 'vendor'));
    }

    public function orders(Request $request): View
    {
        $store = Helpers::get_store_data();
        $status = $request->get('status', 'all');

        $ordersQuery = Order::where('store_id', $store->id)->with(['customer'])->latest();

        if ($status !== 'all') {
            $ordersQuery->where('order_status', $status);
        }

        $orders = $ordersQuery->paginate(15);

        $statusCounts = [
            'all' => Order::where('store_id', $store->id)->count(),
            'pending' => Order::where('store_id', $store->id)->where('order_status', 'pending')->count(),
            'confirmed' => Order::where('store_id', $store->id)->where('order_status', 'confirmed')->count(),
            'processing' => Order::where('store_id', $store->id)->where('order_status', 'processing')->count(),
            'delivered' => Order::where('store_id', $store->id)->where('order_status', 'delivered')->count(),
            'canceled' => Order::where('store_id', $store->id)->where('order_status', 'canceled')->count(),
        ];

        return view('vendor-portal.orders', compact('orders', 'status', 'statusCounts'));
    }

    public function index(Request $request): View
    {
        return $this->renderListing($request);
    }

    public function category(Request $request, string $slug): View
    {
        $category = EventServiceCategory::query()->where('slug', $slug)->where('is_active', true)->firstOrFail();

        return $this->renderListing($request, $category);
    }

    public function show(string $slug): View
    {
        $catalogVendor = EventServiceVendor::query()
            ->where('is_active', true)
            ->with([
                'category',
                'vendor.store',
                'reviews' => fn ($query) => $query->with('customer')->latest()->limit(6),
            ])
            ->withCount('reviews')
            ->where('slug', $slug)
            ->firstOrFail();

        $storeItems = collect();
        if ($catalogVendor->vendor?->store && method_exists($catalogVendor->vendor->store, 'items')) {
            $storeItems = $catalogVendor->vendor->store->items()
                ->active()
                ->latest('id')
                ->limit(6)
                ->get();
        }

        $similarVendors = EventServiceVendor::query()
            ->where('is_active', true)
            ->with(['category', 'vendor.store'])
            ->withCount('reviews')
            ->where('id', '!=', $catalogVendor->id)
            ->where(function ($query) use ($catalogVendor) {
                $query->where('event_service_category_id', $catalogVendor->event_service_category_id)
                    ->orWhere('service_location', $catalogVendor->service_location);
            })
            ->orderByDesc('is_featured')
            ->orderByDesc('rating')
            ->limit(3)
            ->get();

        return view('vendors.show', compact('catalogVendor', 'storeItems', 'similarVendors'));
    }

    private function renderListing(Request $request, ?EventServiceCategory $activeCategory = null): View
    {
        $vendors = EventServiceVendor::query()
            ->where('is_active', true)
            ->with(['category', 'vendor.store'])
            ->withCount('reviews')
            ->when($activeCategory, fn ($query) => $query->where('event_service_category_id', $activeCategory->id))
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim((string) $request->search);

                $query->where(function ($builder) use ($search) {
                    $builder->where('vendor_name', 'like', "%{$search}%")
                        ->orWhere('short_description', 'like', "%{$search}%")
                        ->orWhere('service_location', 'like', "%{$search}%")
                        ->orWhereHas('category', fn ($categoryQuery) => $categoryQuery->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($request->filled('location'), fn ($query) => $query->where('service_location', 'like', '%'.$request->location.'%'))
            ->when($request->filled('min_rating'), fn ($query) => $query->where('rating', '>=', (float) $request->min_rating))
            ->orderByDesc('is_featured')
            ->orderByDesc('rating')
            ->orderBy('vendor_name')
            ->paginate(12);

        $vendors->appends($request->query());

        $categories = EventServiceCategory::query()
            ->where('is_active', true)
            ->withCount(['vendors' => fn ($query) => $query->where('is_active', true)])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $featuredVendors = EventServiceVendor::query()
            ->where('is_active', true)
            ->with(['category', 'vendor.store'])
            ->where('is_featured', true)
            ->orderByDesc('rating')
            ->limit(3)
            ->get();

        return view('vendors.index', compact('vendors', 'categories', 'featuredVendors', 'activeCategory'));
    }
}
