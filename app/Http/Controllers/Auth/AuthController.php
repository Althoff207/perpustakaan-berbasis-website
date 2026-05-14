<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(){
        // d
        return view('auth');
    }

    public function loginUser(Request $request){
        return $request->all();

        $credentials = $request->only('email', 'password');

        if(Auth::attempt($credentials)){
            $user = Auth::user();

            if($user->is_admin == 1){
                return redirect()->route('admin');
            }   else {
                return redirect()->route('user');
            }
        }

        return redirect()->with('error', __("Invalid credentials. Please try again."));
    }
}
