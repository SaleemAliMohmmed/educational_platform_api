<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public  function login(Request $request) {
        $this->validate($request, [
            'email' => 'required|email',
            'password' => 'required'
        ], [
            'email.required' => 'Email is required!',
            'email.email' => 'Invalid email format!',
            'password.required' => 'Password is required!'
        ]);

        if (!auth()->attempt($request->only(['email', 'password']), $request->has('remember'))) {
            return response(["email or password  is incorrect"], 401);
        }
        $user=Auth::user();
        $token = $user->createToken('main')->plainTextToken;

        return response([
            "message" => "Login Successful",
            "data" => [
                "user" => $user,
                "token" => $token
            ]
        ], 201);
    }
    public function register(Request $request){
        // Validate form fields
        $validator = Validator::make($request->all(), [
           'name'=>'required',
           'email'=>'required|email|unique:users',
           'password'=>'required|min:6|confirmed',
            'phone'=>'required|'
        ],[
          'name.required'=>'Name field  cannot be empty!',  
          'email.required'=>'Please provide your Email address!',
          'email.email'=>'It seems like an invalid E-mail address!',
          'email.unique'=>'This email has already been taken! Please use another one.',
          'password.required'=>'The password field can not be empty!',
          'password.min'=>'Your password must have at least six characters!',
          'password.confirmed'=>"Passwords don't match!"
        ]);
        // return $request;
      $user=User::create(array_merge($request->except('token'),['password'=>bcrypt($request->password)]));
      $token=$user->createToken('main')->plainTextToken;
      
      return response([
        "message"=>"Registration Successful",
        "data"=>[
          "user"=>$user,
          "token"=>$token
        ]
      ],201);
        
    }
    public function logout(Request $request)
    {
        $user=$request->user();
        $user->currentAccessToken()->delete();
        return response([ 
            "message"=>"Logged out successfully"
        ],200);
    }
    
    
}

