<?php

namespace App\Http\Controllers;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use App\Mail\WelcomeTeacherMail;
use Illuminate\Support\Facades\Mail;
use App\Models\Teacher;
use App\Models\user;

use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function create()
    {
    
    return view('admin.teacher');
    }

  public function store(Request $req)
  {
  try{
 

    $req->validate([
        'name'=>'required|string|max:255',
        'email' => 'required|email|unique:teachers,email',
        'gender'=>'required|in:Male,Female,Other',
        'qualification'=>'required|string|max:255',
        'join'=>'required|date',
       
        'phone'=>'required|numeric|min:10',
       
        'address' => 'required|string',
        'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

   
    $filename = null;
    if ($req->hasFile('photo')) {
        $file = $req->file('photo');
        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('teachers'), $filename); 
    }
 
  

  // Generate random password
    $randomPassword = Str::random(8);

  
    Teacher::create([
        'name' => $req->name,
        'email' => $req->email,
        'phone' => $req->phone,
        'gender' => $req->gender,
        'address' => $req->address,
        'join_date' => $req->join,
        'photo' => $filename,
        'qualification'=>$req->qualification,
        'password' => Hash::make($randomPassword),
    ]);

 
  

    Mail::to($req->email)->send(new WelcomeTeacherMail($req->email, $randomPassword, $req->name));

    return redirect()->route('teacher.create')->with('success', 'Teacher added and login info sent successfully.');
    }
     catch (\Exception $e) {
       
        return back()->with('error', 'Something went wrong: ' . $e->getMessage());
    }
}
  public function show(Request $req)
    {
      

      $query=teacher::all();
      return view('admin.teacher_show',compact('query'));
     }

//

 public function edit($id)
    {
      $student=Student::find($id);
      $class_it=classes::all();
      $section_it=Section::all();
      $academic=AcademicYear::all();
      return view('admin.',compact('student','class_it','academic','section_it'));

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
  ]);
  $student_update=Student::find($id);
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
    ]);
  return redirect()->route('student.show')->with('success','Student Update Successfully');
   
    }
    public function delete($id)
    {
      $student_delete=Student::find($id);
      $student_delete->delete();
      return redirect()->route('student.show')->with('success','Student Delete Successfully');
    }

}
