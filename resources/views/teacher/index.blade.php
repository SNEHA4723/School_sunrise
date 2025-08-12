 @extends('teacher.layout')
 @section('content')
 <!-- Content Wrapper. Contains page content -->
 <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Dashboard</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Dashboard </li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="content">
      <div class="container-fluid">
        <div class="row align-item-center d-flex justify-content-center">
        
          <div class="col-lg-6">
           
            <!-- /.card -->

            <div class="card">
              <div class="card-header border-2">
                 <h3 class="card-title font-weight-bold">Notice List</h3>
             
              </div>
              <div class="card-body">
                
                  @foreach($notices as $notice)
                      

                        <div class="card mb-3 shadow-sm border-start border-4">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="text-primary mb-1">{{ $notice->title }}</h5>
                                  
                                </div>
                                <p class="mb-1 text-dark">{{ $notice->description }}</p>
                                <small class="text-muted">Posted: {{ $notice->created_at->diffForHumans() }}</small>
                            </div>
                        </div>
                    @endforeach

                    @if($notices->isEmpty())
                        <div class="alert alert-info">No announcements found.</div>
                    @endif
              </div>
            </div>
          </div>
          <!-- /.col-md-6 -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container-fluid -->
    </div>
    <!-- /.content -->
  </div>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
@endsection
  @section('customjs')
    @endsection