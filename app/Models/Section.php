<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Section extends Model
{
      use HasFactory;
    protected $fillable=['name','class_id'];
    protected $table = '_sections';
    public function ClassName()
    {
     return $this->belongsTo(Classes::class, 'class_id');
        
    }
}
