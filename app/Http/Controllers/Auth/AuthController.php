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
            'email.required' => 'البريد الإلكتروني مطلوب!',
            'email.email' => 'تنسيق البريد الإلكتروني غير صالح!',
            'password.required' => 'كلمة المرور مطلوبة!'
        ]);

        if (!auth()->attempt($request->only(['email', 'password']), $request->has('remember'))) {
            return response(["البريد الالكتروني او كلمة المرور غير صحيحة"], 401);
        }
        $user=Auth::user();
        $token = $user->createToken('main', ['*'], now()->addDay())->plainTextToken;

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
            'password' => [
                'required',
                'min:6', // Ensure minimum length of 6 characters
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/', // Require at least one uppercase, one lowercase, and one number
            ],
            'phone'=>'required|numeric|unique:users'
        ],[
            'name.required' => 'حقل الاسم لا يمكن أن يكون فارغاً!',
            'email.required' => 'يرجى تقديم عنوان بريدك الإلكتروني!',
            'email.email' => 'يبدو أن عنوان البريد الإلكتروني غير صالح!',
            'email.unique' => 'هذا البريد الإلكتروني تم استخدامه بالفعل! يرجى استخدام آخر.',
            'password.required' => 'لا يمكن ترك حقل كلمة المرور فارغاً!',
            'password.min' => 'يجب أن تتكون كلمة المرور من ستة أحرف على الأقل!',
            'phone.required' => 'حقل رقم الهاتف لا يمكن أن يكون فارغاً!',
            'phone.numeric' => 'يبدو أن رقم الهاتف غير صالح!',
            'phone.unique' => 'رقم هاتفك مستخدم بالفعل! يرجى استخدام رقم هاتف اخر.',
            'password.regex' => 'يجب أن تحتوي كلمة المرور على حروف كبيرة وصغيرة ورقم واحد على الأقل!',
            
        ]);
        if ($validator->fails()) {
            return response([
                "message" => "Registration Failed",
                "errors" => $validator->errors()
            ], 422);
        }
      
      // Only persist validated fields so clients cannot set privileged columns such as `admin`.
      $data = $validator->validated();
      $user = User::create(array_merge($data, ['password' => bcrypt($data['password'])]));
      $token=$user->createToken('main', ['*'], now()->addDay())->plainTextToken;
      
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

