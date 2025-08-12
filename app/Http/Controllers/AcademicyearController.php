<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\AcademicYear; 

class AcademicyearController extends Controller
{
    public function academic_year(){
      return view('admin.academic_year');
    }
    public function store(Request $request)
    {
        $request->validate(['name'=>'required']);
         // Debugging: Check if the data is received
         $data=new Academicyear();
         $data->name= $request->name;
         $data->save();
         return redirect()->route('academic_year.create')->with('success','Academic Year Add Successfully');
    }
    public function read()
    {
      $data['academic_year']=Academicyear::get();
      return view('admin.academic_year_list',$data);
    }
    public function delete($id)
    {
    $data=Academicyear::find($id);
    $data->delete();
    return redirect()->route('academic_year.read')->with('success','Academic Year Delete Successfully');
    }
    public function edit($id)
    {
      $data['academic_years']=Academicyear::find($id);
      return view('admin.academic_edit',$data);
    }
    public function update(Request $request)
    {
      $data=Academicyear::find($request->id);
      $data->name=$request->name;
      $data->update();
      return redirect()->route('academic_year.read')->with('success','Academic Year Update Successfully');
    }
}
