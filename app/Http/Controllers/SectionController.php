<?php

namespace App\Http\Controllers;
use App\Models\classes;
use App\Models\Section;


use Illuminate\Http\Request;

class SectionController extends Controller
{
    public function create()
    {
         $data['classes'] = Classes::all();
        return view('admin.section',$data);
    }
      public function store(Request $request)
    {
        
        $request->validate([
            'classes_id' => 'required|exists:classes,id',
            'section' => 'required|string',
            
        ]);
    
       
        Section::create([
            'class_id' => $request->classes_id,
            'name' => $request->section,
          
        ]);
    
        
        return redirect()->route('section.create')->with('success', 'Section  Add successfully.');
    }
     public function show()
    {
        $section=Section::with(['ClassName'])->get();
        return view('admin.section_list',compact('section'));
    }
        public function edit($id)
    {
        $section=Section::find($id);
        $class=classes::all();
        return view('admin.Section_edit',compact('section','class'));
    }
     public function update(Request $request,$id)
   {
    $request->validate([
        'classes_id' => 'required|exists:classes,id',
        'section' => 'required|string',
            
           
    ]);
    $section=Section::find($id);
    $section->update([
         'class_id' => $request->classes_id,
            'name' => $request->section,
            
          
    ]);
     return redirect()->route('section.show')->with('success',' Section Update Successfully');

   }
     public function delete($id)
   {
    $section=Section::find($id);
     $section->delete();
     return redirect()->route('section.show')->with('success',' Section Delete Successfully');
    
   }
}
