<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\feestructure;
use App\Models\classes;
use App\Models\fee_head;
use App\Models\AcademicYear;


class FeestructureController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
{
    $data['classes'] = Classes::all();
    $data['feeHeads'] = fee_head::all();
    $data['academicYears'] =AcademicYear::all();

    return view('admin.feestructure', $data);
}


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
        $request->validate([
            'classes_id' => 'required|exists:classes,id',
            'fee_heads_id' => 'required|exists:fee_heads,id',
            'academicyears_id' => 'required|exists:academicyears,id',
            'month' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'status' => 'required|in:Paid,Unpaid',
        ]);
    
       
        FeeStructure::create([
            'classes_id' => $request->classes_id,
            'fee_heads_id' => $request->fee_heads_id,
            'academicyears_id' => $request->academicyears_id,
            'month' => $request->month,
            'amount' => $request->amount,
            'status' => $request->status,
        ]);
    
        
        return redirect()->route('feestructures.create')->with('success', 'Fee structure Add successfully.');
    }
    
    /**
     * Display the specified resource.
     */
    public function show()
    {
        $feestructure=feestructure::with(['clas_it','feeHead','academicYear'])->get();
        return view('admin.feestructure_list',compact('feestructure'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $structure=feestructure::find($id);
        $fee_head=fee_head::all();
        $class=classes::all();
        $academic=AcademicYear::all();
        return view('admin.Feestructure_edit',compact('fee_head','academic','class','structure'));
    }
   public function update(Request $request,$id)
   {
    $request->validate([
        'classes_id' => 'required|exists:classes,id',
            'fee_heads_id' => 'required|exists:fee_heads,id',
            'academicyears_id' => 'required|exists:academicyears,id',
            'month' => 'required|string',
            'amount' => 'required|numeric|min:0',
           
    ]);
    $structure=feestructure::find($id);
    $structure->update([
         'classes_id' => $request->classes_id,
            'fee_heads_id' => $request->fee_heads_id,
            'academicyears_id' => $request->academicyears_id,
            'month' => $request->month,
            'amount' => $request->amount,
          
    ]);
     return redirect()->route('feestructures.read')->with('success','Update Successfully');

   }
   public function delete($id)
   {
    $fee_structure_delete=feestructure::find($id);
     $fee_structure_delete->delete();
     return redirect()->route('feestructures.read')->with('success','Delete Successfully');
    
   }

    /**
     * Update the specified resource in storage.
     */
   

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(feestructure $feestructure)
    {
        //
    }
}
