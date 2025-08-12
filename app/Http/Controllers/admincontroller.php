<?php

namespace App\Http\Controllers;
use App\Models\User; 
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;

class admincontroller extends Controller
{
    
    public function dashboard()
    {
        return view('admin.index');
    }

    public function login()
    {
        return view('admin.login');
    } 
    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.login')->with('success','Successfully Logout');
    } 
    
    public function authenticate(Request $req)
    {
        $req->validate(
            [
                'email'=>'required',
                'password'=>'required'
            ]);
            if(Auth::guard('admin')->attempt(['email'=>$req->email,'password'=>$req->password]))
            {
                if(Auth::guard('admin')->user()->role !='admin'){
                    Auth::guard('admin')->logout();
                    return redirect()->route('admin.login')->with('error','Unauthorised User .Access denied!');
                }
                return redirect()->route('admin.index');
            }
            else
            {
                return redirect()->route('admin.login')->with('error','Something went Wrong');
            }
    }
    public function register()
    {
        $user= new User();
        $user->name='Admin';
        $user->role='admin';
        $user->email='admin@gmail.com';
        $user->password = Hash::make('admin');
        $user->save();
        return redirect()->route('admin.login')->with('success','User Created successfully');
    }

    public function form()
    {
        return view('admin.form');
    }

    public function table()
    {
        return view('admin.table');
    }
    

}
