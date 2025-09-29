<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // تسجيل عضو جديد
    public function register(Request $request){
        $request->validate([
            'name'=>'required|string',
            'email'=>'required|email|unique:members,email',
            'password'=>'required|min:6'
        ]);

        $member = Member::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password)
        ]);

        $token = $member->createToken('api-token')->plainTextToken;
        return response()->json(['member'=>$member,'token'=>$token]);
    }

    // تسجيل الدخول
    public function login(Request $request){
        $member = Member::where('email',$request->email)->first();
        if(!$member || !Hash::check($request->password,$member->password)){
            return response()->json(['error'=>'Invalid credentials'],401);
        }

        $token = $member->createToken('api-token')->plainTextToken;
        return response()->json(['member'=>$member,'token'=>$token]);
    }
}
