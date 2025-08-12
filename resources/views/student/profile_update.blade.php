@extends('student.layout')
 @section('content')
 <!-- Content Wrapper. Contains page content -->
 <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-12">
            <h1>Student</h1>
          </div>
          <div class="col-sm-12">
           
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{route('student.index')}}">Home</a></li>
              <li class="breadcrumb-item active">Student</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    
                
 <section class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">

        @if(Session::has('success'))
        <div class="alert alert-success text-center">
          {{ Session::get('success') }}
        </div>
        @endif

        <div class="card card-primary">
          <!-- Top: Form Heading -->
          <div class="card-header">
            <h3 class="card-title">UPDATE PROFILE </h3>
          </div>

          <!-- Middle: Form Body -->
          <form action="{{ route('studentprofile.update',$student->id)}}" method="POST" enctype="multipart/form-data">
            @csrf
              @method('PUT')
                       <div class="card-body">
              <!-- Row 1 -->
              <div class="form-row">
                 <div class="form-group col-md-6">
                  <label for="name">Name</label>
                  <input type="text" name="name" id="name" class="form-control" placeholder="" value="{{$student->name}}">
                  @error('name') <p class="text-danger">{{ $message }}</p> @enderror
                </div>
              
                 <div class="form-group col-md-6">
                  <label for="email">Email</label>
                  <input type="text"  name="email" id="email" class="form-control" value="{{$student->email}}">
                  @error('email') <p class="text-danger">{{ $message }}</p> @enderror
                </div>
                </div>
               
                  <div class="form-row">
                 <div class="form-group col-md-6">
                  <label for="classes_id">Class</label>
                  <select name="classes_id" id="classes_id" class="form-control" >
                    <option value="">-- Select Class --</option>
                    @foreach($class_it as $class)
                    <option value="{{ $class->id }}" {{$student->class_id==$class->id ?'selected':'' }}>{{ $class->name }}</option>
                    @endforeach
                  </select>
                  @error('classes_id') <p class="text-danger">{{ $message }}</p> @enderror
                </div>
              
                <div class="form-group col-md-6">
                  <label for="classes_id">Section</label>
                  <select name="section_id" id="section_id" class="form-control" >
                    <option value="">-- Select Section --</option>
                    @foreach($section_it as $section)
                    <option value="{{ $section->id }}" {{$student->section_id==$section->id ?'selected':'' }}>{{ $section->name }}</option>
                    @endforeach
                  </select>
                  @error('section_id') <p class="text-danger">{{ $message }}</p> @enderror
                </div>
                </div>

              

              <!-- Row 2 -->
              <div class="form-row">
                <div class="form-group col-md-6">
                  <label for="academicyears_id">Academic Year</label>
                  <select name="academicyears_id" id="academicyears_id" class="form-control" >
                    <option value="">-- Select Academic Year --</option>
                    @foreach($academic as $year)
                    <option value="{{ $year->id }}"{{$student->academic_year_id==$year->id ?'selected':'' }}>{{ $year->name }}</option>
                    @endforeach
                  </select>
                  @error('academicyears_id') <p class="text-danger">{{ $message }}</p> @enderror
                </div>

                <div class="form-group col-md-6">
                  <label for="dob">DOB</label>
                  <input type="date" name="dob" id="dob" class="form-control" placeholder="" value="{{$student->dob}}">
                  @error('dob') <p class="text-danger">{{ $message }}</p> @enderror
                </div>
              </div>

              <!-- Row 3 -->
              <div class="form-row">
               <div class="form-group col-md-6">
                  <label for="address">Address</label>
                  <input type="text"  name="address" id="address" class="form-control" value="{{$student->address}}">
                  @error('address') <p class="text-danger">{{ $message }}</p> @enderror
                </div>
                 
                <div class="form-group col-md-6">
                  <label for="phone">Phone No</label>
                  <input type="text"  name="phone" id="phone" class="form-control" value="{{$student->phone}}">
                  @error('phone') <p class="text-danger">{{ $message }}</p> @enderror
                </div>
               </div>

    <div class="form-row">
    <div class="form-group col-md-6">
                 
    <label for="gender">Gender</label><br>

    <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="gender" id="male" value="Male" {{$student->gender=='Male'?'checked':'' }}>
        <label class="form-check-label" for="male">Male</label>
    </div>

    <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="gender" id="female" value="Female"{{$student->gender=='Female'?'checked':'' }}>
        <label class="form-check-label" for="female">Female</label>
    </div>

    <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="gender" id="other" value="Other"{{$student->gender=='Other'?'checked':'' }}>
        <label class="form-check-label" for="other">Other</label>
    </div>

    @error('gender') <p class="text-danger">{{ $message }}</p> @enderror
    </div>

    <div class="form-group col-md-6">
    <label for="image">Profile Image</label>
    <input type="file" name="image" class="form-control">

    @if($student->profile_photo)
        <img src="{{ asset('students/'.$student->profile_photo) }}" alt="Profile Image" width="100" class="mt-2">
    @endif

    @error('image')
        <p class="text-danger">{{ $message }}</p>
    @enderror
</div>


                
                
</div>
              

               

            <!-- Bottom: Submit Button -->
            <div class="card-footer text-center">
              <button type="submit" class="btn btn-primary px-5">Submit</button>
            </div>
          </form>
        </div>

      </div>
    </div>
  </div>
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