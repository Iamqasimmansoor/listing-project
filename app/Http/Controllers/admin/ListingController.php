<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use App\Models\Listing;
use Illuminate\Support\Facades\DB;
use App\Service\FileHandler;
use Illuminate\Support\Facades\Storage;

class ListingController extends Controller
{
    public function create_listing_view(){
        $countries = Country::get();
        return view('admin.add_listing', compact('countries'));
    }

    public function create_listing_action(Request $request){
        $validate = \Validator::make($request->all(), [
            'full_name' => 'required|min:5',
            'qualification' => 'required',
            'experience' => 'required',
            'email' => 'required|email',
            'phone' => 'required|numeric',
            'address' => 'required',
            'bio' => 'required',
            'type' => 'required',
            'country_id' => 'required',
            'state_id' => 'required',
            'city_id' => 'required',
            'description' => 'required',
            'website' => 'required|url',
            'photo' => 'required|image|mimes:jpeg,png,jpg,webp',
        ],[
            'country_id.required' => 'Please select the country',
            'state_id.required' => 'Please select the state',
            'city_id.required' => 'Please select the city',
            'photo.mimes' => 'Only "jpeg / png / jpg / webp" photo is supported',
            'photo.image' => 'Only "jpeg / png / jpg / webp" photo is supported'
        ]);
        if ($validate->fails()) {
            return response()->json(["success" => false, 'message' => $validate->errors()->first()]);
        }
        try {
            DB::beginTransaction();
            if($request->hasFile('photo')){
                $photo = FileHandler::upload_files($request->photo, 'public/listings');
                $photo_path = 'storage/listings/'.$photo;
            }
            $save_listing = Listing::create([
                'fullname' => $request->full_name,
                'qualification' => $request->qualification,
                'total_experience' => $request->experience,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
                'bio' => $request->bio,
                'type' => $request->type,
                'country_id' => $request->country_id,
                'state_id' => $request->state_id,
                'city_id' => $request->city_id,
                'description' => $request->description,
                'photo' => $photo_path,
                'website' => $request->website
            ]);
            DB::commit();
            return json_encode([
                'success' => true,
                'message' => 'Listing added successfully'
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return json_encode([
                'success' => false,
                'message' => 'Error: please try again'
            ]);
        }
    }

    public function listings(){
        $listings = Listing::orderBy('id', 'desc')->get();
        return view('admin.listings', compact('listings'));
    }

    public function single_listing_view(Request $request){
        $data = Listing::where('id', $request->id)->first();
        $country = Country::where('id', $data->country_id)->first();
        $state = State::where('id', $data->state_id)->first();
        $city = City::where('id', $data->city_id)->first();
        $data->country_name = $country->name;
        $data->state_name = $state->name;
        $data->city_name = $city->name;
        return json_encode([
            'success' => true,
            'data' => $data
        ]);
    }

    public function edit_listing_view($id){
        $listing = Listing::where('id',$id)->with(['get_state','get_city'])->first();
        $countries = Country::get();
        return view('admin.edit_listing', compact('listing','countries'));
    }

    public function edit_listing_action(Request $request){
        $validate = \Validator::make($request->all(), [
            'full_name' => 'required|min:5',
            'qualification' => 'required',
            'experience' => 'required',
            'email' => 'required|email',
            'phone' => 'required|numeric',
            'address' => 'required',
            'bio' => 'required',
            'type' => 'required',
            'country_id' => 'required',
            'state_id' => 'required',
            'city_id' => 'required',
            'description' => 'required',
            'website' => 'required|url',
            'photo' => 'image|mimes:jpeg,png,jpg,webp',
            'status' => 'required'
        ],[
            'country_id.required' => 'Please select the country',
            'state_id.required' => 'Please select the state',
            'city_id.required' => 'Please select the city',
            'photo.image' => 'Only "jpeg / png / jpg / webp" photo is supported'
        ]);
        if ($validate->fails()) {
            return response()->json(["success" => false, 'message' => $validate->errors()->first()]);
        }
        try {
            $listing = Listing::where('id', $request->id)->first();
            DB::beginTransaction();
            if($request->hasFile('photo')){
                if (Storage::disk('public')->exists('listings/' . $listing->photo_name)) {
                    Storage::disk('public')->delete('listings/' . $listing->photo_name);
                } 
                $uploaded_photo = FileHandler::upload_files($request->photo, 'public/listings');
                $request->photo = 'storage/listings/'.$uploaded_photo;
            }else{
                $request->photo = $listing->photo;
            }
            $save_listing = Listing::where('id', $request->id)->update([
                'fullname' => $request->full_name,
                'qualification' => $request->qualification,
                'total_experience' => $request->experience,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
                'bio' => $request->bio,
                'type' => $request->type,
                'country_id' => $request->country_id,
                'state_id' => $request->state_id,
                'city_id' => $request->city_id,
                'description' => $request->description,
                'photo' => $request->photo,
                'website' => $request->website,
                'status' => $request->status
            ]);
            DB::commit();
            return json_encode([
                'success' => true,
                'message' => 'Listing edited successfully'
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return json_encode([
                'success' => false,
                'message' => 'Error: please try again'
            ]);
        }
    }

    public function delete_listing_action(Request $request){
        $listing = Listing::where('id', $request->listing_id)->first();
        if(!$listing){
            abort(404);
        }
        try {
            if (Storage::disk('public')->exists('listings/' . $listing->photo_name)) {
                Storage::disk('public')->delete('listings/' . $listing->photo_name);
            }
            $del_listing = $listing->delete();
            if($del_listing){
                return json_encode([
                    'success' => true,
                    'message' => 'Listing deleted successfully'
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
