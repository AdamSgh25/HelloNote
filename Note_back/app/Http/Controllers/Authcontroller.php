<?php

namespace App\Http\Controllers;
use App\Models\Persone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Exceptions\JWTException;
use App\Services\EmailService;
class Authcontroller extends Controller
{
    public function register(Request $request){
        $validate= $request->validate([
            'fullname'=>'required|min:4',
            'email'=>'email|required',
            'pass'=>'required|min:6'
        ]);
        $per = Persone::create([
            'Fullname'=>$request->fullname,
            'email'=>$request->email,
            'password'=>Hash::make($request->pass)
        ]);
        if (!$per) {
            return response()->json(['msg'=>'error']);
        }
        return response()->json(['msg'=>'user created!!!']);
    }

    public function login(Request $request){
        $info=$request->only(['email','password']);
        $token=Auth()->attempt($info);
        if (!$token) {
            return response()->json([
                'error'=>'there is an error'
            ],401);
        }
        return $this->respondWithToken($token);
    }

    public function passback(Request $request,EmailService $emailService){
        $email=$request->email;
        $persone=Persone::where('email',$email)->first();
        if (!$persone) {
            return response()->json(['msg'=>'you need to signup!!!']);
        }
        $password=$emailService->sendemail($email);
        $persone->password=Hash::make($password);
        $persone->save();
        return response()->json(['msg'=>'your password have been updated ,check your email!!']);
    }

    public function logout(Request $request){
        try {
        $req=Auth::logout();
        return response()->json(['message' => 'Successfully logged out']);
        } catch(JWTException $e){
            return response()->json(['error' => 'Token is missing'], 401);
        }
    }

    public function me(Request $request){
        $data=Auth::user();
        return response()->json($data);
    }

    public function respondWithToken($token){
        $req=[
            'acces_token'=>$token,
            'token_type'=>'bearer',
            'expire_in'=>auth()->factory()->getTTL() * 60
        ];
        return response()->json($req);
    }

}
