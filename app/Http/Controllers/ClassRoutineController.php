<?php

namespace App\Http\Controllers;
use App\Models\Teacher;
use App\Models\classes;
use App\Models\SubjectClass;
use App\Models\ClassRoutine;


use Illuminate\Http\Request;

class ClassRoutineController extends Controller
{
     public function create()
    {
    
       $classes=classes::all();
       $teachers=Teacher::all();
        $subjects=SubjectClass::all();
     
        return view('admin.routine',compact('classes','teachers','subjects'));
    }
     public function store(Request $request)
  {
  try{
 

    $request->validate([
        'classes_id'=>'required|exists:classes,id',
        'section_id'=>'required|exists:_sections,id',
        'subject_id'=>'required|exists:subject_classes,id',
        'teacher_id'=>'required|exists:teachers,id',
         'day'      => 'required|string',
        'start_time' => 'required|date_format:H:i',
        'end_time'   => 'required|date_format:H:i|after:start_time',
    ]);
      $teacherConflict = ClassRoutine::where('teacher_id', $request->teacher_id)
        ->where('day', $request->day)
        ->where(function($q) use ($request) {
            $q->whereBetween('start_time', [$request->start_time, $request->end_time])
              ->orWhereBetween('end_time', [$request->start_time, $request->end_time]);
        })->exists();

    if ($teacherConflict) {
        return back()->withErrors(['teacher_id' => 'This teacher already has a class during this time.'])->withInput();
    }

   
    $classConflict = ClassRoutine::where('class_id', $request->class_id)
        ->where('section_id', $request->section_id)
        ->where('day', $request->day)
        ->where(function($q) use ($request) {
            $q->whereBetween('start_time', [$request->start_time, $request->end_time])
              ->orWhereBetween('end_time', [$request->start_time, $request->end_time]);
        })->exists();

    if ($classConflict) {
        return back()->withErrors(['class_id' => 'This class-section already has another subject during this time.'])->withInput();
    }
         ClassRoutine::create([
        'class_id' => $request->classes_id,
        'section_id' => $request->section_id,
        'subject_id' => $request->subject_id,
        'teacher_id' => $request->teacher_id,
         'day'=>$request->day,
        'start_time' => $request->start_time,
        'end_time' => $request->end_time,
     
    ]);
    return redirect()->route('routine.create')->with('success', 'Routine added successfully.');
    

    }
     catch (\Exception $e) {
       
        return back()->with('error', 'Something went wrong: ' . $e->getMessage());
    }
   }

}
