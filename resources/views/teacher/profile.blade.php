 @extends('teacher.layout')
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
              <li class="breadcrumb-item"><a href="{{route('teacher.index')}}">Home</a></li>
              <li class="breadcrumb-item active">Teacher Profile</li>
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
                  <li class="nav-item"><a class="nav-link active" href="#activity" data-toggle="tab"> PROFILE</a></li>
               
               <li class="nav-item"><a class="nav-link" href="#settings" data-toggle="tab">UPDATE PROFILE</a></li>
                </ul>
              </div><!-- /.card-header -->
              <div class="card-body">
                <div class="tab-content">
                  <div class="active tab-pane" id="activity">
                    <div class="row">
                      <div class="col-md-3  d-flex align-item-center justify-content-center mt-5">
                          <div class="user-block ">
                        <img class=" img-bordered-sm " src="{{ asset('teachers/'.$user->photo)}}" alt="  {{$user->name}} " style="width: 100px; height: 100px;"><br>
                         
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
                       
                        
                      </div>
                       <div class="form-group row border-bottom">
                           <label for="inputEmail" class="col-sm-2 col-form-label">Email:</label>
                         <div class="col-sm-4 col-form-label">
                          <p>  {{$user->email}} </p>
                        </div>
                   
                        
                      </div>
                         <div class="form-group row border-bottom">
                         
                        <label for="inputEmail" class="col-sm-2 col-form-label">Phone No:</label>
                        <div class="col-sm-4 col-form-label">
                          <p>  {{$user->phone}} </p>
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

                  <div class="tab-pane" id="settings">
                    <form class="form-horizontal">
                      <div class="form-group row">
                        <label for="inputName" class="col-sm-2 col-form-label">Name</label>
                        <div class="col-sm-10">
                          <input type="email" class="form-control" id="inputName" placeholder="Name">
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="inputEmail" class="col-sm-2 col-form-label">Email</label>
                        <div class="col-sm-10">
                          <input type="email" class="form-control" id="inputEmail" placeholder="Email">
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="inputName2" class="col-sm-2 col-form-label">Name</label>
                        <div class="col-sm-10">
                          <input type="text" class="form-control" id="inputName2" placeholder="Name">
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="inputExperience" class="col-sm-2 col-form-label">Experience</label>
                        <div class="col-sm-10">
                          <textarea class="form-control" id="inputExperience" placeholder="Experience"></textarea>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="inputSkills" class="col-sm-2 col-form-label">Skills</label>
                        <div class="col-sm-10">
                          <input type="text" class="form-control" id="inputSkills" placeholder="Skills">
                        </div>
                      </div>
                      <div class="form-group row">
                        <div class="offset-sm-2 col-sm-10">
                          <div class="checkbox">
                            <label>
                              <input type="checkbox"> I agree to the <a href="#">terms and conditions</a>
                            </label>
                          </div>
                        </div>
                      </div>
                      <div class="form-group row">
                        <div class="offset-sm-2 col-sm-10">
                          <button type="submit" class="btn btn-danger">Submit</button>
                        </div>
                      </div>
                    </form>
                  </div>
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