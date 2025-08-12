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
            <h1>Feestructure</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{route('admin.index')}}">Home</a></li>
              <li class="breadcrumb-item active">Feestructure List</li>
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
                <h3 class="card-title">Feestructure List</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                <tr>
                <th>Sl No</th>
                <th>Class</th>
                <th>Fee Head</th>
                <th>Academic Year</th>
                <th>Month</th>
                <th>Amount</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
                 <tbody>
            @forelse($feestructure as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->clas_it->name ?? 'N/A' }}</td>
                <td>{{ $item->feeHead->name ?? 'N/A' }}</td>
                <td>{{ $item->academicYear->name ?? 'N/A' }}</td>
                <td>{{ $item->month }}</td>
                <td>{{ $item->amount }}</td>
               
                <td>
                    <a href="{{ route('feestructures.edit', $item->id) }}" class="btn btn-sm btn-primary">Edit</a>
                </td>
                <td>
                    <a href="{{route('feestructures.delete',$item->id)}}" class="btn btn-sm btn-danger"
                       onclick="return confirm('Are you sure to delete this item?');">Delete</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="text-center">No fee structure found.</td>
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
      "responsive": true,
      "lengthChange": true, // ✅ enables entries per page dropdown
      "autoWidth": false,
      "searching": true,    // ✅ enables search box
      "paging": true,       // ✅ enables pagination
      "ordering": true,     // ✅ allows column sorting
      "info": true,         // ✅ shows 'Showing x to y of z entries'
      "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
  });
</script>

@endsection