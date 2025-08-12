<?php

namespace App\Http\Controllers;
use App\Models\classes;

use Illuminate\Http\Request;

class ClassesController extends Controller
{
    public function classes()
    {
        return view('admin.classes');
    }
    public function store(Request $req)
    {    
         $req->validate(['name'=>'required']);
           $data=new classes();
           $data->name=$req->name;
           $data->save();
          return redirect()->route('class.create')->with('success','Class Add Successfully');
    }
    public function read(){
    $data['classes']=classes::get();
    return view('admin.classlist',$data);
    }
    public function delete($id)
    {
        $data=classes::find($id);
        $data->delete();
        return redirect()->route('class.read')->with('success','Class Delete Successfully');

    }
    public function update(Request $req)
    {
        $data=classes::find($req->id);
        $data->name=$req->name;
        $data->update();
        return redirect()->route('class.read')->with('success','Class Update Successfully');
    }
    public function edit($id)
    {
        $data['classes']=classes::find($id);
        return view('admin.class_edit',$data);
    }
}
