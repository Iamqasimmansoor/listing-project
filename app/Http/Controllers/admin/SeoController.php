<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Seo_field;
use Illuminate\Support\Facades\DB;

class SeoController extends Controller
{
    public function seo_fields_view(){
        $seo_fields = Seo_field::get();
        return view('admin.seo_fields', compact('seo_fields'));
    }

    public function edit_seo_fields_view($id){
        $seo_field = Seo_field::where('id', $id)->first();
        return view('admin.edit_seo_field', compact('seo_field'));
    }

    public function edit_seo_field_action(Request $request){
        $validate = \Validator::make($request->all(), [
            'meta_title' => 'required',
            'meta_description' => 'required',
            'meta_keywords' => 'required'
        ]);
        if ($validate->fails()) {
            return response()->json(["success" => false, 'message' => $validate->errors()->first()]);
        }
        try {
            DB::beginTransaction();
            $editFields = Seo_field::where('id', $request->id)->update([
                'meta_title' => $request->meta_title,
                'meta_description' => $request->meta_description,
                'meta_keywords' => $request->meta_keywords
            ]);
            DB::commit();
            return json_encode([
                'success' => true,
                'message' => 'Seo fields data added successfully'
            ]);
        } catch (\Throwable $th) {
            DB::rollback();
            return json_encode([
                'success' => true,
                'message' => 'Error, please try again later'
            ]);
        }
    }
}
