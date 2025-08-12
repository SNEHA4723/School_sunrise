<?php

namespace App\Http\Controllers;

use App\Models\fee_head;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class FeeHeadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function fee_head()
    {
        return view('admin.fee_head');
    }

    /**
     * Show the form for creating a new resource.
   


     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(['name'=>'required']);
        $data= new fee_head();
        $data->name=$request->name;
        $data->save();
        return redirect()->route('fee_head.create')->with('success','Fee Head Add Successfully');

    }

    /**
     * Display the specified resource.
     */
    public function read()
    {
        $data['fee']=fee_head::latest()->get();
        return view('admin.fee_head_list',$data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
       $data['fees']=fee_head::find($id);
       return view('admin.fee_head_edit',$data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $data=fee_head::find($request->id);
        $data->name=$request->name;
        $data->update();
        return redirect()->route('fee_head_list.read')->with('success','Fee Head Update Successfully');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $data=fee_head::find($id);
        $data->delete();
        return redirect()->route('fee_head_list.read')->with('success','Fee Head Deleted Successfully');


    }
}
