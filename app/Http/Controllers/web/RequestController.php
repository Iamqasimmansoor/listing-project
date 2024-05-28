<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use App\Models\Listing;
use App\Models\Blog;
use Illuminate\Support\Facades\DB;
use App\Service\FileHandler;
use App\Models\Approve_listing_request;
use App\Models\Delete_listing_request;
use App\Models\Edit_listing_request;
use App\Models\Message;
use App\Models\Seo_field;
use Illuminate\Validation\Rule;

class RequestController extends Controller
{
    public function add_business_view(){
        $countries = Country::get();
        $seo_fields = Seo_field::where('page_title', 'add-business')->first();
        return view('web.add_business', compact('countries','seo_fields'));
    }

    public function add_business_action(Request $request){
        $validate = \Validator::make($request->all(), [
            'firstname' => 'required|min:3',
            'middlename' => 'nullable|min:3',
            'lastname' => 'required|min:3',
            'qualification' => 'required',
            'experience' => 'required',
            'email' => 'nullable|email',
            'phone' => 'nullable|regex:/^\+?[0-9 ()-]+$/',
            'address' => 'required',
            'bio' => 'required',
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
            $checkRequestIfExist = Approve_listing_request::where('firstname', 'LIKE', '%'.$request->firstname.'%')
            ->where('middlename', 'LIKE', '%'.$request->middlename.'%')
            ->where('lastname', 'LIKE', '%'.$request->lastname.'%')
            ->where('phone',$request->phone)
            ->where('website',$request->website)
            ->count();
            if($checkRequestIfExist > 0){
                return response()->json(["success" => false, 'message' => 'You have already submitted a request']);
            }

            $checkListingIfExist = Listing::where('firstname', $request->firstname)
            ->where('middlename', $request->middlename)
            ->where('lastname', $request->lastname)
            ->where('phone',$request->phone)
            ->where('website',$request->website)
            ->count();
            if($checkListingIfExist > 0){
                return response()->json(["success" => false, 'message' => 'Listing is already present on website']);
            }

            DB::beginTransaction();
            $checkCountry = Country::where('id',$request->country_id)->first();
            if(!$checkCountry){
                return json_encode([
                    'success' => false,
                    'message' => 'Invalid country selected'
                ]);
            }
            $checkState = State::where('id',$request->state_id)->first();
            if(!$checkState){
                return json_encode([
                    'success' => false,
                    'message' => 'Invalid state selected'
                ]);
            }
            $checkCity = City::where('id',$request->city_id)->first();
            if(!$checkCity){
                return json_encode([
                    'success' => false,
                    'message' => 'Invalid city selected'
                ]);
            }
            if($request->type !== 'doctor' && $request->type !== 'clinic' && $request->type !== 'hospital'){
                return json_encode([
                    'success' => false,
                    'message' => 'Invalid type selected'
                ]);
            }
            if($request->hasFile('photo')){
                $photo = FileHandler::upload_files($request->photo, 'public/listings');
                $photo_path = 'storage/listings/'.$photo;
            }
            if(!empty($request->middlename)){
                $fullname = str_replace(' ','',$request->firstname).' '.str_replace(' ','',$request->middlename).' '.str_replace(' ','',$request->lastname);
            }else{
                $fullname = str_replace(' ','',$request->firstname).' '.str_replace(' ','',$request->lastname);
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
            
            $save_approve_listing = Approve_listing_request::create([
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
                'maps_location_link' => $maps_location_link
            ]);
            DB::commit();
            return json_encode([
                'success' => true,
                'message' => 'Request submitted successfully'
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return json_encode([
                'success' => false,
                'message' => 'Error: please try again'
            ]);
        }
    }

    public function del_business_view(){
        $seo_fields = Seo_field::where('page_title', 'delete-business')->first();
        return view('web.del_business', compact('seo_fields'));
    }

    public function del_business_action(Request $request){
        $validate = \Validator::make($request->all(), [
            'name' => 'required|min:3',
            'email' => 'required|email',
            'phone' => 'required|regex:/^\+?[0-9 ()-]+$/',
            'role' => 'required|in:self,assistant',
            'reason' => 'required',
            'url' => 'required|url'
        ]);
        if ($validate->fails()) {
            return response()->json(["success" => false, 'message' => $validate->errors()->first()]);
        }
        try {
            DB::beginTransaction();
            $desiredBaseUrl = url('');
            $enteredUrl = $request->url;
            $parsedUrl = parse_url($enteredUrl);
            if (!isset($parsedUrl['host']) || $parsedUrl['host'] !== parse_url($desiredBaseUrl, PHP_URL_HOST) || !isset($parsedUrl['path']) || !preg_match('/^\/(doctor|clinic|hospital)\/[a-z0-9\-]+$/i', $parsedUrl['path'])){
                return json_encode([
                    'success' => false,
                    'message' => 'Please enter a valid url'
                ]);
            }
            $parameters = explode('/',$parsedUrl['path']);
            $type = $parameters[1];
            $slug = $parameters[2];
            $checkListing = Listing::where('type',$type)->where('slug',$slug)->first();
            if(!$checkListing){
                return json_encode([
                    'success' => false,
                    'message' => 'Please enter a valid url'
                ]);
            }
            $saveRequest = Delete_listing_request::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'role' => $request->role,
                'reason' => $request->reason,
                'url' => $request->url,
                'listing_slug' => $slug
            ]);
            DB::commit();
            return json_encode([
                'success' => true,
                'message' => 'Request submitted successfully'
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return json_encode([
                'success' => false,
                'message' => 'Error: please try again'
            ]);
        }
    }

    public function edit_business_view(){
        $seo_fields = Seo_field::where('page_title', 'edit-business')->first();
        return view('web.edit_business', compact('seo_fields'));
    }

    public function edit_business_action(Request $request){
        $validate = \Validator::make($request->all(), [
            'name' => 'required|min:3',
            'email' => 'required|email',
            'phone' => 'required|regex:/^\+?[0-9 ()-]+$/',
            'role' => 'required|in:self,assistant',
            'url' => 'required|url',
            'fields.*' => 'required',
            'values.*' => 'required'
        ],[
            'fields.*.required' => 'Please make sure fields are selected',
            'values.*.required' => 'Please make sure all values are given'
        ]);
        if ($validate->fails()) {
            return response()->json(["success" => false, 'message' => $validate->errors()->first()]);
        }
        try {
            DB::beginTransaction();
            $desiredBaseUrl = url('');
            $enteredUrl = $request->url;
            $parsedUrl = parse_url($enteredUrl);
            if (!isset($parsedUrl['host']) || $parsedUrl['host'] !== parse_url($desiredBaseUrl, PHP_URL_HOST) || !isset($parsedUrl['path']) || !preg_match('/^\/(doctor|clinic|hospital)\/[a-z0-9\-]+$/i', $parsedUrl['path'])){
                return json_encode([
                    'success' => false,
                    'message' => 'Please enter a valid url'
                ]);
            }
            $parameters = explode('/',$parsedUrl['path']);
            $type = $parameters[1];
            $slug = $parameters[2];
            $checkListing = Listing::where('type',$type)->where('slug',$slug)->first();
            if(!$checkListing){
                return json_encode([
                    'success' => false,
                    'message' => 'Please enter a valid url'
                ]);
            }
            $description = [];
            for ($i=0; $i < count($request->fields); $i++) { 
                $description[$request->fields[$i]] = $request->values[$i];
            }
            $description = json_encode($description);
            $saveRequest = Edit_listing_request::create([
                'name' => $request->name,
                'phone' => $request->phone,
                'email' => $request->email,
                'url' => $request->url,
                'description' => $description,
                'role' => $request->role,
                'listing_slug' => $slug
            ]);
            DB::commit();
            return json_encode([
                'success' => true,
                'message' => 'Request submitted successfully'
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return json_encode([
                'success' => false,
                'message' => "Error: please try again"
            ]);
        }
    }

    public function send_message(Request $request){
        $validate = \Validator::make($request->all(), [
            'name' => 'required|min:3',
            'email' => 'required|email',
            'message' => 'required',
            'listing_url' => 'nullable|url',
            'phone' => 'nullable|regex:/^\+?[0-9 ()-]+$/',
            'reason' => ['nullable',Rule::in(['Listing Enquiry', 'Sponsored Enquiry'])],
            'captcha_enter' => 'required',
            'captcha' => 'required'
        ],[
            'captcha.required' => 'Something went wrong, please try again',
            'captcha_enter.required' => 'Captcha field is required'
        ]);
        if ($validate->fails()) {
            return response()->json(["success" => false, 'message' => $validate->errors()->first()]);
        }
        try {
            if($request->captcha_enter != $request->captcha){
                return json_encode([
                    'success' => false,
                    'message' => "Invalid Captcha Code, Please try again"
                ]);
            }
            $data = [];
            DB::beginTransaction();
            $data['name'] = $request->name;
            $data['email'] = $request->email;
            $data['message'] = $request->message;
            if(!empty($request->listing_url)){
                $data['listing_url'] = $request->listing_url;
            }
            if(!empty($request->phone)){
                $data['phone'] = $request->phone;
            }
            if(!empty($request->reason)){
                $data['reason'] = $request->reason;
            }
            $sendMessage = Message::create($data);
            DB::commit();
            return json_encode([
                'success' => true,
                'message' => "Your message is sent succesfully, our team member will reply you soon!"
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return json_encode([
                'success' => false,
                'message' => "Error: please try again"
            ]);
        }
    }

    public function about(){
        $seo_fields = Seo_field::where('page_title', 'about')->first();
        return view('web.about', compact('seo_fields'));
    }

    public function contact(){
        $seo_fields = Seo_field::where('page_title', 'contact')->first();
        return view('web.contact', compact('seo_fields'));
    }

    public function faq(){
        $seo_fields = Seo_field::where('page_title', 'faq')->first();
        return view('web.faq', compact('seo_fields'));
    }

    public function privacy_policy(){
        $seo_fields = Seo_field::where('page_title', 'privacy-policy')->first();
        return view('web.privacy_policy', compact('seo_fields'));
    }

    public function terms_conditions(){
        $seo_fields = Seo_field::where('page_title', 'terms-conditions')->first();
        return view('web.terms_conditions', compact('seo_fields'));
    }

    public function sitemap(){
        $url = [];
        array_push($url, route('web.list_business'));

        $listings = Listing::where('status', 1)->get();
        if(!empty($listings)){
            foreach ($listings as $value) {
                array_push($url, route('web.business_detail',[$value->type, $value->slug]));
            }
        }

        array_push($url, route('web.add_business_request'));
        array_push($url, route('web.del_business_request'));
        array_push($url, route('web.edit_business_request'));
        array_push($url, route('web.faq'));
        array_push($url, route('web.about'));
        array_push($url, route('web.privacy_policy'));
        array_push($url, route('web.terms_conditions'));
        array_push($url, route('web.contact'));
        array_push($url, route('web.blogs'));

        $blogs = Blog::where('status', 1)->get();
        if(!empty($blogs)){
            foreach ($blogs as $blog) {
                array_push($url, route('web.blog_info',$blog->slug));
            }
        }

        return response()->view('web.sitemap', compact('url'))->header('Content-Type', 'application/xml');
    }
}
