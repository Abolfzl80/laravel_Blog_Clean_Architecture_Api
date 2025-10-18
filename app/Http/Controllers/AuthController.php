<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AuthService;
use App\Http\Requests\registerrequest;
use App\Http\Requests\loginrequest;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    protected $AuthSer;
    public function __construct(AuthService $AuthSer)
    {
        $this->AuthSer = $AuthSer;
    }

    public function register(registerrequest $request)
    {
        try{
            $user = $this->AuthSer->Registeruser($request->validated());

            $token = JWTAuth::fromUser($user);
    
            return response()->json([
                'user' => 'User Created Success',
                'token' => $token,
            ], 201);
        }catch(\Exception $e){
            return response()->json(['ERROR' => $e->getMessage()]);
        }
    }

    public function login(loginrequest $request)
    {
        try{
            $token = $this->AuthSer->Loginuser($request->validated());
            return response()->json([
                'token' => $token,
            ]);
        }catch(\Exception $e){
            return response()->json(['ERROR' => $e->getMessage()]);
        }

    }
}
