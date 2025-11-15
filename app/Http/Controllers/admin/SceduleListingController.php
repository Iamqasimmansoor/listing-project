<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use App\Models\Queue_listing;
use Illuminate\Support\Facades\DB;
use App\Service\FileHandler;
use App\Models\Edit_listing_request;
use App\Models\System_setting;
use Illuminate\Support\Facades\Storage;
use League\Csv\Reader;

class SceduleListingController extends Controller
{
    public function create_listing_view(){
        $countries = Country::get();
        return view('admin.schedule_listings.add_listing', compact('countries'));
    }

    public function create_listing_action(Request $request){
        $validate = \Validator::make($request->all(), [
            'firstname' => 'required|min:3',
            'middlename' => 'nullable|min:3',
            'lastname' => 'nullable|min:3',
            'qualification' => 'required',
            'experience' => 'required',
            'email' => 'nullable|email',
            'phone' => 'nullable|regex:/^\+?[0-9 ()-]+$/',
            'address' => 'required',
            'bio' => 'nullable',
            'type' => 'required',
            'country_id' => 'required',
            'state_id' => 'required',
            'city_id' => 'required',
            'description' => 'required',
            'website' => 'nullable|url',
            'facebook' => 'nullable|url',
            'instagram' => 'nullable|url',
            'twitter' => 'nullable|url',
            'linkedIn' => 'nullable|url',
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
            if(empty($request->middlename) && !empty($request->lastname)){
                $fullname = str_replace(' ','',$request->firstname).' '.str_replace(' ','',$request->lastname);
            }elseif(empty($request->lastname) && !empty($request->middlename)){
                $fullname = str_replace(' ','',$request->firstname).' '.str_replace(' ','',$request->middlename);
            }elseif(!empty($request->lastname) && !empty($request->middlename)){
                $fullname = str_replace(' ','',$request->firstname).' '.str_replace(' ','',$request->middlename).' '.str_replace(' ','',$request->lastname);
            }else{
                $fullname = $request->firstname;
            }

            if($request->has('facebook') && !empty($request->facebook)){
                $facebook_url = $request->facebook;
            }else{
                $facebook_url = null;
            }

            if($request->has('instagram') && !empty($request->instagram)){
                $instagram_url = $request->instagram;
            }else{
                $instagram_url = null;
            }

            if($request->has('twitter') && !empty($request->twitter)){
                $twitter_url = $request->twitter;
            }else{
                $twitter_url = null;
            }

            if($request->has('linkedIn') && !empty($request->linkedIn)){
                $linkedIn_url = $request->linkedIn;
            }else{
                $linkedIn_url = null;
            }

            if($request->has('maps_location_link') && !empty($request->maps_location_link)){
                $maps_location_link = $request->maps_location_link;
            }else{
                $maps_location_link = null;
            }

            if($request->has('google_schema') && !empty($request->google_schema)){
                $google_schema = $request->google_schema;
            }else{
                $google_schema = null;
            }
            
            $save_listing = Queue_listing::create([
                'firstname' => $request->firstname,
                'middlename' => $request->middlename,
                'lastname' => $request->lastname,
                'fullname' => $fullname,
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
                'website' => $request->website,
                'facebook' => $facebook_url,
                'instagram' => $instagram_url,
                'twitter' => $twitter_url,
                'linkedIn' => $linkedIn_url,
                'maps_location_link' => $maps_location_link,
                'google_schema' => $google_schema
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
        $listings = Queue_listing::get();
        $execute_queue_records = System_setting::where('key', 'exec_queue_records')->first();
        return view('admin.schedule_listings.listings', compact('listings','execute_queue_records'));
    }

    public function single_listing_view(Request $request){
        $data = Queue_listing::where('id', $request->id)->first();
        $country = Country::where('id', $data->country_id)->first();
        $state = State::where('id', $data->state_id)->first();
        $city = City::where('id', $data->city_id)->first();
        $data->country_name = $country->name;
        $data->state_name = $state->name;
        $data->city_name = $city->name;
        if(empty($data->email)){
            $data->email = 'N/A';
        }
        if(empty($data->phone)){
            $data->phone = 'N/A';
        }
        if(empty($data->website)){
            $data->website = 'N/A';
        }
        if(empty($data->middlename)){
            $data->middlename = 'N/A';
        }
        if(empty($data->facebook)){
            $data->facebook = 'N/A';
        }
        if(empty($data->instagram)){
            $data->instagram = 'N/A';
        }
        if(empty($data->twitter)){
            $data->twitter = 'N/A';
        }
        if(empty($data->linkedIn)){
            $data->linkedIn = 'N/A';
        }
        return json_encode([
            'success' => true,
            'data' => $data
        ]);
    }

    public function edit_listing_view($id, $request_id = null){
        $request_data = null;
        if(!empty($request_id)){
            $request_data = Edit_listing_request::where('id', $request_id)->first();
        }
        $listing = Queue_listing::where('id',$id)->with(['get_state','get_city'])->first();
        $countries = Country::get();
        return view('admin.schedule_listings.edit_listing', compact('listing','countries','request_data'));
    }

    public function edit_listing_action(Request $request){
        $validate = \Validator::make($request->all(), [
            'firstname' => 'required|min:3',
            'middlename' => 'nullable|min:3',
            'lastname' => 'nullable|min:3',
            'qualification' => 'required',
            'experience' => 'required',
            'email' => 'nullable|email',
            'phone' => 'nullable|regex:/^\+?[0-9 ()-]+$/',
            'address' => 'required',
            'bio' => 'nullable',
            'type' => 'required',
            'country_id' => 'required',
            'state_id' => 'required',
            'city_id' => 'required',
            'description' => 'required',
            'website' => 'nullable|url',
            'facebook' => 'nullable|url',
            'instagram' => 'nullable|url',
            'twitter' => 'nullable|url',
            'linkedIn' => 'nullable|url',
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
            $listing = Queue_listing::where('id', $request->id)->first();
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
            if(isset($request->request_id) && !empty($request->request_id) && ($request->request_id !== "")){
                $status_update = Edit_listing_request::where('id', $request->request_id)->update([
                    'status' => 1
                ]);
            }
            if(empty($request->middlename) && !empty($request->lastname)){
                $fullname = str_replace(' ','',$request->firstname).' '.str_replace(' ','',$request->lastname);
            }elseif(empty($request->lastname) && !empty($request->middlename)){
                $fullname = str_replace(' ','',$request->firstname).' '.str_replace(' ','',$request->middlename);
            }elseif(!empty($request->lastname) && !empty($request->middlename)){
                $fullname = str_replace(' ','',$request->firstname).' '.str_replace(' ','',$request->middlename).' '.str_replace(' ','',$request->lastname);
            }else{
                $fullname = $request->firstname;
            }

            if($request->has('facebook') && !empty($request->facebook)){
                $facebook_url = $request->facebook;
            }else{
                $facebook_url = null;
            }

            if($request->has('instagram') && !empty($request->instagram)){
                $instagram_url = $request->instagram;
            }else{
                $instagram_url = null;
            }

            if($request->has('twitter') && !empty($request->twitter)){
                $twitter_url = $request->twitter;
            }else{
                $twitter_url = null;
            }

            if($request->has('linkedIn') && !empty($request->linkedIn)){
                $linkedIn_url = $request->linkedIn;
            }else{
                $linkedIn_url = null;
            }

            if($request->has('maps_location_link') && !empty($request->maps_location_link)){
                $maps_location_link = $request->maps_location_link;
            }else{
                $maps_location_link = null;
            }

            if($request->has('google_schema') && !empty($request->google_schema)){
                $google_schema = $request->google_schema;
            }else{
                $google_schema = null;
            }

            $save_listing = Queue_listing::where('id', $request->id)->update([
                'firstname' => $request->firstname,
                'middlename' => $request->middlename,
                'lastname' => $request->lastname,
                'fullname' => $fullname,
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
                'status' => $request->status,
                'facebook' => $facebook_url,
                'instagram' => $instagram_url,
                'twitter' => $twitter_url,
                'linkedIn' => $linkedIn_url,
                'maps_location_link' => $maps_location_link,
                'google_schema' => $google_schema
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
        $listing = Queue_listing::where('id', $request->listing_id)->first();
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

    public function import_listing(Request $request){
        $validate = \Validator::make($request->all(), [
            'file' => 'required|mimes:csv,txt,plain'
        ],[
            'file.mimes' => 'The file must be of type (.csv)'
        ]);
        if ($validate->fails()) {
            return response()->json(["success" => false, 'message' => $validate->errors()->first()]);
        }
        if($request->file->getClientOriginalExtension() != 'csv'){
            return response()->json(["success" => false, 'message' => 'The file must be of type (.csv)']);
        }
        try {
            ini_set('max_execution_time', 99999); // 5 minutes
            ini_set('memory_limit', '512M'); // 512MB
            DB::beginTransaction();
            $path = $request->file('file')->getRealPath();
            $csv = Reader::createFromPath($path, 'r');
            $csv->setHeaderOffset(0);
            foreach ($csv as $row){
                $row['description'] = mb_convert_encoding($row['description'], 'UTF-8');
                $row['address'] = mb_convert_encoding($row['address'], 'UTF-8');
                $row['bio'] = mb_convert_encoding($row['bio'], 'UTF-8');
                $row['phone'] = str_replace("\n","",$row['phone']);
                $validator = \Validator::make($row, [
                    'firstname' => 'required',
                    'middlename' => 'nullable',
                    'lastname' => 'nullable',
                    'qualification' => 'required',
                    'total_experience' => 'required',
                    'email' => 'nullable|email',
                    'phone' => 'nullable|regex:/^\+?[0-9 ()-]+$/',
                    'address' => 'required',
                    'bio' => 'nullable',
                    'type' => 'required|in:doctor,clinic,hospital',
                    'country' => 'required',
                    'state' => 'required',
                    'city' => 'required',
                    'description' => 'required',
                    'website' => 'nullable|url',
                    'facebook' => 'url',
                    'instagram' => 'url',
                    'twitter' => 'url',
                    'linkedIn' => 'url',
                    'photo' => 'required'
                ]);
                if ($validator->fails()) {
                    continue;
                }
                if(empty($row['middlename']) && !empty($row['lastname'])){
                    $fullname = str_replace(' ','',$row['firstname']).' '.str_replace(' ','',$row['lastname']);
                }elseif(empty($row['lastname']) && !empty($row['middlename'])){
                    $fullname = str_replace(' ','',$row['firstname']).' '.str_replace(' ','',$row['middlename']);
                }elseif(!empty($row['lastname']) && !empty($row['middlename'])){
                    $fullname = str_replace(' ','',$row['firstname']).' '.str_replace(' ','',$row['middlename']).' '.str_replace(' ','',$row['lastname']);
                }else{
                    $fullname = $row['firstname'];
                }
                $firstname = $row['firstname'];
                $middlename = $row['middlename'];
                $lastname = $row['lastname'];
                $email =  $row['email'];
                $phone =  $row['phone'];
                $qualification =  $row['qualification'];
                $bio =  $row['bio'];
                $description =  $row['description'];
                $total_experience =  $row['total_experience'];
                $address =  $row['address'];
                $website =  $row['website'];
                $type =  $row['type'];
                $countryName =  $row['country'];
                $stateName =  $row['state'];
                $cityName =  $row['city'];
                $photo =  $row['photo'];

                if(isset($row['facebook']) && !empty($row['facebook'])){
                    $facebook_url = $row['facebook'];
                }else{
                    $facebook_url = null;
                }
    
                if(isset($row['instagram']) && !empty($row['instagram'])){
                    $instagram_url = $request->instagram;
                }else{
                    $instagram_url = null;
                }
    
                if(isset($row['twitter']) && !empty($row['twitter'])){
                    $twitter_url = $request->twitter;
                }else{
                    $twitter_url = null;
                }
    
                if(isset($row['linkedIn']) && !empty($row['linkedIn'])){
                    $linkedIn_url = $request->linkedIn;
                }else{
                    $linkedIn_url = null;
                }
    
                if(isset($row['maps_location_link']) && !empty($row['maps_location_link'])){
                    $maps_location_link = $request->maps_location_link;
                }else{
                    $maps_location_link = null;
                }
    
                if(isset($row['google_schema']) && !empty($row['google_schema'])){
                    $google_schema = $request->google_schema;
                }else{
                    $google_schema = null;
                }
                
                // Searching values and assigning to variables
                $country = Country::where('name', $countryName)->first();
                $state = null;
                $city = null;
                if ($country) {
                    $state = $country->states()->where('name', $stateName)->first();
                    if ($state) {
                        $city = $state->cities()->where('name', $cityName)->first();
                    }
                }
                if (!$country || !$state || !$city) {
                    continue;
                }
                Queue_listing::create([
                    'firstname' => $firstname,
                    'lastname' => $lastname,
                    'middlename' => $middlename,
                    'fullname' => $fullname,
                    'email' => $email,
                    'phone' => $phone,
                    'qualification' => $qualification,
                    'bio' => $bio,
                    'description' => $description,
                    'total_experience' => $total_experience,
                    'address' => $address,
                    'website' => $website,
                    'type' => $type,
                    'country_id' => $country->id,
                    'state_id' => $state->id,
                    'city_id' => $city->id,
                    'photo' => $photo,
                    'facebook' => $facebook_url,
                    'instagram' => $instagram_url,
                    'twitter' => $twitter_url,
                    'linkedIn' => $linkedIn_url,
                    'maps_location_link' => $maps_location_link,
                    'google_schema' => $google_schema
                ]);
            }
            DB::commit();
            return json_encode([
                'success' => true,
                'message' => 'File imported successfully'
            ]);
        } catch (\Throwable $th) {
            DB::rollback();
            return json_encode([
                'success' => false,
                'message' => 'Error: please try again'
            ]);
        }
    }

    public function change_settings(Request $request){
        $validate = \Validator::make($request->all(), [
            'exec_records' => 'required|numeric'
        ]);
        if ($validate->fails()) {
            return response()->json(["success" => false, 'message' => $validate->errors()->first()]);
        }
        try {
            $get_setting_record = System_setting::where('key', 'exec_queue_records')->first();
            if(empty($get_setting_record)){
                return json_encode([
                    'success' => false,
                    'message' => 'Error: please try again'
                ]);
            }
            DB::beginTransaction();
            $get_setting_record->update([
                'value' => $request->exec_records
            ]);
            DB::commit();
            return json_encode([
                'success' => true,
                'message' => 'Settings changed successfully'
            ]);
        } catch (\Throwable $th) {
            DB::rollback();
            return json_encode([
                'success' => false,
                'message' => 'Error: please try again'
            ]);
        }
    }
}
