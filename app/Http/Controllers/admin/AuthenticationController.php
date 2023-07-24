<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Service\Authentication;

class AuthenticationController extends Controller
{
    public function login_action(Request $request){
        // validation
        $validate = \Validator::make($request->all(), [
            'email' => 'required',
            'password' => 'required',
        ]);
        if ($validate->fails()) {
            return response()->json(["success" => false, 'message' => $validate->errors()->first()]);
        }
        $login_attempt = Authentication::login($request->email, $request->password);
        if ($login_attempt == true) {
            return json_encode([
                'success' => true,
                'message' => 'Login successful' 
            ]);
        }else if($login_attempt == false) {
            return json_encode([
                'success' => false,
                'message' => 'Invalid credentials , please try again'
            ]);
        }else{
            return json_encode([
                'success' => false,
                'message' => 'Error: Please try again'
            ]);
        }
    }

    public function logout(){
        $logout_attempt = Authentication::logout();
        if($logout_attempt){
            return redirect()->route('admin.login');
        }else{
            abort(404);
        }
    }
}
