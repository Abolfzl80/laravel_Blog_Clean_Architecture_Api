<?php

namespace App\Services;

use App\Repositories\AuthRepository;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Auth;
use App\Jobs\WelcomeJob;
use App\Events\WelcomeToUserEvnet;

class AuthService
{
    protected $AuthRep;

    public function __construct(AuthRepository $AuthRep)
    {
        $this->AuthRep = $AuthRep;
    }

    public function Registeruser(array $user)
    {
        $user['password'] = Hash::make($user['password']);
        $newu = $this->AuthRep->create($user);
        event(new WelcomeToUserEvnet($user));
        dispatch(new WelcomeJob($newu));
        return $newu;
    }

    public function Loginuser(array $user)
    {
        if(!$token = JWTAuth::attempt($user)){
            throw new \Exception("Error invalid email, password");
        }

        return $token;
    }

    public function logoutUser($user)
    {
        $s = JWTAuth::invalidate(JWTAuth::getToken($user));
        return $s; 
    }

    public function profileUser($user)
    {
        $u = $this->AuthRep->profile($user);
        return $u; 
    }
}