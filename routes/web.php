<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admincontroller;
use App\Http\Controllers\AcademicyearController;
use App\Http\Controllers\ClassesController;
use App\Http\Controllers\FeeHeadController;
use App\Http\Controllers\FeestructureController; 
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentdashController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\ClassRoutineController;
use App\Http\Controllers\RoutineStudentController;
use App\Http\Controllers\TeacherLoginController;
use App\Http\Controllers\NoticeController;





Route::get('/', function () {
    return view('index');
});
 

// Route::get('admin/dashboard',function()
// {return view('admin.dashboard');});

Route::group(['prefix'=>'admin'],function()
{

Route::group(['middleware'=>'admin.guest'],function()
{
    Route::get('login',[admincontroller::class,'login'])->name('admin.login');
    Route::get('register',[admincontroller::class,'register'])->name('admin.register');
    Route::post('login',[admincontroller::class,'authenticate'])->name('admin.authenticate');
});
Route::group(['middleware'=>'admin.auth'],function()
{  //academic year
    Route::get('/',[admincontroller::class,'dashboard'])->name('admin.index');
    Route::get('logout',[admincontroller::class,'logout'])->name('admin.logout'); 
    Route::get('form',[admincontroller::class,'form'])->name('admin.form');
    Route::get('table',[admincontroller::class,'table'])->name('admin.table');
    Route::get('academic_year/create',[AcademicyearController::class,'academic_year'])->name('academic_year.create');
    Route::post('academic_year/store', [AcademicyearController::class, 'store'])->name('academic_year.store');
    Route::get('academic_year/read', [AcademicyearController::class, 'read'])->name('academic_year.read');
    Route::get('academic_year/delete/{id}', [AcademicyearController::class, 'delete'])->name('academic_year.delete');
    Route::get('academic_year/edit/{id}', [AcademicyearController::class, 'edit'])->name('academic_year.edit');
    Route::post('academic_year/update', [AcademicyearController::class, 'update'])->name('academic_year.update');
   //academic class
   Route::get('class/create',[ClassesController::class,'classes'])->name('class.create');
   Route::post('class/store',[ClassesController::class,'store'])->name('class.store');
   Route::get('class/read', [ClassesController::class, 'read'])->name('class.read');
   Route::get('class/edit/{id}', [ClassesController::class, 'edit'])->name('class.edit');
   Route::post('class/update', [ClassesController::class, 'update'])->name('class.update');
   Route::get('class/delete/{id}', [ClassesController::class, 'delete'])->name('class.delete');
   //Fee Head
   Route::get('fee_head/create',[FeeHeadController::class,'fee_head'])->name('fee_head.create');
   Route::post('fee_head/store',[FeeHeadController::class,'store'])->name('fee_head.store');
   Route::get('fee_head/read',[FeeHeadController::class,'read'])->name('fee_head_list.read');
   Route::get('fee_head/edit/{id}',[FeeHeadController::class,'edit'])->name('fee_head.edit');
   Route::get('fee_head/delete/{id}',[FeeHeadController::class,'destroy'])->name('fee_head.delete');
   Route::post('fee_head/update',[FeeHeadController::class,'update'])->name('fee_head.update');
   //fee structure
  Route::get('feestructures/create', [FeestructureController::class, 'create'])->name('feestructures.create');
  Route::post('feestructures/store', [FeestructureController::class, 'store'])->name('feestructures.store');
  Route::get('feestructures/read',[FeestructureController::class,'show'])->name('feestructures.read');
  Route::get('feestructures/edit/{id}',[FeestructureController::class,'edit'])->name('feestructures.edit');
  Route::put('feestructures/update/{id}',[FeestructureController::class,'update'])->name('feestructures.update');
  Route::get('feestructures/delete/{id}',[FeestructureController::class,'delete'])->name('feestructures.delete');
  //student
  Route::get('student/create',[StudentController::class,'create'])->name('student.create');
  Route::post('student/store',[StudentController::class,'store'])->name('student.store');
  Route::get('student/read',[StudentController::class,'show'])->name('student.show');
  Route::get('student/edit/{id}',[StudentController::class,'edit'])->name('student.edit');
  Route::put('student/update/{id}',[StudentController::class,'update'])->name('student.update');
  Route::get('student/delete/{id}',[StudentController::class,'delete'])->name('student.delete');
  //section
  Route::get('section/create',[SectionController::class,'create'])->name('section.create');
  Route::post('section/store',[SectionController::class,'store'])->name('section.store');
  Route::get('section/read',[SectionController::class,'show'])->name('section.show');
  Route::get('section/edit/{id}',[SectionController::class,'edit'])->name('section.edit');
  Route::put('section/update/{id}',[SectionController::class,'update'])->name('section.update');
  Route::get('section/delete/{id}',[SectionController::class,'delete'])->name('section.delete');
  Route::get('/get-sections/{class_id}', [StudentController::class, 'getSections']);
  //teacher
  Route::get('teacher/create',[TeacherController::class,'create'])->name('teacher.create');
  Route::post('teacher/store',[TeacherController::class,'store'])->name('teacher.store');
  Route::get('teacher/read',[TeacherController::class,'show'])->name('teacher.show');
  Route::get('teacher/edit/{id}',[TeacherController::class,'edit'])->name('teacher.edit');
  Route::put('teacher/update/{id}',[TeacherController::class,'update'])->name('teacher.update');
  Route::get('teacher/delete/{id}',[TeacherController::class,'delete'])->name('teacher.delete');

  //class routine
Route::get('routine/create',[ClassRoutineController::class,'create'])->name('routine.create');
Route::post('routine/store',[ClassRoutineController::class,'store'])->name('routine.store');

//notice
Route::get('notices/create', [NoticeController::class, 'create'])->name('notice.create');
Route::post('notices/store', [NoticeController::class, 'store'])->name('notice.store');

  
});

});



//student Module
Route::group(['prefix'=>'student'],function()
{
Route::group(['middleware'=>'student.guest'],function()
{
Route::get('login', [StudentdashController::class, 'loginStudent'])->name('student.login');
Route::post('login',[StudentdashController::class,'authenticateStudent'])->name('student.authenticate');
});
Route::group(['middleware'=>'student.auth'],function()
{
 Route::get('/',[StudentdashController::class,'dashboard'])->name('student.index');
 Route::get('profile',[StudentdashController::class,'profile'])->name('student.profile');
 Route::get('logout',[StudentdashController::class,'logout'])->name('student.logout'); 
 Route::get('changepassword',[StudentdashController::class,'passwordChange'])->name('changepassword.student');
 Route::post('changepassword',[StudentdashController::class,'changepassword'])->name('change.password.student');
 //routine
 Route::get('routine',[RoutineStudentController::class,'studentRoutine'])->name('student.routine');
 //notice
 Route::get('notice',[NoticeController::class,'showStudent'])->name('student.notice');
 //fees
  Route::get('feestructure',[StudentdashController::class,'fee'])->name('student.fee');

  Route::get('profile-edit/{id}',[StudentdashController::class,'edit'])->name('studentprofile.edit');
  Route::put('profile-update/{id}',[StudentdashController::class,'update'])->name('studentprofile.update');
});
});




//Teacher Module
Route::prefix('teacher')->group(function () {

Route::middleware(['teacher.guest'])->group(function () {
Route::get('login', [TeacherLoginController::class, 'loginTeacher'])->name('teacher.login');
Route::post('login',[TeacherLoginController::class,'authenticateTeacher'])->name('teacher.authenticate'); 
});

Route::middleware(['teacher.auth'])->group(function () {
Route::get('/',[TeacherLoginController::class,'dashboard'])->name('teacher.index');
Route::get('logout',[TeacherLoginController::class,'logout'])->name('teacher.logout'); 
Route::get('changepassword',[TeacherLoginController::class,'passwordChange'])->name('changepassword.teacher');
Route::post('changepassword',[TeacherLoginController::class,'changepassword'])->name('change.password.teacher');
Route::get('profile',[TeacherLoginController::class,'profile'])->name('teacher.profile');
Route::get('notice',[NoticeController::class,'showTeacher'])->name('teacher.notice');
Route::get('routine',[RoutineStudentController::class,'teacherRoutine'])->name('teacher.routine');

});

});