@extends('admin.layout')
 @section('content')
 <!-- Content Wrapper. Contains page content -->
 <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-12">
            <h1>Routine</h1>
          </div>
          <div class="col-sm-12">
           
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{route('admin.index')}}">Home</a></li>
              <li class="breadcrumb-item active">Class Routine</li>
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
        <div class="alert alert-danger text-center">
            {{ session('error') }}
        </div>
    @endif

        <div class="card card-primary">
          <!-- Top: Form Heading -->
          <div class="card-header">
            <h3 class="card-title">Add Routine</h3>
          </div>

          <!-- Middle: Form Body -->
          <form action="{{ route('routine.store') }}" method="POST">
            @csrf
            <div class="card-body">
              <!-- Row 1 -->
           

              

              <!-- Row 2 -->
           

              <!-- Row 3 -->
              <div class="form-row">
            <div class="form-group col-md-6">
                  <label for="classes_id">Class</label>
                  <select name="classes_id" id="classDropdown" class="form-control" required>
                    <option value="">-- Select Class --</option>
                    @foreach($classes as $class)
                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                    @endforeach
                  </select>
                  @error('classes_id') <p class="text-danger">{{ $message }}</p> @enderror
                </div>
                   <div class="form-group col-md-6">
                  <label for="section_id">Section</label>
                <select id="sectionDropdown" name="section_id" class="form-control"required>
                <option value="">--Select Section--</option>
               </select>
                @error('section_id') <p class="text-danger">{{ $message }}</p> @enderror
                </div>
               </div>

                   <div class="form-row">
            <div class="form-group col-md-6">
                  <label for="subject_id">Subject</label>
                  <select name="subject_id" id="classDropdown" class="form-control" required>
                    <option value="">-- Select Subject --</option>
                    @foreach($subjects as $subject)
                    <option value="{{ $subject->id }}">{{ $subject->subject }}</option>
                    @endforeach
                  </select>
                  @error('subject_id') <p class="text-danger">{{ $message }}</p> @enderror
                </div>
                   <div class="form-group col-md-6">
                  <label for="teacher_id">Teacher</label>
                <select id="sectionDropdown" name="teacher_id" class="form-control"required>
                <option value="">--Select Teacher--</option>
                 @foreach($teachers as $teacher)
                  <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                    @endforeach
               </select>
                @error('teacher_id') <p class="text-danger">{{ $message }}</p> @enderror
                </div>
               </div>

                  <div class="form-row">
                <div class="form-group col-md-6">
                  <label for="start_time">Start Time</label>
                  <input type="time"  name="start_time" id="start_time" class="form-control" required>
                  @error('start_time') <p class="text-danger">{{ $message }}</p> @enderror
                </div>
                 
                <div class="form-group col-md-6">
                  <label for="end_time">End Time</label>
                  <input type="time"  name="end_time" id="end_time" class="form-control" required>
                  @error('end_time') <p class="text-danger">{{ $message }}</p> @enderror
                </div>
               </div>
                 <div class="form-row">
                     <div class="form-group col-md-6">
                  <label for="day">Day</label>
                  <select name="day" id="day" class="form-control" required>
                    <option value="">-- Select Day --</option>
                <option value="Monday">Monday</option>
                <option value="Tuesday">Tuesday</option>
                <option value="Wednesday">Wednesday</option>
                <option value="Thursday">Thursday</option>
                <option value="Friday">Friday</option>
                <option value="Saturday">Saturday</option>
                  </select>
                  @error('day') <p class="text-danger">{{ $message }}</p> @enderror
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