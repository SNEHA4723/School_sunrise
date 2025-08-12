@extends('admin.layout')
  @section('customcss')
  <!-- DataTables -->
  <link rel="stylesheet" href="plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
  @endsection
  @section('content')
  
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Student</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{route('admin.index')}}">Home</a></li>
              <li class="breadcrumb-item active">Student List</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
          
            <!-- /.card -->

            <div class="card">
            @if(Session::has('success'))
            <div class="alert alert-success text-center">
              {{Session::get('success')}}
            </div>
            @endif
              <div class="card-header">
                <h2 class="card-title">Student List</h2>
              </div>
              <!-- /.card-header -->
              <div class="card-body  justify-content-end align-items-end d-flex ">
                   <form method="GET" action="{{ route('student.show') }}" class="form-inline">
               
                 <div class=" form-row ">
                
                 
                <div class="form-group col-md-3  justify-content-center align-items-center d-flex">
                
                  <label for="classes_id">Filter by Class:</label>
                  <select name="classes_id" id="classes_id" class="form-control" >
                    <option value="">-- Select Class --</option>
                    @foreach($class_filter as $class)
                    <option value="{{ $class->id }}" {{request('classes_id')== $class->id ?'selected':''}}>{{ $class->name }}</option>
                    @endforeach
                  </select>
                  
                 
                </div>
                
                 <div class="form-group col-md-4  justify-content-center align-items-center d-flex">
                  
                  <label for="classes_id">Filter by Academic Year:</label>
                  <select name="academicyears_id" id="academicyears_id" class="form-control" >
                    <option value="">-- Select Academic Year --</option>
                    @foreach($Academic_filter as $year)
                    <option value="{{ $year->id }}"{{request ('academicyears_id')== $year->id ?'selected':'' }}>{{ $year->name }}</option>
                    @endforeach
                  </select>
                
               
                </div>
                  <!-- Search Input -->
        <div class="form-group col-md-3  justify-content-center align-items-center d-flex">
            <label for="search">Search</label>
            <input type="text" name="search" class="form-control" placeholder="Name / Email / Phone" value="{{ request('search') }}">
        </div>

        <!-- Filter Button -->
        <div class="form-group col-md-2  justify-content-center align-items-center d-flex" style="margin-top: 32px;">
            <button type="submit" class="btn btn-primary">Filter</button>
        </div>
        </div>
</div>
</form>
                <table id="example1" class="table table-bordered table-striped">
                <tr>
                <th>Sl No</th>
                <th>Name</th>
                <th>Email</th>
                <th>Class</th>
                <th>Section</th>
                <th>Academic Year</th>
                <th>Gender</th>
                <th>Dob</th>
                <th>Phone No</th>
                <th>photo</td>
                <th>Address</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
                 <tbody>
            @forelse($student_filter as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->name }}</td>
                <td>{{ $item->email }}</td>
                <td>{{ $item->class_student->name ?? 'N/A' }}</td>
                 <td>{{ $item->SectionName->name ?? 'N/A' }}</td>
                <td>{{ $item->academic_year->name ?? 'N/A' }}</td>
                <td>{{ $item->gender }}</td>
                <td>{{ $item->dob }}</td>
                <td>{{ $item->phone }}</td>
              <td>  <img class=" img-bordered-sm " src="{{ asset('students/'.$item->profile_photo)}}" alt="  {{$item->name}} " style="width: 50px; height: 50px;"><br></td>
                <td>{{ $item->address }}</td>
               
                <td>
                    <a href="{{route('student.edit', $item->id)}}" class="btn btn-sm btn-primary">Edit</a>
                </td>
                <td>
                    <a href="{{route('student.delete', $item->id)}}" class="btn btn-sm btn-danger"
                       onclick="return confirm('Are you sure to delete this item?');">Delete</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="text-center">No Student found.</td>
            </tr>
            @endforelse
        </tbody>
                  <tfoot>
                 
                  </tfoot>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
   @endsection
   @section('customjs')
    <!-- DataTables  & Plugins -->
<script src="{{asset('assets/plugins/datatables/jquery.dataTables.min.js')}}"></script>
<script src="{{asset('assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js')}}"></script>
<script src="{{asset('assets/plugins/datatables-responsive/js/dataTables.responsive.min.js')}}"></script>
<script src="{{asset('assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js')}}"></script>
<script src="{{asset('assets/plugins/datatables-buttons/js/dataTables.buttons.min.js')}}"></script>
<script src="{{asset('assets/plugins/datatables-buttons/js/buttons.bootstrap4.min.js')}}"></script>
<script src="{{asset('assets/plugins/jszip/jszip.min.js')}}"></script>
<script src="{{asset('assets/plugins/pdfmake/pdfmake.min.js')}}"></script>
<script src="{{asset('assets/plugins/pdfmake/vfs_fonts.js')}}"></script>
<script src="{{asset('assets/plugins/datatables-buttons/js/buttons.html5.min.js')}}"></script>
<script src="{{asset('assets/plugins/datatables-buttons/js/buttons.print.min.js')}}"></script>
<script src="{{asset('assets/plugins/datatables-buttons/js/buttons.colVis.min.js')}}"></script>

<!-- Page specific script -->
<script>
  $(function () {
    $("#example1").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
  });
</script>
@endsection