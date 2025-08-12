 @extends('student.layout')
 @section('content')
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Profile</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{route('student.index')}}">Home</a></li>
              <li class="breadcrumb-item active">Student Profile</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container ">
        <div class="row d-flex align-item-center justify-content-center">
      
          <!-- /.col -->
          <div class="col-md-9 ">
            <div class="card">
              <div class="card-header p-2">
                <ul class="nav nav-pills">
                  <li class="nav-item"><a class="nav-link active" href="#activity" data-toggle="tab">STUDENT PROFILE</a></li>
               
               <li class="nav-item"><a class="nav-link" href="{{route('studentprofile.edit',$user->id)}}" >UPDATE PROFILE</a></li>
                </ul>
              </div><!-- /.card-header -->
              <div class="card-body">
                <div class="tab-content">
                  <div class="active tab-pane" id="activity">
                    <div class="row">
                      <div class="col-md-3  d-flex align-item-center justify-content-center mt-5">
                          <div class="user-block ">
                        <img class=" img-bordered-sm " src="{{ asset('students/'.$user->profile_photo)}}" alt="  {{$user->name}} " style="width: 100px; height: 100px;"><br>
                         
                         <h5 class="font-weight-bold text-center">{{$user->name}}</h5>
                          
                       
                       
                       </div>
                    </div>
                      
                    <!-- Post -->
                   
                    <!-- /.post -->
                    <div class="col-md-9">
                      <form class="form-horizontal">
                    <div class="form-group row border-bottom">
                           <label for="inputEmail" class="col-sm-2 col-form-label">Name:</label>
                         <div class="col-sm-4 col-form-label ">
                          <p>  {{$user->name}} </p>
                        </div>
                        <label for="inputEmail" class="col-sm-2 col-form-label">Roll No:</label>
                        <div class="col-sm-4 col-form-label">
                          <p>  {{$user->roll_number}} </p>
                        </div>
                        
                      </div>
                       <div class="form-group row border-bottom">
                           <label for="inputEmail" class="col-sm-2 col-form-label">Email:</label>
                         <div class="col-sm-4 col-form-label">
                          <p>  {{$user->email}} </p>
                        </div>
                        <label for="inputEmail" class="col-sm-2 col-form-label">Phone No:</label>
                        <div class="col-sm-4 col-form-label">
                          <p>  {{$user->phone}} </p>
                        </div>
                        
                      </div>
                     
                     
                       
                        <div class="form-group row border-bottom">
                           <label for="inputEmail" class="col-sm-2 col-form-label">Class:</label>
                         <div class="col-sm-4 col-form-label">
                          <p>  {{$user->class_student->name}} </p>
                        </div>
                        <label for="inputEmail" class="col-sm-2 col-form-label">Section:</label>
                        <div class="col-sm-4 col-form-label">
                          <p>  {{$user->SectionName->name}} </p>
                        </div>
                        
                      </div>
                       <div class="form-group row border-bottom">
                           <label for="inputEmail" class="col-sm-2 col-form-label">DOB:</label>
                         <div class="col-sm-4 col-form-label">
                          <p>  {{$user->dob}} </p>
                        </div>
                        <label for="inputEmail" class="col-sm-2 col-form-label">Gender:</label>
                        <div class="col-sm-4 col-form-label">
                          <p>  {{$user->gender}} </p>
                        </div>
                        
                      </div>
                       <div class="form-group row border-bottom">
                           <label for="inputEmail" class="col-sm-2 col-form-label">Academic Year:</label>
                         <div class="col-sm-4 col-form-label">
                          <p>  {{$user->academic_year->name}} </p>
                        </div>
                        <label for="inputEmail" class="col-sm-2 col-form-label">Addmission Date:</label>
                        <div class="col-sm-4 col-form-label">
                          <p>  {{$user->admission_date}} </p>
                        </div>
                        
                      </div>
                        <div class="form-group row border-bottom">
                           <label for="inputEmail" class="col-sm-2 col-form-label">Guardian Name:</label>
                         <div class="col-sm-4 col-form-label">
                          <p>  {{$user->guardian_name}} </p>
                        </div>
                        <label for="inputEmail" class="col-sm-2 col-form-label">Guardian No:</label>
                        <div class="col-sm-4 col-form-label">
                          <p>  {{$user->guardian_phone}} </p>
                        </div>
                        
                      </div>
                        <div class="form-group row border-bottom">
                           <label for="inputEmail" class="col-sm-2 col-form-label">Address:</label>
                         <div class="col-sm-4 col-form-label">
                          <p>  {{$user->address}} </p>
                        </div>
                       
                        
                      </div>
                     
                    
                     
                      
                    </form>
                    
                   
                    </div>
                </div>
                 </div>
                  <!-- /.tab-pane -->
                  
                  <!-- /.tab-pane -->

                
                  <!-- /.tab-pane -->
                </div>
                <!-- /.tab-content -->
              </div><!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
 @endsection
   @section('customjs')
    @endsection