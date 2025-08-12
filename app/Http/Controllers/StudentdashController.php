<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\classes;
use App\Models\SubjectClass;
use App\Models\ClassRoutine;
use App\Models\notice;
use App\Models\fee_head;
use App\Models\feestructure;
use App\Models\Section;
use App\Models\AcademicYear;



class StudentdashController extends Controller
{
    public function loginStudent()
    {
        return view('student.student_login');
    }
    public function authenticateStudent(Request $req)
    {
        $req->validate(
            [
                'email'=>'required',
                'password'=>'required'
            ]);
            //  dd($req->all());
            if(Auth::guard('student')->attempt(['email'=>$req->email,'password'=>$req->password]))
            {
               
                return redirect()->route('student.index');
            }
            else
            {
                return redirect()->route('student.login')->with('error','Something went Wrong');
            }
    }
     public function logout()
    {
        Auth::guard('student')->logout();
        return redirect()->route('student.login')->with('success','Successfully Logout');
    } 


    public function dashboard()
    {
         $student = Auth::guard('student')->user(); // student login info

    $routines = ClassRoutine::where('class_id', $student->class_id)
                ->where('section_id', $student->section_id)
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
   

    $notices=notice::where('type','student')->orWhere('type','everyone')->latest()->get();
      

    return view('student.index', compact('routines', 'timeSlots','days','notices'));
      
    }



    public function passwordChange()
    {
        return view('student.passwordchange');
    }
    public function changepassword(Request $req)
    {
        $req->validate([
         'current_password'=>'required',
         'new_password'=>'required|min:6|confirmed',
        ]);
        $password=Auth::guard('student')->user();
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
        if(Auth::guard('student')->check())
         {
            $user=Auth::guard('student')->user()->load(['class_student', 'SectionName','academic_year']);
            return view('student.profile',compact('user'));
         }
       
        
    }
    public function fee()
    {     $fees=Auth::guard('student')->user();
         $fee=feestructure::with(['feeHead'])->where('classes_id', $fees->class_id )->get();
         return view('student.fee',compact('fee'));
    }
     
      public function edit($id)
    {
      $student=Student::find($id);
      $class_it=classes::all();
      $section_it=Section::all();
      $academic=AcademicYear::all();
      return view('student.profile_update',compact('student','class_it','academic','section_it'));

    }
    public function update(Request $req,$id)
    {
        $req->validate([
    'name'=>'required|string|max:255',
    'email'=>'required|email|unique:students,email,'.$id,
    'phone'=>'required|string|max:20',
    'dob'=>'required|date',
    'gender'=>'required|in:Male,Female,Other',
    'classes_id'=>'required|exists:classes,id',
    'section_id'=>'required|exists:_sections,id',
    'academicyears_id' => 'required|exists:academicyears,id',
     'address' => 'required|string',
    'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
  ]);
  $student_update=Student::find($id);
    $filename = $student_update->profile_photo;
    // Image update
    if ($req->hasFile('image')) {
     
        if ($student_update->profile_photo && file_exists(public_path('students/'.$student_update->profile_photo))) {
            unlink(public_path('students/'.$student_update->profile_photo));
        }

       
    if ($req->hasFile('image')) {
        $file = $req->file('image');
        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('students'), $filename); 
    }
    }
  $student_update->update(
    [
       'name'=>$req->name,
      'email'=>$req->email,
      'phone'=>$req->phone,
      'dob'=>$req->dob,
      'gender'=>$req->gender,
      'class_id'=>$req->classes_id,
      'section_id'=>$req->section_id,
      'academic_year_id'=>$req->academicyears_id,
      'address' => $req->address,
        'profile_photo' => $filename,
    ]);
  return redirect()->route('student.profile')->with('success','Student Update Successfully');
   
    }
     
}
