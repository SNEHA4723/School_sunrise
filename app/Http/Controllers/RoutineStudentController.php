<?php

namespace App\Http\Controllers;
use App\Models\Teacher;
use App\Models\classes;
use App\Models\SubjectClass;
use App\Models\ClassRoutine;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;

class RoutineStudentController extends Controller
{
    public function studentRoutine()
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


    return view('student.routine', compact('routines', 'timeSlots','days'));

   
}
public function teacherRoutine()
{
    $teacher = Auth::guard('teacher')->user();

    $routines = ClassRoutine::with('subject', 'teacher','class')
        ->where('teacher_id', $teacher->id)
        ->get();

    // Unique time slots (sorted)
    $timeSlots = $routines->map(function($r) {
        return ['start' => $r->start_time, 'end' => $r->end_time];
    })->unique()->sortBy('start')->values()->all();

    
    $dayOrder = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

   $days = $routines->pluck('day')->unique()->sortBy(function ($day) use ($dayOrder) {
    return array_search($day, $dayOrder);
   })->values();

    return view('teacher.routine', compact('routines', 'timeSlots','days'));
}
}
