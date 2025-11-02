<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AuthService;
use App\Http\Requests\registerrequest;
use App\Http\Requests\loginrequest;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Http\Resources\ProfileResource;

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
            return response()->json(['ERROR' => "$e"]);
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

    public function logout(Request $request)
    {
        try{
            $user = $this->AuthSer->logoutUser($request->user());
            return response()->json(['message' => 'Successfully Logout!!']);
        }catch(\Exception $e){
            return response()->json(['ERROR' => $e->getMessage()]);
        } 
    }

    public function profile(Request $request)
    {
        $u = $this->AuthSer->profileUser($request->user()->id);
        return new ProfileResource($u);
    }
}
