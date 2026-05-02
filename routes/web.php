<?php

use App\Http\Controllers\BkashPaymentController;
use App\Http\Controllers\FirebaseController;
use App\Http\Controllers\FlutterwaveV3Controller;
use App\Http\Controllers\LiqPayController;
use App\Http\Controllers\MercadoPagoController;
use App\Http\Controllers\PaymobController;
use App\Http\Controllers\PaypalPaymentController;
use App\Http\Controllers\PaystackController;
use App\Http\Controllers\PaytabsController;
use App\Http\Controllers\PaytmController;
use App\Http\Controllers\RazorPayController;
use App\Http\Controllers\RiderRegistrationController;
use App\Http\Controllers\SenangPayController;
use App\Http\Controllers\SslCommerzPaymentController;
use App\Http\Controllers\StripePaymentController;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Admin: manage gift products
Route::middleware(['auth:web,admin'])->prefix('admin')->as('admin.')->group(function () {
    Route::prefix('gift-products')->as('gift-products.')->group(function () {
        Route::get('/', [App\Http\Controllers\AdminGiftProductController::class, 'index'])->name('index');
        Route::get('create', [App\Http\Controllers\AdminGiftProductController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\AdminGiftProductController::class, 'store'])->name('store');
        Route::get('{id}/edit', [App\Http\Controllers\AdminGiftProductController::class, 'edit'])->name('edit');
        Route::put('{id}', [App\Http\Controllers\AdminGiftProductController::class, 'update'])->name('update');
        Route::delete('{id}', [App\Http\Controllers\AdminGiftProductController::class, 'destroy'])->name('destroy');
    });
});
Route::post('/subscribeToTopic', [FirebaseController::class, 'subscribeToTopic']);
Route::get('/', function () {
    return redirect()->away(config('app.frontend_url'));
})->name('home');
Route::get('lang/{locale}', 'HomeController@lang')->name('lang');
Route::get('terms-and-conditions', 'HomeController@terms_and_conditions')->name('terms-and-conditions');
Route::get('about-us', 'HomeController@about_us')->name('about-us');
Route::get('contact-us', 'HomeController@contact_us')->name('contact-us');
Route::post('send-message', 'HomeController@send_message')->name('send-message');
Route::get('privacy-policy', 'HomeController@privacy_policy')->name('privacy-policy');
Route::get('cancelation', 'HomeController@cancelation')->name('cancelation');
Route::get('refund', 'HomeController@refund_policy')->name('refund');
Route::get('shipping-policy', 'HomeController@shipping_policy')->name('shipping-policy');
Route::post('newsletter/subscribe', 'NewsletterController@newsLetterSubscribe')->name('newsletter.subscribe');
Route::get('subscription-invoice/{id}', 'HomeController@subscription_invoice')->name('subscription_invoice');
Route::get('order-invoice/{id}', 'HomeController@order_invoice')->name('order_invoice');
Route::get('deliveryman-earning-report-invoice/{id}', 'HomeController@earningReportInvoice')->name('delivery_earning_invoice')->middleware('localization');
Route::get('activation-check', 'HomeController@getActivationCheckView')->name('system.activation-check');
Route::post('activation-check', 'HomeController@activationCheck');

Route::get('login/{tab}', 'LoginController@login')->name('login');
Route::post('login_submit', 'LoginController@submit')->name('login_post')->middleware('actch');
Route::get('customer/login', 'LoginController@customerLogin')->name('customer.login');
Route::get('customer/register', 'LoginController@customerRegister')->name('customer.register');
Route::post('customer/register', 'LoginController@storeCustomerRegister')->name('customer.register.store');
Route::get('planner/register', 'Planner\AuthController@showRegister')->name('planner.register');
Route::post('planner/register', 'Planner\AuthController@register')->name('planner.register.store');
Route::post('planner/social/prepare', 'Planner\AuthController@prepareSocial')->name('planner.social.prepare');
Route::post('planner/social/register', 'Planner\AuthController@completeSocialRegister')->name('planner.social.register');
Route::prefix('planners')->group(function () {
    Route::get('/', 'PlannerMarketplaceController@index')->name('planners.index');
    Route::get('{slug}/hire', 'PlannerMarketplaceController@createHireRequest')->name('planners.hire.create');
    Route::post('{slug}/hire', 'PlannerMarketplaceController@storeHireRequest')->name('planners.hire.store');
});
Route::get('planner/{slug}', 'PlannerMarketplaceController@show')->name('planners.show');
Route::middleware(['vendor', 'actch:admin_panel'])->prefix('vendor')->group(function () {
    Route::get('dashboard', 'VendorMarketplaceController@dashboard')->name('vendor.portal.dashboard');
    Route::get('profile', 'VendorMarketplaceController@profile')->name('vendor.portal.profile');
    Route::get('orders', 'VendorMarketplaceController@orders')->name('vendor.portal.orders');
});
Route::get('vendors', 'VendorMarketplaceController@index')->name('vendors.index');
Route::get('vendor/category/{slug}', 'VendorMarketplaceController@category')->name('vendors.category');
Route::get('vendor/{slug}', 'VendorMarketplaceController@show')->name('vendors.show');
Route::middleware('auth:web,customer')->post('reviews/{type}/{id}', 'MarketplaceReviewController@store')->name('marketplace.reviews.store');
Route::get('event/private/{token}', 'PrivateEventController@show')->name('events.private.show');
Route::get('events', 'PublicEventController@index')->name('events.public.index');
Route::get('events/public', 'PublicEventController@index');
Route::get('event/public/{event}', 'PublicEventController@legacyShow')->name('events.public.legacy');
Route::get('event/{slug}', 'PublicEventController@show')->name('events.public.show');
// Attendee registration (public)
Route::get('event/{slug}/register', [App\Http\Controllers\EventAttendeeRegistrationController::class, 'create'])->name('events.attendees.register');
Route::post('event/{slug}/register', [App\Http\Controllers\EventAttendeeRegistrationController::class, 'store'])->name('events.attendees.register.store');

// Gift registry (public)
Route::get('event/{slug}/gifts', [App\Http\Controllers\PlannerEventGiftController::class, 'publicIndex'])->name('events.gifts.public-index');
Route::get('event/{slug}/gifts/{gift}/contribute', [App\Http\Controllers\PlannerEventGiftController::class, 'contribute'])->name('events.gifts.contribute');
Route::post('event/{slug}/gifts/{gift}/contribute', [App\Http\Controllers\PlannerEventGiftController::class, 'storeContribution'])->name('events.gifts.contribute.store');

// Planner dashboard: manage gifts for event
Route::middleware(['auth:web,planner'])->prefix('planner-panel')->as('planner.')->group(function () {
    Route::prefix('events/{event}/gifts')->as('events.gifts.')->group(function () {
        Route::get('/', [App\Http\Controllers\PlannerEventGiftController::class, 'index'])->name('index');
        Route::get('create', [App\Http\Controllers\PlannerEventGiftController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\PlannerEventGiftController::class, 'store'])->name('store');
        Route::get('{gift}/edit', [App\Http\Controllers\PlannerEventGiftController::class, 'edit'])->name('edit');
        Route::put('{gift}', [App\Http\Controllers\PlannerEventGiftController::class, 'update'])->name('update');
        Route::delete('{gift}', [App\Http\Controllers\PlannerEventGiftController::class, 'destroy'])->name('destroy');
    });
});
Route::prefix('event-owner')->as('event-owner.')->group(function () {
    Route::get('access/{token}', 'EventOwnerController@access')->name('access');
    Route::post('feedback', 'EventOwnerController@storeFeedback')->name('feedback');
    Route::post('budget', 'EventOwnerController@updateBudget')->name('budget.update');
    Route::middleware('auth:web,customer')->group(function () {
        Route::get('dashboard', 'EventOwnerController@dashboard')->name('dashboard');
        Route::get('events/{owner}', 'EventOwnerController@show')->name('events.show');
        // Event owner: manage gifts for their private event
        Route::prefix('events/{event}/gifts')->as('gifts.')->group(function () {
            Route::get('/', [App\Http\Controllers\EventOwnerGiftController::class, 'index'])->name('index');
            Route::get('create', [App\Http\Controllers\EventOwnerGiftController::class, 'create'])->name('create');
            Route::post('/', [App\Http\Controllers\EventOwnerGiftController::class, 'store'])->name('store');
            Route::get('{gift}/edit', [App\Http\Controllers\EventOwnerGiftController::class, 'edit'])->name('edit');
            Route::put('{gift}', [App\Http\Controllers\EventOwnerGiftController::class, 'update'])->name('update');
            Route::delete('{gift}', [App\Http\Controllers\EventOwnerGiftController::class, 'destroy'])->name('destroy');
        });
    });
});
Route::get('logout', 'LoginController@logout')->name('logout');
Route::get('/reload-captcha', 'LoginController@reloadCaptcha')->name('reload-captcha');
Route::get('/reset-password', 'LoginController@reset_password_request')->name('reset-password');
Route::post('/vendor-reset-password', 'LoginController@vendor_reset_password_request')->name('vendor-reset-password');
Route::post('/customer-reset-password', 'LoginController@customerResetPasswordRequest')->name('customer-reset-password');
Route::get('/password-reset', 'LoginController@reset_password')->name('change-password');
Route::post('verify-otp', 'LoginController@verify_token')->name('verify-otp');
Route::post('reset-password-submit', 'LoginController@reset_password_submit')->name('reset-password-submit');
Route::get('otp-resent', 'LoginController@otp_resent')->name('otp_resent');

Route::get('authentication-failed', function () {
    $errors = [];
    array_push($errors, ['code' => 'auth-001', 'message' => 'Unauthenticated.']);

    return response()->json([
        'errors' => $errors,
    ], 401);
})->name('authentication-failed');

Route::group(['prefix' => 'payment-mobile'], function () {
    Route::get('/', 'PaymentController@payment')->name('payment-mobile');
    Route::get('set-payment-method/{name}', 'PaymentController@set_payment_method')->name('set-payment-method');
});

Route::get('payment-success', 'PaymentController@success')->name('payment-success');
Route::get('payment-fail', 'PaymentController@fail')->name('payment-fail');
Route::get('payment-cancel', 'PaymentController@cancel')->name('payment-cancel');

$is_published = 0;
try {
    $full_data = include 'Modules/Gateways/Addon/info.php';
    $is_published = $full_data['is_published'] == 1 ? 1 : 0;
} catch (\Exception $exception) {
}

if (! $is_published) {
    Route::group(['prefix' => 'payment'], function () {

        // SSLCOMMERZ
        Route::group(['prefix' => 'sslcommerz', 'as' => 'sslcommerz.'], function () {
            Route::get('pay', [SslCommerzPaymentController::class, 'index'])->name('pay');
            Route::post('success', [SslCommerzPaymentController::class, 'success'])
                ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);
            Route::post('failed', [SslCommerzPaymentController::class, 'failed'])
                ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);
            Route::post('canceled', [SslCommerzPaymentController::class, 'canceled'])
                ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);
        });

        // STRIPE
        Route::group(['prefix' => 'stripe', 'as' => 'stripe.'], function () {
            Route::get('pay', [StripePaymentController::class, 'index'])->name('pay');
            Route::get('token', [StripePaymentController::class, 'payment_process_3d'])->name('token');
            Route::get('success', [StripePaymentController::class, 'success'])->name('success');
            Route::get('canceled', [StripePaymentController::class, 'canceled'])
                ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);
        });

        // RAZOR-PAY
        Route::group(['prefix' => 'razor-pay', 'as' => 'razor-pay.'], function () {
            Route::get('pay', [RazorPayController::class, 'index']);
            Route::post('payment', [RazorPayController::class, 'payment'])->name('payment')
                ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);
            Route::post('callback', [RazorPayController::class, 'callback'])->name('callback')
                ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);
            Route::any('cancel', [RazorPayController::class, 'cancel'])->name('cancel')
                ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);

            Route::any('create-order', [RazorPayController::class, 'createOrder'])->name('create-order')
                ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);
            Route::any('verify-payment', [RazorPayController::class, 'verifyPayment'])->name('verify-payment')
                ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);
        });

        // PAYPAL
        Route::group(['prefix' => 'paypal', 'as' => 'paypal.'], function () {
            Route::get('pay', [PaypalPaymentController::class, 'payment']);
            Route::any('success', [PaypalPaymentController::class, 'success'])->name('success')
                ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);
            Route::any('cancel', [PaypalPaymentController::class, 'cancel'])->name('cancel')
                ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);
        });

        // SENANG-PAY
        Route::group(['prefix' => 'senang-pay', 'as' => 'senang-pay.'], function () {
            Route::get('pay', [SenangPayController::class, 'index']);
            Route::any('callback', [SenangPayController::class, 'return_senang_pay']);
        });

        // PAYTM
        Route::group(['prefix' => 'paytm', 'as' => 'paytm.'], function () {
            Route::get('pay', [PaytmController::class, 'payment']);
            Route::any('response', [PaytmController::class, 'callback'])->name('response')
                ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);
        });

        // FLUTTERWAVE
        Route::group(['prefix' => 'flutterwave-v3', 'as' => 'flutterwave-v3.'], function () {
            Route::get('pay', [FlutterwaveV3Controller::class, 'initialize'])->name('pay');
            Route::get('callback', [FlutterwaveV3Controller::class, 'callback'])->name('callback');
        });

        // PAYSTACK
        Route::group(['prefix' => 'paystack', 'as' => 'paystack.'], function () {
            Route::get('pay', [PaystackController::class, 'index'])->name('pay');
            Route::get('callback', [PaystackController::class, 'handleGatewayCallback'])->name('callback');
            Route::get('cancel', [PaystackController::class, 'cancel'])->name('cancel');
        });

        // BKASH
        Route::group(['prefix' => 'bkash', 'as' => 'bkash.'], function () {
            // Payment Routes for bKash
            Route::get('make-payment', [BkashPaymentController::class, 'make_tokenize_payment'])->name('make-payment');
            Route::any('callback', [BkashPaymentController::class, 'callback'])->name('callback');

            // Refund Routes for bKash
            // Route::get('refund', 'BkashRefundController@index')->name('bkash-refund');
            // Route::post('refund', 'BkashRefundController@refund')->name('bkash-refund');
        });

        // Liqpay
        Route::group(['prefix' => 'liqpay', 'as' => 'liqpay.'], function () {
            Route::get('payment', [LiqPayController::class, 'payment'])->name('payment');
            Route::any('callback', [LiqPayController::class, 'callback'])->name('callback');
        });

        // MERCADOPAGO
        Route::group(['prefix' => 'mercadopago', 'as' => 'mercadopago.'], function () {
            Route::get('pay', [MercadoPagoController::class, 'index'])->name('index');
            Route::post('make-payment', [MercadoPagoController::class, 'make_payment'])->name('make_payment')->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);
            Route::any('callback', [MercadoPagoController::class, 'callback'])->name('callback')->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);
        });

        // PAYMOB
        Route::group(['prefix' => 'paymob', 'as' => 'paymob.'], function () {
            Route::any('pay', [PaymobController::class, 'credit'])->name('pay');
            Route::any('callback', [PaymobController::class, 'callback'])->name('callback');
        });

        // PAYTABS
        Route::group(['prefix' => 'paytabs', 'as' => 'paytabs.'], function () {
            Route::any('pay', [PaytabsController::class, 'payment'])->name('pay');
            Route::any('callback', [PaytabsController::class, 'callback'])->name('callback');
            Route::any('response', [PaytabsController::class, 'response'])->name('response');
        });
    });
}

Route::get('/test', function () {
    dd('Hello tester');
});

Route::get('module-test', function () {});

// Restaurant Registration
Route::group(['prefix' => 'vendor', 'as' => 'restaurant.'], function () {
    Route::get('apply', 'VendorController@create')->name('create');
    Route::post('apply', 'VendorController@store')->name('store');
    Route::get('get-all-modules', 'VendorController@get_all_modules')->name('get-all-modules');
    Route::get('get-module-type', 'VendorController@get_modules_type')->name('get-module-type');
    Route::get('check-module-type', 'VendorController@check_module_type')->name('check-module-type');

    Route::get('back', 'VendorController@back')->name('back');
    Route::post('business-plan', 'VendorController@business_plan')->name('business_plan');
    Route::get('business-plan', 'VendorController@secondStep')->name('secondStep');
    Route::post('payment', 'VendorController@payment')->name('payment');
    Route::get('final-step', 'VendorController@final_step')->name('final_step');
});

// Rider Registration
Route::group(['prefix' => 'rider', 'as' => 'rider.'], function () {
    Route::get('apply', [RiderRegistrationController::class, 'create'])->name('create');
    Route::post('apply', [RiderRegistrationController::class, 'store'])->name('store');
});

// Deliveryman Registration
Route::group(['prefix' => 'deliveryman', 'as' => 'deliveryman.'], function () {
    Route::get('apply', 'DeliveryManController@create')->name('create');
    Route::post('apply', 'DeliveryManController@store')->name('store');

});

Route::get('/image-proxy', function () {
    $url = request('url');
    if (! $url) {
        abort(400, 'Missing url parameter');
    }

    $response = Http::withHeaders([
        'User-Agent' => 'Laravel-Image-Proxy',
    ])->get($url);

    return response($response->body(), $response->status())
        ->header('Content-Type', $response->header('Content-Type'))
        ->header('Access-Control-Allow-Origin', '*');
});

// Event Planning Wizard
Route::get('plan-event', 'EventPlanningController@start')->name('event-planning.start');
Route::get('plan-event/blueprint', 'EventPlanningController@blueprint')->name('event-planning.blueprint');
Route::post('plan-event/custom-item', 'EventPlanningController@addCustomItem')->name('event-planning.custom.add');
Route::delete('plan-event/custom-item', 'EventPlanningController@removeCustomItem')->name('event-planning.custom.remove');

// User Event Access
Route::get('event-access', 'EventAccessController@form')->name('event-access.form');
Route::post('event-access', 'EventAccessController@access')->name('event-access.submit');

// Create Private Event
Route::get('create-private-event', 'PrivateEventCreationController@form')->name('create-private-event.form');
Route::post('create-private-event', 'PrivateEventCreationController@store')->name('create-private-event.store');
Route::get('create-private-event/success', 'PrivateEventCreationController@success')->name('create-private-event.success');

// Customer Social Login (web)
Route::post('customer/social/prepare', 'LoginController@customerSocialPrepare')->name('customer.social.prepare');

// Planna React Application Route
Route::get('/planna', function () {
    return view('react');
})->name('planna');
