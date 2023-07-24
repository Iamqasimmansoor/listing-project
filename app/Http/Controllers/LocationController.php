<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\State;
use App\Models\City;

class LocationController extends Controller
{
    public function get_states(Request $request){
        try {
            $data = State::where('country_id',$request->country_id)->get();
            if($data->count() == 0){
                return json_encode([
                    'success' => false
                ]);
            }
            return json_encode([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Throwable $th) {
            return json_encode([
                'success' => false
            ]);
        }
    }

    public function get_cities(Request $request){
        try {
            $data = City::where('state_id',$request->state_id)->get();
            if($data->count() == 0){
                return json_encode([
                    'success' => false
                ]);
            }
            return json_encode([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Throwable $th) {
            return json_encode([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }
}
