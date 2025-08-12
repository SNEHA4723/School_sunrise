@extends('admin.layout')
 @section('content')
 <!-- Content Wrapper. Contains page content -->
 <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-12">
            <h1>ANNOUNCEMENT</h1>
          </div>
          <div class="col-sm-12">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{route('admin.index')}}">Home</a></li>
              <li class="breadcrumb-item active">Notice</li>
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
           <div class="col-md-3"></div>
          
    
          <div class="col-md-6">
          @if(Session::has('success'))
          <div class="alert alert-success text-center">
           {{Session::get('success')}}
          </div>
          @endif
           @if(Session::has('eroor'))
          <div class="alert alert-danger text-center">
           {{Session::get('error')}}
          </div>
          @endif
            <!-- general form elements -->
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">Add Notice</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form action="{{route('notice.store')}}" method="post">
                @csrf
                <div class="card-body">
                       <div class="form-row">
                  <div class="form-group col-md-12">
                    <label for="exampleInputEmail1">Title</label>
                    <input type="name" class="form-control" id="exampleInputEmail1" placeholder="Enter Title" name="title"required>
                    @error('title')
                  <p class="text-danger">{{$message}}</p>
                  @enderror
                  </div>
                 </div>
                    <div class="form-row">
                  <div class="form-group col-md-12">
                    <label for="exampleInputEmail1">Description</label>
                    <textarea class="form-control" id="exampleInputEmail1" placeholder="Enter Description" name="description"required></textarea>
                    @error('description')
                  <p class="text-danger">{{$message}}</p>
                  @enderror
                  </div>
                 </div>
                   <div class="form-row">
                   <div class="form-group col-md-12">
                <label for="audience">Audience</label>
            <select name="type" class="form-control" required>
                <option value="">-- Select Audience --</option>
                <option value="student">Student</option>
                <option value="teacher">Teacher</option>
                <option value="everyone">Everyone</option>
            </select>
                  @error('type') <p class="text-danger">{{ $message }}</p> @enderror
                </div>
                  
               </div>
                 
                 
                 
                </div>
                <!-- /.card-body -->

                <div class="card-footer">
                  <button type="submit" class="btn btn-primary">Submit</button>
                </div>
              </form>
            </div>
          
           
           

          </div>
          <div class="col-md-3"></div>
          
          
          
       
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