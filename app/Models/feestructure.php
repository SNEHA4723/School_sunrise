<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class feestructure extends Model
{
    use HasFactory;
    protected $fillable = ['classes_id', 'fee_heads_id', 'academicyears_id', 'month', 'amount', 'status'];

    // Define relationships
   

    public function feeHead()
    {
        return $this->belongsTo(fee_head::class, 'fee_heads_id');
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class, 'academicyears_id');
    }
    public function clas_it()
    {
        return $this->belongsTo(Classes::class, 'classes_id');
    }
}
