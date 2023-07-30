<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\AuthenticationController;
use App\Http\Controllers\admin\ListingController as AdminListingController;
use App\Http\Controllers\admin\BlogController as AdminBlogController;
use App\Http\Controllers\admin\RequestController as AdminRequestController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\Admin\ImagesUploadController;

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
        Route::view('/dashboard','admin.dashboard')->name('admin.dashboard');

        // Admin lisiting routes
        Route::get('/listings',[AdminListingController::class, 'listings'])->name('admin.listings');
        Route::post('/single-listing-view',[AdminListingController::class, 'single_listing_view'])->name('admin.single_listing_view');

        Route::get('/add-listing',[AdminListingController::class, 'create_listing_view'])->name('admin.add_listing');
        Route::post('/add-listing-action',[AdminListingController::class, 'create_listing_action'])->name('admin.add_listing_action');

        Route::get('/edit-listing/{id}/{request_id?}',[AdminListingController::class, 'edit_listing_view'])->name('admin.edit_listing');
        Route::post('/edit-listing-action',[AdminListingController::class, 'edit_listing_action'])->name('admin.edit_listing_action');

        Route::post('/delete-listing-action',[AdminListingController::class, 'delete_listing_action'])->name('admin.delete_listing_action');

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

        // Import Listings
        Route::post('/import-listing',[AdminListingController::class, 'import_listing'])->name('admin.import_listing');
    });

});

// Location Routes
Route::post('get-states',[LocationController::class,'get_states'])->name('get_states');
Route::post('get-cities',[LocationController::class,'get_cities'])->name('get_cities');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
