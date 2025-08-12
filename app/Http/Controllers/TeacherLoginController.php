<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Teacher;
use App\Models\ClassRoutine;
use App\Models\notice;

class TeacherLoginController extends Controller
{
    public function loginTeacher()
    {
        return view('teacher.teacher_login');
    }
    public function authenticateTeacher(Request $req)
    {
        $req->validate(
            [
                'email'=>'required',
                'password'=>'required'
            ]);
            //  dd($req->all());
            if(Auth::guard('teacher')->attempt(['email'=>$req->email,'password'=>$req->password]))
            {
               
                return redirect()->route('teacher.index');
            }
            else
            {
                return redirect()->route('teacher.login')->with('error','Something went Wrong');
            }
    }

     public function dashboard()
    {
          $teacher = Auth::guard('teacher')->user();
        $routines = ClassRoutine::where('class_id', $teacher->class_id)
                ->where('section_id', $teacher->section_id)
                ->orderBy('day') //  sort by day
                ->orderBy('start_time') // sort by time
                ->get();

     $timeSlots = $routines->map(function($r) {
    return ['start' => $r->start_time, 'end' => $r->end_time];
    })->unique()->sortBy('start')->values()->all();

    
    $dayOrder = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

   $days = $routines->pluck('day')->unique()->sortBy(function ($day) use ($dayOrder) {
    return array_search($day, $dayOrder);
   })->values();
    $notices=notice::where('type','teacher')->orWhere('type','everyone')->latest()->get();
       


    return view('teacher.index', compact('routines', 'timeSlots','days','notices'));
    }

     public function logout()
    {
        Auth::guard('teacher')->logout();
        return redirect()->route('teacher.login')->with('success','Successfully Logout');
    } 
       public function passwordChange()
    {
        return view('teacher.passwordchange');
    }
      public function changepassword(Request $req)
    {
        $req->validate([
         'current_password'=>'required',
         'new_password'=>'required|min:6|confirmed',
        ]);
        $password=Auth::guard('teacher')->user();
        if(!hash::check($req->current_password,$password->password))
        {
              return back()->with('error', 'Current password does not match.');
        }
        $password->password=hash::make($req->new_password);
        $password->save();
        return back()->with('success', 'Password changed successfully.');

    }
      public function profile()
    {
        if(Auth::guard('teacher')->check())
         {
            $user=Auth::guard('teacher')->user();
            return view('teacher.profile',compact('user'));
         }
       
        
    }
}
