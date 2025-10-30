<?php

namespace App\Http\Controllers\teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class LoginController extends Controller
{
    //
    public function index(){
        return view('teacher.login');
    }

    public function authenticate(Request $request){
        $validator=Validator::make($request->all(),[
            'email'=>'required|email',
            'password'=>'required'
        ]);
        if($validator->passes()){
            if(Auth::guard('teacher')->attempt(['email'=>$request->email,'password'=>$request->password])){
                if(Auth::guard('teacher')->user()->roll!='teacher'){
                    Auth::guard('teacher')->logout();
                    return redirect()->route('teacher.login')->with('error','You are not authorized to access this page');
                }
                return redirect()->route('teacher.dashboard');
            }
            else{
                return redirect()->route('teacher.login')->with('error','Either email or password is incorrect');
            }
        }
        else{
            return redirect()->route('teacher.login')->withErrors($validator)->withInput();
        }

    }

    public function logout()
    {
        Auth::guard('teacher')->logout();
        return redirect()->route('teacher.login');
    }
}
