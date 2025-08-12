<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\classes;
use App\Models\AcademicYear;
use App\Models\Student;
use App\Models\Section;
use App\Models\user;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use App\Mail\StudentLoginMail;
use Illuminate\Support\Facades\Mail; // also needed



class StudentController extends Controller
{
    public function create()
    {
        $classes=classes::all();
        $academicYears=AcademicYear::all();

      
        return view('admin.student',compact('classes','academicYears'));
    }
    ////
    public function store(Request $req)
{
  try{
 

    $req->validate([
        'name'=>'required|string|max:255',
        'email' => 'required|email|unique:students,email',
        'dob'=>'required|date',
        'gender'=>'required|in:Male,Female,Other',
        'classes_id'=>'required|exists:classes,id',
        'section_id'=>'required|exists:_sections,id',
        'roll'=>'required|numeric|min:4',
        'admission'=>'required|date',
        'guardian'=>'required|string|max:255',
        'guardianphone'=>'required|numeric|min:10',
        'academicyears_id' => 'required|exists:academicyears,id',
        'address' => 'required|string',
        'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

   
    $filename = null;
    if ($req->hasFile('photo')) {
        $file = $req->file('photo');
        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('students'), $filename); 
    }
 
  

  // Generate random password
    $randomPassword = Str::random(8);

  
    Student::create([
        'name' => $req->name,
        'email' => $req->email,
        'phone' => $req->phone,
        'dob' => $req->dob,
        'gender' => $req->gender,
        'class_id' => $req->classes_id,
        'academic_year_id' => $req->academicyears_id,
        'address' => $req->address,
        'section_id' => $req->section_id,
        'admission_date' => $req->admission,
        'guardian_name' => $req->guardian,
        'guardian_phone' => $req->guardianphone,
        'roll_number' => $req->roll,
        'profile_photo' => $filename,
        'password' => Hash::make($randomPassword),
    ]);

 
    User::create([
        'name' => $req->name,
        'email' => $req->email,
        'password' => Hash::make($randomPassword),
        'role' => 'student',
    ]);


    Mail::to($req->email)->send(new StudentLoginMail($req->email, $randomPassword, $req->name));

    return redirect()->route('student.create')->with('success', 'Student added and login info sent successfully.');
    }
     catch (\Exception $e) {
       
        return back()->with('error', 'Something went wrong: ' . $e->getMessage());
    }
}

    public function show(Request $req)
    {
      $class_filter=classes::all();
      $Academic_filter=AcademicYear::all();

      $query=Student::with(['class_student','academic_year']);
      //class filter
      if($req->filled('classes_id'))
      {
        $query->where('class_id',$req->classes_id);
      }
      //academic filter
       if($req->filled('academicyears_id'))
      {
        $query->where('academic_year_id',$req->academicyears_id);
      }

      //serach
      if($req->filled('search'))
      {
        $searched=$req->search;
        $query->where(function($q) use ($searched)
        {
           $q->where('name','like','%' . $searched . '%')
              ->orWhere('email','like','%' . $searched . '%')
              ->orWhere('phone','like','%' . $searched . '%');
        });

        
      }
      $student_filter= $query->get();
      return view('admin.student_show',compact('class_filter','student_filter','Academic_filter'));
    }
    public function edit($id)
    {
      $student=Student::find($id);
      $class_it=classes::all();
      $section_it=Section::all();
      $academic=AcademicYear::all();
      return view('admin.student_edit',compact('student','class_it','academic','section_it'));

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

    public function getSections($class_id)
     {
    $sections = Section::where('class_id', $class_id)->get();
    return response()->json($sections);
    }
}
