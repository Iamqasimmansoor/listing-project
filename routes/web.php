<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\AuthenticationController;
use App\Http\Controllers\admin\ListingController as AdminListingController;
use App\Http\Controllers\admin\SceduleListingController;
use App\Http\Controllers\admin\BlogController as AdminBlogController;
use App\Http\Controllers\admin\RequestController as AdminRequestController;
use App\Http\Controllers\admin\SeoController;
use App\Http\Controllers\web\RequestController as WebRequestController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\admin\ImagesUploadController;
use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\web\BusinessController;
use App\Http\Controllers\web\BlogController as WebBlogController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/storage-link',function(){
    \Artisan::call('storage:link');
});

Route::get('/config-cache',function(){
    \Artisan::call('config:cache');
});

Route::get('/optimize-clear',function(){
    \Artisan::call('optimize:clear');
});

Route::get('/migrate',function(){
    \Artisan::call('migrate');
});

// Admin Routes
Route::prefix('admin')->group(function(){

    Route::middleware('guest')->group(function(){
        
        // Admin Authentication
        Route::view('/login','admin.auth.login')->name('admin.login');
        Route::post('/login-action',[AuthenticationController::class,'login_action'])->name('admin.login_action');

    });

    Route::middleware('auth')->group(function(){

        // Admin Logout
        Route::get('/logout',[AuthenticationController::class,'logout'])->name('admin.logout');

        // Admin Dashboard
        Route::get('/dashboard',[DashboardController::class, 'dashboard'])->name('admin.dashboard');

        // Admin lisiting routes
        Route::get('/listings',[AdminListingController::class, 'listings'])->name('admin.listings');
        Route::post('/single-listing-view',[AdminListingController::class, 'single_listing_view'])->name('admin.single_listing_view');

        Route::get('/add-listing',[AdminListingController::class, 'create_listing_view'])->name('admin.add_listing');
        Route::post('/add-listing-action',[AdminListingController::class, 'create_listing_action'])->name('admin.add_listing_action');

        Route::get('/edit-listing/{id}/{request_id?}',[AdminListingController::class, 'edit_listing_view'])->name('admin.edit_listing');
        Route::post('/edit-listing-action',[AdminListingController::class, 'edit_listing_action'])->name('admin.edit_listing_action');

        Route::post('/delete-listing-action',[AdminListingController::class, 'delete_listing_action'])->name('admin.delete_listing_action');

        // Admin schedule lisiting routes
        Route::get('/schedule-listings',[SceduleListingController::class, 'listings'])->name('admin.schedule.listings');
        Route::post('/schedule-single-listing-view',[SceduleListingController::class, 'single_listing_view'])->name('admin.schedule.single_listing_view');

        Route::get('/add-schedule-listing',[SceduleListingController::class, 'create_listing_view'])->name('admin.schedule.add_listing');
        Route::post('/add-schedule-listing-action',[SceduleListingController::class, 'create_listing_action'])->name('admin.schedule.add_listing_action');

        Route::get('/edit-schedule-listing/{id}/{request_id?}',[SceduleListingController::class, 'edit_listing_view'])->name('admin.schedule.edit_listing');
        Route::post('/edit-schedule-listing-action',[SceduleListingController::class, 'edit_listing_action'])->name('admin.schedule.edit_listing_action');

        Route::post('/delete-schedule-listing-action',[SceduleListingController::class, 'delete_listing_action'])->name('admin.schedule.delete_listing_action');

        Route::post('/change-exec-record-settings',[SceduleListingController::class, 'change_settings'])->name('admin.schedule.change_settings');

        // Admin blog routes
        Route::get('/blogs',[AdminBlogController::class, 'blogs'])->name('admin.blogs');
        Route::post('/single-blog-view',[AdminBlogController::class, 'single_blog_view'])->name('admin.single_blog_view');

        Route::get('/add-blog',[AdminBlogController::class, 'create_blog_view'])->name('admin.add_blog');
        Route::post('/add-blog-action',[AdminBlogController::class, 'create_blog_action'])->name('admin.add_blog_action');

        Route::get('/edit-blog/{id}',[AdminBlogController::class, 'edit_blog_view'])->name('admin.edit_blog');
        Route::post('/edit-blog-action',[AdminBlogController::class, 'edit_blog_action'])->name('admin.edit_blog_action');

        Route::post('/delete-blog-action',[AdminBlogController::class, 'delete_blog_action'])->name('admin.delete_blog_action');

        // Admin Requests routes

        // Approve Listing Requests

        Route::get('/approve-requests',[AdminRequestController::class, 'approve_requests_view'])->name('admin.approve_requests');
        Route::post('/single-approve-listing-view',[AdminRequestController::class, 'single_approve_listing_view'])->name('admin.single_approve_listing_view');
        Route::post('/approve-listing-action',[AdminRequestController::class, 'approve_listing_action'])->name('admin.approve_listing_action');
        Route::post('/delete-approve-listing-action',[AdminRequestController::class, 'delete_approve_listing_action'])->name('admin.delete_approve_listing_action');

        // Edit Listing Requests
        Route::get('/edit-requests',[AdminRequestController::class, 'edit_requests_view'])->name('admin.edit_requests');
        Route::post('/single-edit-request-view',[AdminRequestController::class, 'single_edit_request_view'])->name('admin.single_edit_request_view');
        Route::post('/delete-edit-listing-request',[AdminRequestController::class, 'delete_edit_listing_request'])->name('admin.delete_edit_listing_request');

        // Delete Listing Requests
        Route::get('/delete-requests',[AdminRequestController::class, 'delete_requests_view'])->name('admin.delete_requests');
        Route::post('/single-delete-request-view',[AdminRequestController::class, 'single_delete_request_view'])->name('admin.single_delete_request_view');
        Route::post('/delete-delete-listing-request',[AdminRequestController::class, 'delete_delete_listing_request'])->name('admin.delete_delete_listing_request');
        Route::get('/delete-request-listing-view/{id}/{request_id}',[AdminRequestController::class, 'delete_request_listing_request'])->name('admin.delete_request_listing_request');
        Route::post('/delete_request_listing_request_action',[AdminRequestController::class, 'delete_request_listing_request_action'])->name('admin.delete_request_listing_request_action');

        // Images Upload
        Route::get('/upload-images',[ImagesUploadController::class, 'upload_images_view'])->name('admin.upload_images');
        Route::get('/upload-bulk-images', [ImagesUploadController::class, 'upload_bulk_images'])->name('admin.upload_bulk_images');
        Route::post('/upload-images-action', [ImagesUploadController::class, 'upload_images_action'])->name('admin.upload_images_action');
        Route::get('/download-images-csv/{id}',[ImagesUploadController::class, 'download_images_csv'])->name('admin.download_images_csv');

        // Images Delete
        Route::post('/delete-images-action', [ImagesUploadController::class, 'delete_images_action'])->name('admin.delete_images_action');

        // Import Listings
        Route::post('/import-listing',[AdminListingController::class, 'import_listing'])->name('admin.import_listing');

        Route::post('/import-schedule-listing',[SceduleListingController::class, 'import_listing'])->name('admin.schedule.import_listing');

        // Messages
        Route::get('/messages', [AdminRequestController::class, 'messages'])->name('admin.messages');
        Route::post('/delete-message', [AdminRequestController::class, 'delete_message'])->name('admin.delete_message');
        Route::post('/single-message-view', [AdminRequestController::class, 'single_message_view'])->name('admin.single_message_view');

        // Seo Fields
        Route::get('/seo-fields',[SeoController::class, 'seo_fields_view'])->name('admin.seo_fields');
        Route::get('/edit-seo-fields/{id}',[SeoController::class, 'edit_seo_fields_view'])->name('admin.edit_seo_fields');
        Route::post('/edit-seo-field-action',[SeoController::class, 'edit_seo_field_action'])->name('admin.edit_seo_field_action');

    });

});

// Location Routes
Route::post('get-states',[LocationController::class,'get_states'])->name('get_states');
Route::post('get-cities',[LocationController::class,'get_cities'])->name('get_cities');

// Web Routes


// Blogs Routes
Route::get('/blogs',[WebBlogController::class, 'blogs'])->name('web.blogs');
Route::get('/blog-info/{slug}',[WebBlogController::class, 'blog_info'])->name('web.blog_info');

// Listing Routes
Route::get('/',[BusinessController::class, 'list_business'])->name('web.list_business');
Route::get('/{type}/{slug}',[BusinessController::class, 'business_detail'])->name('web.business_detail');
Route::post('/list-business-search',[BusinessController::class, 'list_business_search'])->name('web.list_business_search');
Route::post('/list-business-search-query',[BusinessController::class, 'list_business_search_query'])->name('web.list_business_search_query');
Route::get('/get-search-suggestions',[BusinessController::class, 'get_search_suggestions'])->name('web.get_search_suggestions');

// Requests Routes
Route::get('/add-business',[WebRequestController::class, 'add_business_view'])->name('web.add_business_request');
Route::post('/add-business-action',[WebRequestController::class, 'add_business_action'])->name('web.add_business_action');

Route::get('/delete-business',[WebRequestController::class, 'del_business_view'])->name('web.del_business_request');
Route::post('/delete-business-action',[WebRequestController::class, 'del_business_action'])->name('web.del_business_action');

Route::get('/edit-business',[WebRequestController::class, 'edit_business_view'])->name('web.edit_business_request');
Route::post('/edit-business-action',[WebRequestController::class, 'edit_business_action'])->name('web.edit_business_action');

// Faq
Route::get('/faq',[WebRequestController::class, 'faq'])->name('web.faq');

// About
Route::get('/about',[WebRequestController::class, 'about'])->name('web.about');

// Privacy & Policy
Route::get('/privacy-policy',[WebRequestController::class, 'privacy_policy'])->name('web.privacy_policy');

// Terms & Conditions
Route::get('/terms-conditions',[WebRequestController::class, 'terms_conditions'])->name('web.terms_conditions');

// Contact
Route::get('/contact',[WebRequestController::class, 'contact'])->name('web.contact');
Route::post('/send-message',[WebRequestController::class, 'send_message'])->name('web.send_message');

Route::get('/sitemap.xml',[WebRequestController::class, 'sitemap'])->name('web.sitemap');


Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
