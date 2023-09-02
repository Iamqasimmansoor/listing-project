<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Listing;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use Illuminate\Support\Facades\View;

class BusinessController extends Controller
{
    public function list_business(Request $request){
        $pagination = false;
        $countries = Country::get();
        $type = $request->query('type');
        $country = $request->query('country');
        $state = $request->query('state');
        $city = $request->query('city');
        $query = Listing::query();
        if ($type || $country || $state || $city) {
            if ($type){
                $query->where('type', $type);
            }

            if ($country) {
                $country_name = str_replace('-',' ',$country);
                $getCountry = Country::where('name', 'like', '%' . $country_name . '%')->first();
                if(!$getCountry){
                    $listings = [];
                    return view('web.list_business',compact('listings','countries','pagination'));
                }
                $query->where('country_id', $getCountry->id);

                
                if ($state) {
                    $state_name = str_replace('-',' ',$state);
                    $getState = State::where('name', 'like', '%' . $state_name . '%')->where('country_id',$getCountry->id)->first();
                    if(!$getState){
                        $listings = [];
                        return view('web.list_business',compact('listings','countries','pagination'));
                    }
                    $query->where('state_id', $getState->id);

                    if ($city) {
                        $city_name = str_replace('-',' ',$city);
                        $getCity = City::where('name', 'like', '%' . $city_name . '%')->where('state_id',$getState->id)->first();
                        if(!$getCity){
                            $listings = [];
                            return view('web.list_business',compact('listings','countries','pagination'));
                        }
                        $query->where('city_id', $getCity->id);
                    }

                }
            }
            
            $listings = $query->where('status', 1)->get();
        }else{
            $listings = Listing::where('status', 1)->paginate(8);
            $pagination = true;
        }
    
        return view('web.list_business',compact('listings','countries','pagination'));
    }

    public function business_detail($type, $slug){
        $listing = Listing::where('status',1)->where('type',$type)->where('slug',$slug)->with(['get_country','get_state','get_city'])->first();
        $recomended_listings = Listing::where('status',1)->where('id','!=',$listing->id)->where('type',$type)->orderBy('id','DESC')->take(4)->get();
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
            ->orWhere('qualification', 'like', '%'.$query.'%')
            ->orWhere('bio', 'like', '%'.$query.'%')
            ->orWhere('description', 'like', '%'.$query.'%')
            ->orWhere('total_experience', 'like', '%'.$query.'%')
            ->orWhere('address', 'like', '%'.$query.'%')
            ->orWhere('type', 'like', '%'.$query.'%')
            ->take(10)
            ->get(['id', 'fullname']);
        
        return response()->json($suggestions);
    }
}
