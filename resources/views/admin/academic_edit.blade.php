@extends('admin.layout')
 @section('content')
 <!-- Content Wrapper. Contains page content -->
 <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-12">
            <h1>Academic Year</h1>
          </div>
          <div class="col-sm-12">
           
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{route('admin.index')}}">Home</a></li>
              <li class="breadcrumb-item active">Academic year</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <!-- left column -->
           <div class=" col-md-3">
           </div>
          <div class="col-md-6">
          @if(Session::has('success'))
            <div class="alert alert-success text-center">
              {{Session::get('success')}}
            </div>
            @endif
            <!-- general form elements -->
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">Add Academic Year</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form action="{{route('academic_year.update')}}" method="post">
             @csrf
                <div class="card-body">
                  <input type="hidden" name="id" value="{{$academic_years->id}}"/>
                  <div class="form-group">
                    <label for="exampleInputEmail1">Academic Year</label>
                    <input type="name" name="name" class="form-control" id="exampleInputEmail1" placeholder="Enter Academic Year" value="{{old('name',$academic_years->name)}}">
                  </div>
                  @error('name')
                  <p class="text-danger">{{$message}}</p>
                  @enderror
                  
                 
                 
                </div>
                <!-- /.card-body -->

                <div class="card-footer pb-3">
                  <button type="submit" class="btn btn-primary">Submit</button>
                </div>
              </form>
            </div>
          
           
           

          </div>
          <div class=" col-md-3">
          </div>
          
          
          
       
          </div>
          <!--/.col (right) -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
   @endsection
   @section('customjs')
   <script src="{{asset('assets/plugins/bs-custom-file-input/bs-custom-file-input.min.js')}}"></script>
<script>
    $(function () {
      bsCustomFileInput.init();
    });
    </script>
    @endsection