 @extends('student.layout')
 @section('content')
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Announcements</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{route('student.index')}}">Home</a></li>
              <li class="breadcrumb-item active">Notice</li>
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
                  <li class="nav-item"><a class="nav-link active" href="#activity" data-toggle="tab">Notice</a></li>
               
             
                </ul>
              </div><!-- /.card-header -->
             <div class="card-body">
    <div class="tab-content">
        <div class="active tab-pane" id="activity">
            <div class="row">
                <div class="col-md-12">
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
    </div>
</div>
<!-- /.card-body -->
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