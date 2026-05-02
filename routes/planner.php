<?php

use Illuminate\Support\Facades\Route;

Route::group(['namespace' => 'Planner', 'as' => 'planner.'], function () {
    Route::group(['middleware' => ['planner', 'actch:admin_panel']], function () {
        Route::get('/', 'DashboardController@dashboard')->name('dashboard');
        Route::get('profile/onboarding', 'ProfileController@onboarding')->name('profile.onboarding');
        Route::post('profile/onboarding', 'ProfileController@completeOnboarding')->name('profile.complete-onboarding');
        Route::get('profile/settings', 'ProfileController@settings')->name('profile.settings');
        Route::post('profile/settings', 'ProfileController@updateSettings')->name('profile.update-settings');
        Route::post('profile/portfolio', 'ProfileController@storePortfolio')->name('profile.portfolio.store');
        Route::delete('profile/portfolio/{plannerPortfolio}', 'ProfileController@destroyPortfolio')->name('profile.portfolio.destroy');
        Route::post('profile/kyc', 'ProfileController@submitKyc')->name('profile.kyc.submit');
        Route::get('clients', 'ClientController@index')->name('clients.index');
        Route::post('clients', 'ClientController@store')->name('clients.store');
        Route::get('events', 'EventController@index')->name('events.index');
        Route::post('events', 'EventController@store')->name('events.store');
        Route::get('reports', 'ReportController@index')->name('reports.index');
        Route::get('events/{event}', 'EventController@show')->name('events.show');
        Route::post('events/{event}/budget', 'EventController@updateBudget')->name('events.budget.update');
        Route::post('events/{event}/private-link/rotate', 'EventController@rotatePrivateLink')->name('events.private-link.rotate');
        Route::post('events/{event}/owners', 'EventController@storeOwner')->name('events.owners.store');
        Route::post('events/{event}/milestones', 'EventController@storeMilestone')->name('events.milestones.store');
        Route::post('events/{event}/milestones/{milestone}/tasks', 'EventController@storeTask')->name('events.tasks.store');
        Route::post('events/{event}/tasks/{task}', 'EventController@updateTask')->name('events.tasks.update');
        Route::post('events/{event}/comments', 'EventController@storePlannerComment')->name('events.comments.store');
        Route::post('events/{event}/packages', 'EventController@storePackage')->name('events.packages.store');
        Route::post('events/{event}/tickets', 'EventController@storeTicketType')->name('events.tickets.store');
        Route::post('events/{event}/attendees', 'EventController@storeAttendee')->name('events.attendees.store');
        Route::post('events/{event}/experience-settings', 'EventController@updateExperienceSettings')->name('events.experience-settings.update');
        Route::post('events/{event}/gallery', 'EventController@storeMedia')->name('events.gallery.store');
        Route::post('events/{event}/gifts', 'EventController@storeGift')->name('events.gifts.store');
        Route::post('events/{event}/vendors', 'EventController@storeVendorAssignment')->name('events.vendors.store');
        Route::post('events/{event}/vendors/recommendations/{serviceVendor}', 'EventController@storeSuggestedVendor')->name('events.vendors.recommendations.store');
    });
});
