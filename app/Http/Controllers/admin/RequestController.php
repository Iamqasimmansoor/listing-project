<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Approve_listing_request;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use App\Models\Listing;
use App\Models\Edit_listing_request;
use App\Models\Delete_listing_request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Models\Message;

class RequestController extends Controller
{
    public function approve_requests_view(){
        $listings = Approve_listing_request::get();
        return view('admin.approve_requests', compact('listings'));
    }

    public function single_approve_listing_view(Request $request){
        $data = Approve_listing_request::where('id', $request->id)->first();
        $country = Country::where('id', $data->country_id)->first();
        $state = State::where('id', $data->state_id)->first();
        $city = City::where('id', $data->city_id)->first();
        $data->country_name = $country->name;
        $data->state_name = $state->name;
        $data->city_name = $city->name;
        if(empty($data->middlename)){
            $data->middlename = 'N/A';
        }
        if(empty($data->email)){
            $data->email = 'N/A';
        }
        if(empty($data->phone)){
            $data->phone = 'N/A';
        }
        if(empty($data->website)){
            $data->website = 'N/A';
        }
        return json_encode([
            'success' => true,
            'data' => $data
        ]);
    }

    public function delete_approve_listing_action(Request $request){
        $listing = Approve_listing_request::where('id', $request->listing_id)->first();
        if(!$listing){
            abort(404);
        }
        try {
            if($listing->status == 0){
                if (Storage::disk('public')->exists('listings/' . $listing->photo_name)) {
                    Storage::disk('public')->delete('listings/' . $listing->photo_name);
                }
            }
            $del_listing = $listing->delete();
            if($del_listing){
                return json_encode([
                    'success' => true,
                    'message' => 'Listing request deleted successfully'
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

    public function approve_listing_action(Request $request){
        $approve_listing = Approve_listing_request::where('id', $request->listing_id)->first();
        if(!$approve_listing){
            return json_encode([
                'success' => false,
                'message' => 'Error: please try again'
            ]);
        }
        try {
            DB::beginTransaction();
            $save_listing = Listing::create([
                'firstname' => $approve_listing->firstname,
                'middlename' => $approve_listing->middlename,
                'lastname' => $approve_listing->lastname,
                'fullname' => $approve_listing->fullname,
                'qualification' => $approve_listing->qualification,
                'total_experience' => $approve_listing->total_experience,
                'email' => $approve_listing->email,
                'phone' => $approve_listing->phone,
                'address' => $approve_listing->address,
                'bio' => $approve_listing->bio,
                'type' => $approve_listing->type,
                'country_id' => $approve_listing->country_id,
                'state_id' => $approve_listing->state_id,
                'city_id' => $approve_listing->city_id,
                'description' => $approve_listing->description,
                'photo' => $approve_listing->photo,
                'website' => $approve_listing->website,
                'facebook' => $approve_listing->facebook,
                'instagram' => $approve_listing->instagram,
                'twitter' => $approve_listing->twitter,
                'linkedIn' => $approve_listing->linkedIn,
                'maps_location_link' => $approve_listing->maps_location_link,
            ]);
            $set_status = Approve_listing_request::where('id', $request->listing_id)->update([
                'status' => true
            ]);
            DB::commit();
            return json_encode([
                'success' => true,
                'message' => 'Listing request approved successfully'
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return json_encode([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }

    public function edit_requests_view(){
        $requests = Edit_listing_request::with('get_listing')->orderBy('id','desc')->get();
        return view('admin.edit_requests', compact('requests'));
    }

    public function single_edit_request_view(Request $request){
        $data = Edit_listing_request::where('id', $request->id)->first();
        return json_encode([
            'success' => true,
            'data' => $data
        ]);
    }

    public function delete_edit_listing_request(Request $request){
        $request = Edit_listing_request::where('id', $request->listing_id)->first();
        if(!$request){
            abort(404);
        }
        try {
            $del_request = $request->delete();
            if($del_request){
                return json_encode([
                    'success' => true,
                    'message' => 'Edit listing request deleted successfully'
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

    public function delete_requests_view(){
        $requests = Delete_listing_request::with('get_listing')->get();
        return view('admin.delete_requests', compact('requests'));
    }

    public function single_delete_request_view(Request $request){
        $data = Delete_listing_request::where('id', $request->id)->first();
        return json_encode([
            'success' => true,
            'data' => $data
        ]);
    }

    public function delete_delete_listing_request(Request $request){
        $request = Delete_listing_request::where('id', $request->listing_id)->first();
        if(!$request){
            abort(404);
        }
        try {
            $del_request = $request->delete();
            if($del_request){
                return json_encode([
                    'success' => true,
                    'message' => 'Del listing request deleted successfully'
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

    public function delete_request_listing_request($id, $request_id){
        $data = Listing::where('id',$id)->with(['get_country','get_city','get_state'])->first();
        $requestId = $request_id;
        if(!$data){
            abort(404);
        }
        return view('admin.delete_request_listing', compact('data','requestId'));
    }

    public function delete_request_listing_request_action(Request $request){
        $listing = Listing::where('id', $request->listing_id)->first();
        $check_edit_listing = Edit_listing_request::where('listing_slug',$listing->slug)->get();
        $check_del_listing = Delete_listing_request::where('listing_slug',$listing->slug)->where('id','!=',$request->request_id)->get();
        if(!$listing){
            abort(404);
        }
        try {
            if (Storage::disk('public')->exists('listings/' . $listing->photo_name)) {
                Storage::disk('public')->delete('listings/' . $listing->photo_name);
            }
            $del_listing = $listing->delete();
            if($del_listing){
                $approve_request = Delete_listing_request::where('id', $request->request_id)->update([
                    'status' => 1
                ]);
                if(!empty($check_edit_listing) && $check_edit_listing->count() > 0){
                    foreach ($check_edit_listing as $value) {
                        $value->update([
                            'is_deleted' => 1
                        ]);
                    }
                }
                if(!empty($check_del_listing) && $check_del_listing->count() > 0){
                    foreach ($check_del_listing as $v) {
                        $v->update([
                            'status' => 1
                        ]);
                    }
                }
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

    public function messages(){
        $messages = Message::orderBy('id','DESC')->get();
        return view('admin.messages',compact('messages'));
    }

    public function delete_message(Request $request){
        try {
            $delMessage = Message::where('id',$request->message_id)->delete();
            if($delMessage){
                return json_encode([
                    'success' => true,
                    'message' => 'Message deleted successfully'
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

    public function single_message_view(Request $request){
        $data = Message::where('id',$request->id)->first();
        $data['message_created_at'] = \Carbon\Carbon::parse($data->created_at)->format('j F Y - g:ia');
        if(empty($data['phone'])){
            $data['phone'] = 'N/A';
        }
        if(empty($data['reason'])){
            $data['reason'] = 'N/A';
        }
        if(empty($data['listing_url'])){
            $data['listing_url'] = 'N/A';
        }
        return json_encode([
            'success' => true,
            'data' => $data
        ]);
    }
}
