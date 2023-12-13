<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Listing;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use Illuminate\Support\Facades\View;
use App\Models\Seo_field;


class BusinessController extends Controller
{
    public function list_business(Request $request){
        $pagination = false;
        $seo_fields = Seo_field::where('page_title', 'home')->first();
        $countries = Country::get();
        $type = $request->query('type');
        $country = $request->query('country');
        $state = $request->query('state');
        $city = $request->query('city');
        $query = Listing::query();
        if ($type || $country || $state || $city) {
            if ($type){
                $query->where('type', $type);
                $seo_fields->meta_title = 'Find the best in class kidney stones '.$type.'.';
                $seo_fields->meta_description = 'Get the best medical help for kidneys. Helping people find the right '.$type.' for kidney stone treatment.';
            }

            if ($country) {
                $country_name = str_replace('-',' ',$country);
                $getCountry = Country::where('name', 'like', '%' . $country_name . '%')->first();
                if(!$getCountry){
                    $listings = [];
                    return view('web.list_business',compact('listings','countries','pagination','seo_fields'));
                }
                $query->where('country_id', $getCountry->id);

                if(!empty($type)){
                    $seo_fields->meta_title = 'Find the best in class kidney stones '.$type.' in '.ucwords(str_replace('-',' ',$country));
                    $seo_fields->meta_description = 'Get the best medical help for the kidney in '.ucwords(str_replace('-',' ',$country)).'. Helping people find the right '.$type.' for kidney stone treatment in '.ucwords(str_replace('-',' ',$country));
                }else{
                    $seo_fields->meta_title = 'Find the best in class kidney stones treatment in '.ucwords(str_replace('-',' ',$country));
                    $seo_fields->meta_description = 'Get the best medical help for the kidney in '.ucwords(str_replace('-',' ',$country)).'. Helping people find the right kidney stone treatment in '.ucwords(str_replace('-',' ',$country));
                }

                
                if ($state) {
                    $state_name = str_replace('-',' ',$state);
                    $getState = State::where('name', 'like', '%' . $state_name . '%')->where('country_id',$getCountry->id)->first();
                    if(!$getState){
                        $listings = [];
                        return view('web.list_business',compact('listings','countries','pagination','seo_fields'));
                    }
                    $query->where('state_id', $getState->id);

                    if(!empty($type)){
                        $seo_fields->meta_title = 'Find the best in class kidney stones '.$type.' in '.ucwords(str_replace('-',' ',$state)).' , '.ucwords(str_replace('-',' ',$country));
                        $seo_fields->meta_description = 'Get the best medical help for the kidney in '.ucwords(str_replace('-',' ',$state)).' , '.ucwords(str_replace('-',' ',$country)).'. Helping people find the right '.$type.' for kidney stone treatment in '.ucwords(str_replace('-',' ',$state)).' , '.ucwords(str_replace('-',' ',$country));
                    }else{
                        $seo_fields->meta_title = 'Find the best in class kidney stones treatment in '.ucwords(str_replace('-',' ',$state)).' , '.ucwords(str_replace('-',' ',$country));
                        $seo_fields->meta_description = 'Get the best medical help for the kidney in '.ucwords(str_replace('-',' ',$state)).' , '.ucwords(str_replace('-',' ',$country)).'. Helping people find the right kidney stone treatment in '.ucwords(str_replace('-',' ',$state)).' , '.ucwords(str_replace('-',' ',$country));
                    }

                    if ($city) {
                        $city_name = str_replace('-',' ',$city);
                        $getCity = City::where('name', 'like', '%' . $city_name . '%')->where('state_id',$getState->id)->first();
                        if(!$getCity){
                            $listings = [];
                            return view('web.list_business',compact('listings','countries','pagination','seo_fields'));
                        }
                        $query->where('city_id', $getCity->id);

                        if(!empty($type)){
                            $seo_fields->meta_title = 'Find the best in class kidney stones '.$type.' in '.ucwords(str_replace('-',' ',$city)).' , '.ucwords(str_replace('-',' ',$state)).' , '.ucwords(str_replace('-',' ',$country));
                            $seo_fields->meta_description = 'Get the best medical help for the kidney in '.ucwords(str_replace('-',' ',$city)).' , '.ucwords(str_replace('-',' ',$state)).' , '.ucwords(str_replace('-',' ',$country)).'. Helping people find the right '.$type.' for kidney stone treatment in '.ucwords(str_replace('-',' ',$city)).' , '.ucwords(str_replace('-',' ',$state)).' , '.ucwords(str_replace('-',' ',$country));
                        }else{
                            $seo_fields->meta_title = 'Find the best in class kidney stones treatment in '.ucwords(str_replace('-',' ',$city)).' , '.ucwords(str_replace('-',' ',$state)).' , '.ucwords(str_replace('-',' ',$country));
                            $seo_fields->meta_description = 'Get the best medical help for the kidney in '.ucwords(str_replace('-',' ',$city)).' , '.ucwords(str_replace('-',' ',$state)).' , '.ucwords(str_replace('-',' ',$country)).'. Helping people find the right kidney stone treatment in '.ucwords(str_replace('-',' ',$city)).' , '.ucwords(str_replace('-',' ',$state)).' , '.ucwords(str_replace('-',' ',$country));
                        }
                    }

                }
            }
            
            $listings = $query->where('status', 1)->paginate(16);
            $pagination = true;
        }else{
            $listings = Listing::where('status', 1)->paginate(16);
            $pagination = true;
        }
    
        return view('web.list_business',compact('listings','countries','pagination','seo_fields'));
    }

    public function business_detail($type, $slug){
        $listing = Listing::where('status',1)->where('type',$type)->where('slug',$slug)->with(['get_country','get_state','get_city'])->first();
        $type = $listing->type;
        $countryId = $listing->country_id;
        $stateId = $listing->state_id;
        $cityId = $listing->city_id;
        $recomended_listings = Listing::query()
            ->select('*')
            ->where('status',1)
            ->where(function ($query) use ($type, $countryId, $stateId, $cityId) {
                $query->where('type', $type)
                    ->where(function ($subQuery) use ($countryId, $stateId, $cityId) {
                        $subQuery->where('country_id', $countryId)
                            ->orWhere('state_id', $stateId)
                            ->orWhere('city_id', $cityId);
                    });
            })
            ->orWhere(function ($query) use ($countryId, $stateId, $cityId) {
                $query->where(function ($subQuery) use ($countryId, $stateId, $cityId) {
                    $subQuery->where('country_id', $countryId)
                        ->orWhere('state_id', $stateId)
                        ->orWhere('city_id', $cityId);
                });
            })
            ->orderByRaw('
                CASE
                    WHEN type = ? THEN 1  -- First condition: Type matches
                    ELSE 2               -- Second condition: Type does not match
                END
            ', [$type])
            ->take(12)
            ->get(); 
        if(!$listing){
            abort(404);
        }
        return view('web.business_detail', compact('listing','recomended_listings'));
    }

    public function list_business_search(Request $request){
        $validate = \Validator::make($request->all(), [
            'type' => 'required_without_all:country,state,city',
            'country' => 'required_without_all:type,state,city',
            'state' => 'required_without_all:type,country,city',
            'city' => 'required_without_all:type,country,state',
        ]);
        if ($validate->fails()) {
            return response()->json(["success" => false, 'message' => $validate->errors()->first()]);
        }
        try {
            $slug = [];
            $query = Listing::query();
            if ($request->has('type') && (!empty($request->type))) {
                $query->where('type', $request->input('type'));
            }
            
            if ($request->has('country') && (!empty($request->country))) {
                $query->where('country_id', $request->input('country'));
                $country = Country::where('id',$request->country)->first();
                $slug['country_slug'] = \Str::slug($country->name);
            }
            
            if ($request->has('state') && (!empty($request->state))) {
                $query->where('state_id', $request->input('state'));
                $state = State::where('id',$request->state)->first();
                $slug['state_slug'] = \Str::slug($state->name);
            }
            
            if ($request->has('city') && (!empty($request->city))) {
                $query->where('city_id', $request->input('city'));
                $city = City::where('id',$request->city)->first();
                $slug['city_slug'] = \Str::slug($city->name);
            }
            $listings = $query->get();
            $html = View::make('web.business_listing', compact('listings'))->render();
            return json_encode([
                'success' => true,
                'message' => 'Search performed successfully',
                'html' => $html,
                'slug' => $slug
            ]);
        } catch (\Throwable $th) {
            return response()->json(["success" => false, 'message' => 'Error: please try again later']);
        }
    }

    public function list_business_search_query(Request $request){
        $validate = \Validator::make($request->all(), [
            'search_query' => 'required',
        ]);
        if ($validate->fails()) {
            return response()->json(["success" => false, 'message' => $validate->errors()->first()]);
        }
        try {
            $query = $request->search_query;
            // Search by fullname , qualification , bio , description , total_experience , address , type
            $listings = Listing::where('fullname', 'like', '%'.$query.'%')
                    ->orWhere('firstname', 'like', '%'.$query.'%')
                    ->orWhere('middlename', 'like', '%'.$query.'%')
                    ->orWhere('lastname', 'like', '%'.$query.'%')
                    ->orWhere('qualification', 'like', '%'.$query.'%')
                    ->orWhere('bio', 'like', '%'.$query.'%')
                    ->orWhere('description', 'like', '%'.$query.'%')
                    ->orWhere('total_experience', 'like', '%'.$query.'%')
                    ->orWhere('address', 'like', '%'.$query.'%')
                    ->orWhere('type', 'like', '%'.$query.'%')
                    ->get();
            $html = View::make('web.business_listing', compact('listings'))->render();
            return json_encode([
                'success' => true,
                'message' => 'Search performed successfully',
                'html' => $html
            ]);
        } catch (\Throwable $th) {
            return response()->json(["success" => false, 'message' => 'Error: please try again later']);
        }
    }

    public function get_search_suggestions(Request $request){
        $query = $request->input('query');
        $suggestions = Listing::where('fullname', 'like', '%'.$query.'%')
            ->orWhere('firstname', 'like', '%'.$query.'%')
            ->orWhere('middlename', 'like', '%'.$query.'%')
            ->orWhere('lastname', 'like', '%'.$query.'%')
            ->take(10)
            ->get(['id', 'fullname', 'slug', 'type']);
        for ($i=0; $i < $suggestions->count(); $i++) { 
            $suggestions[$i]['redirect_link'] = route('web.business_detail',[$suggestions[$i]['type'],$suggestions[$i]['slug']]);
        }
        return response()->json($suggestions);
    }
}
