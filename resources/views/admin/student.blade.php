@extends('admin.layout')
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
              <li class="breadcrumb-item"><a href="{{route('admin.index')}}">Home</a></li>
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
         {{-- Error Message --}}
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

        <div class="card card-primary">
          <!-- Top: Form Heading -->
          <div class="card-header">
            <h3 class="card-title">Add Student</h3>
          </div>

          <!-- Middle: Form Body -->
          <form action="{{ route('student.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card-body">
              <!-- Row 1 -->
              <div class="form-row">
                 <div class="form-group col-md-6">
                  <label for="name">Name</label>
                  <input type="text" name="name" id="name" class="form-control" placeholder="" >
                  @error('name') <p class="text-danger">{{ $message }}</p> @enderror
                </div>

                <div class="form-group col-md-6">
                  <label for="email">Email</label>
                  <input type="text"  name="email" id="email" class="form-control" >
                  @error('email') <p class="text-danger">{{ $message }}</p> @enderror
                </div>
                </div>

              

              <!-- Row 2 -->
              <div class="form-row">
                <div class="form-group col-md-6">
                  <label for="academicyears_id">Academic Year</label>
                  <select name="academicyears_id" id="academicyears_id" class="form-control" >
                    <option value="">-- Select Academic Year --</option>
                    @foreach($academicYears as $year)
                    <option value="{{ $year->id }}">{{ $year->name }}</option>
                    @endforeach
                  </select>
                  @error('academicyears_id') <p class="text-danger">{{ $message }}</p> @enderror
                </div>

                <div class="form-group col-md-6">
                  <label for="dob">DOB</label>
                  <input type="date" name="dob" id="dob" class="form-control" placeholder="" >
                  @error('dob') <p class="text-danger">{{ $message }}</p> @enderror
                </div>
              </div>

              <!-- Row 3 -->
              <div class="form-row">
            <div class="form-group col-md-6">
                  <label for="classes_id">Class</label>
                  <select name="classes_id" id="classDropdown" class="form-control" >
                    <option value="">-- Select Class --</option>
                    @foreach($classes as $class)
                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                    @endforeach
                  </select>
                  @error('classes_id') <p class="text-danger">{{ $message }}</p> @enderror
                </div>
                   <div class="form-group col-md-6">
                  <label for="section_id">Section</label>
                <select id="sectionDropdown" name="section_id" class="form-control">
                <option value="">--Select Section--</option>
               </select>
                @error('section_id') <p class="text-danger">{{ $message }}</p> @enderror
                </div>
               </div>
                  <div class="form-row">
                <div class="form-group col-md-6">
                  <label for="email">Roll Number</label>
                  <input type="text"  name="roll" id="roll" class="form-control" >
                  @error('roll') <p class="text-danger">{{ $message }}</p> @enderror
                </div>
                 
                <div class="form-group col-md-6">
                  <label for="phone">Phone No</label>
                  <input type="text"  name="phone" id="phone" class="form-control" >
                  @error('phone') <p class="text-danger">{{ $message }}</p> @enderror
                </div>
               </div>
                <div class="form-row">
                <div class="form-group col-md-6">
                  <label for="photo">photo</label>
                  <input type="file"  name="photo" id="file" class="form-control" >
                  @error('photo') <p class="text-danger">{{ $message }}</p> @enderror
                </div>
                 
                <div class="form-group col-md-6">
                  <label for="admission">Admission Date</label>
                  <input type="date"  name="admission" id="admission" class="form-control" >
                  @error('admission') <p class="text-danger">{{ $message }}</p> @enderror
                </div>
               </div>
                <div class="form-row">
                <div class="form-group col-md-6">
                  <label for="name">Guardian Name</label>
                  <input type="text"  name="guardian" id="guardian" class="form-control" >
                  @error('guardian') <p class="text-danger">{{ $message }}</p> @enderror
                </div>
                 
                <div class="form-group col-md-6">
                  <label for="phone">Guardian Phone No</label>
                  <input type="text"  name="guardianphone" id="phone" class="form-control" >
                  @error('guardianphone') <p class="text-danger">{{ $message }}</p> @enderror
                </div>
               </div>

    <div class="form-row">
    <div class="form-group col-md-6">
                 
    <label for="gender">Gender</label><br>

    <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="gender" id="male" value="Male" >
        <label class="form-check-label" for="male">Male</label>
    </div>

    <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="gender" id="female" value="Female">
        <label class="form-check-label" for="female">Female</label>
    </div>

    <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="gender" id="other" value="Other">
        <label class="form-check-label" for="other">Other</label>
    </div>

    @error('gender') <p class="text-danger">{{ $message }}</p> @enderror
    </div>

                
                
                <div class="form-group col-md-6">
                  <label for="address">Address</label>
                  <input type="text"  name="address" id="address" class="form-control" >
                  @error('address') <p class="text-danger">{{ $message }}</p> @enderror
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

   <script>

    document.getElementById('classDropdown').addEventListener('change', function () {
        var classId = this.value;

        var sectionDropdown = document.getElementById('sectionDropdown');
        sectionDropdown.innerHTML = '<option value="">Loading...</option>';

             fetch("{{ url('admin/get-sections') }}/" + classId)
            .then(response => response.json())
            .then(data => {
                sectionDropdown.innerHTML = '<option value="">Select Section</option>';
                data.forEach(function (section) {
                    var option = document.createElement('option');
                    option.value = section.id;
                    option.text = section.name;
                    sectionDropdown.appendChild(option);
                });
            })
            .catch(error => {
                console.error('Error:', error);
                sectionDropdown.innerHTML = '<option value="">Error loading sections</option>';
            });
    });
</script>

    @endsection