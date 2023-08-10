<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;

class BlogController extends Controller
{
    public function blogs(){
        $blogs = Blog::where('status',1)->paginate(8);
        return view('web.blogs',compact('blogs'));
    }

    public function blog_info($slug){
        $blog = Blog::where('slug', $slug)->where('status',1)->first();
        if(!$blog){
            abort(404);
        }
        return view('web.blog-detail', compact('blog'));
    }
}
