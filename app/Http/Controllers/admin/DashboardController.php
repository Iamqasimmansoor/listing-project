<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Listing;
use App\Models\Blog;
use App\Models\Approve_listing_request;
use App\Models\Delete_listing_request;
use App\Models\Edit_listing_request;

class DashboardController extends Controller
{
    public function dashboard(){
        $listing_count = Listing::count();
        $blogs_count = Blog::count();
        $approve_requests = Approve_listing_request::where('status',0)->count();
        $delete_requests = Delete_listing_request::where('status',0)->count();
        $edit_requests = Edit_listing_request::where('status',0)->count();
        $requests_count = $approve_requests + $delete_requests + $edit_requests;
        $latest_listings = Listing::latest()->take(5)->get();
        return view('admin.dashboard',compact('listing_count','blogs_count','requests_count','latest_listings'));
    }
}
