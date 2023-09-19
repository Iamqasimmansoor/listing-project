<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\Seo_field;

class BlogController extends Controller
{
    public function blogs(Request $request){
        $pagination = true;
        $category = $request->query('category');
        $author = $request->query('author');
        $query = Blog::query();
        if($category || $author){
            if ($category){
                $category_string = str_replace('-',' ',$category);
                $query->where('category', 'like', '%'.$category_string.'%');
            }
            if ($author){
                $author_string = str_replace('-',' ',$author);
                $query->where('author', 'like', '%'.$author_string.'%');
            }
            $blogs = $query->where('status',1)->orderBy('id', 'DESC')->get();
            $pagination = false;
        }else{
            $blogs = Blog::where('status',1)->orderBy('id','DESC')->paginate(8);
        }
        $seo_fields = Seo_field::where('page_title', 'blogs')->first();
        return view('web.blogs',compact('blogs','pagination','seo_fields'));
    }

    public function blog_info($slug){
        $blog = Blog::where('slug', $slug)->where('status',1)->first();
        $recentBlogs = Blog::where('status',1)->where('id','!=',$blog->id)->orderBy('id','DESC')->take(12)->get();
        if(!$blog){
            abort(404);
        }
        return view('web.blog-detail', compact('blog','recentBlogs'));
    }
}
