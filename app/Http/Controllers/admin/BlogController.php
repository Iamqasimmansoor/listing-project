<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use Illuminate\Support\Facades\DB;
use App\Service\FileHandler;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    public function blogs(){
        $blogs = Blog::orderBy('id', 'desc')->get();
        return view('admin.blogs', compact('blogs'));
    }

    public function create_blog_view(){
        return view('admin.add_blog');
    }

    public function create_blog_action(Request $request){
        $validate = \Validator::make($request->all(), [
            'title' => 'required|min:5',
            'category' => 'required',
            'author' => 'required',
            'content' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp',
        ],[
            'image.mimes' => 'Only "jpeg / png / jpg / webp" photo is supported',
            'image.image' => 'Only "jpeg / png / jpg / webp" photo is supported'
        ]);
        if ($validate->fails()) {
            return response()->json(["success" => false, 'message' => $validate->errors()->first()]);
        }
        try {
            DB::beginTransaction();
            if($request->hasFile('image')){
                $photo = FileHandler::upload_files($request->image, 'public/blogs');
                $photo_path = 'storage/blogs/'.$photo;
            }
            $save_blog = Blog::create([
                'title' => $request->title,
                'category' => $request->category,
                'author' => $request->author,
                'content' => $request->content,
                'image' => $photo_path,
                'meta_title' => $request->meta_title,
                'meta_description' => $request->meta_description,
                'meta_keywords' => $request->meta_keywords
            ]);
            DB::commit();
            return json_encode([
                'success' => true,
                'message' => 'Blog added successfully'
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return json_encode([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }

    public function single_blog_view(Request $request){
        $data = Blog::where('id', $request->id)->first();
        $data->blog_created_at = \Carbon\Carbon::parse($data->created_at)->format('d F Y');
        return json_encode([
            'success' => true,
            'data' => $data
        ]);
    }

    public function edit_blog_view($id){
        $blog = Blog::where('id',$id)->first();
        return view('admin.edit_blog', compact('blog'));
    }

    public function edit_blog_action(Request $request){
        $validate = \Validator::make($request->all(), [
            'title' => 'required|min:5',
            'category' => 'required',
            'author' => 'required',
            'content' => 'required',
            'image' => 'image|mimes:jpeg,png,jpg,webp',
            'status' => 'required',
            'slug' => 'required|unique:blogs,slug,'.$request->id
        ],[
            'image.mimes' => 'Only "jpeg / png / jpg / webp" photo is supported',
            'image.image' => 'Only "jpeg / png / jpg / webp" photo is supported'
        ]);
        if ($validate->fails()) {
            return response()->json(["success" => false, 'message' => $validate->errors()->first()]);
        }
        try {
            $blog = Blog::where('id', $request->id)->first();
            DB::beginTransaction();
            if($request->hasFile('image')){
                if (Storage::disk('public')->exists('blogs/' . $blog->image_name)) {
                    Storage::disk('public')->delete('blogs/' . $blog->image_name);
                } 
                $uploaded_photo = FileHandler::upload_files($request->image, 'public/blogs');
                $request->image = 'storage/blogs/'.$uploaded_photo;
            }else{
                $request->image = $blog->image;
            }
            $save_blog = Blog::where('id', $request->id)->update([
                'title' => $request->title,
                'category' => $request->category,
                'author' => $request->author,
                'content' => $request->content,
                'image' => $request->image,
                'status' => $request->status,
                'slug' => $request->slug,
                'meta_title' => $request->meta_title,
                'meta_description' => $request->meta_description,
                'meta_keywords' => $request->meta_keywords
            ]);
            DB::commit();
            return json_encode([
                'success' => true,
                'message' => 'Blog edited successfully'
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return json_encode([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }

    public function delete_blog_action(Request $request){
        $blog = Blog::where('id', $request->blog_id)->first();
        if(!$blog){
            abort(404);
        }
        try {
            if (Storage::disk('public')->exists('blogs/' . $blog->image_name)) {
                Storage::disk('public')->delete('blogs/' . $blog->image_name);
            }
            $del_blog = $blog->delete();
            if($del_blog){
                return json_encode([
                    'success' => true,
                    'message' => 'Blog deleted successfully'
                ]);
            }else{
                return json_encode([
                    'success' => false,
                    'message' => 'Error: please try again'
                ]);
            }
        } catch (\Throwable $th) {
            return json_encode([
                'success' => false,
                'message' => 'Error: please try again'
            ]);
        }
    }
}
