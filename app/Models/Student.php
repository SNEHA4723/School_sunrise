<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Student extends Authenticatable
{
      use Notifiable;
       protected $hidden = ['password'];
   protected $fillable=['name','email','phone','dob','class_id','academic_year_id','gender','address','guardian_phone',
'guardian_name','admission_date','roll_number','section_id','profile_photo','password'];

   public function class_student()
   {
    return $this->belongsto(Classes::class,'class_id');
   }
   public function academic_year()
   {
    return $this->belongsto(AcademicYear::class,'academic_year_id');
   }
   public function SectionName()
    {
     return $this->belongsTo(Section::class, 'section_id');
        
    }
}
