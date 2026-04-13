<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(LoginRequest $request){
      $user = User::select(['id','email','password'])->where('email' , $request->email)->first();
      
      if( !$user ) {
        return response()->json([
         'success' => false,
         'message' => 'Istifadeci adi ve ya sifre sehvdir',
         'data' => []
        ], 400);
      }

      if( !Hash::check ( $request->password,$user->password ) ) {
       return response()->json([
         'success' => false,
         'message' => 'Istifadeci adi ve ya sifre sehvdir',
         'data' => []
        ], 400);
      }

      $token_key = sprintf("%s-token",date('Ymd'));
      $token = $user->createToken($token_key)->plainTextToken;

      return response()->json([
        'succes'=>true,
        'message'=>'Ugurlu',
        'data'=>[
          'token'=>sprintf("Bearer %s",$token)
        ]
      ],200);
    }


    public function logout()
    {

    }
}
