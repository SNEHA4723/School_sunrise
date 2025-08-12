<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\notice;

class NoticeController extends Controller
{
    public function create()
    {
        return view('admin.notice');
    }
    public function store(Request $req )
    {
        try{
        $req->validate(
            [
            'title'=>'required',
            'description'=>'required',
            'type'=>'required'
            ]);
          notice::create(
            [
              'title'=>$req->title,
              'description'=>$req->description,
              'type'=>$req->type
            ]
             );
             return redirect()->route('notice.create')->with('success', 'Notice Added Successfully.');
            }
            catch(\Exception $e)
            {
                return back()->with('error', 'Something went wrong: ' . $e->getMessage());
            }
    }
    public function showStudent()
    {
        $notices=notice::where('type','student')->orWhere('type','everyone')->latest()->get();
        return view('student.notice',compact('notices'));
    }
      public function showTeacher()
    {
        $notices=notice::where('type','teacher')->orWhere('type','everyone')->latest()->get();
        return view('teacher.notice',compact('notices'));
    }
}
