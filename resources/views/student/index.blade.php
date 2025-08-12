 @extends('student.layout')
 @section('content')
 <!-- Content Wrapper. Contains page content -->
 <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Dashboard</h1>
              <h3 class="m-0 text-primary">Sunrise Public School Student Portal </h3>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{route('student.index')}}">Home</a></li>
              <li class="breadcrumb-item active">Dashboard</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
   <div class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-6">
           
            <!-- /.card -->

            <div class="card">
            @if(Session::has('success'))
            <div class="alert alert-success text-center">
              {{Session::get('success')}}
            </div>
            @endif
              <div class="card-header">
                <h3 class="card-title font-weight-bold">Routine List</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
            <th>Day</th>
           @foreach($timeSlots as $slot)
        <th>
        {{ \Carbon\Carbon::createFromFormat('H:i:s', $slot['start'])->format('g:i A') }}
        -
        {{ \Carbon\Carbon::createFromFormat('H:i:s', $slot['end'])->format('g:i A') }}
    </th>
      @endforeach
        </tr>
                  </thead>
                   <tbody>
          @foreach($days as $day)
          <!-- this is the collection of day -->
            <tr>
                <td>{{ $day }}</td>

                @foreach($timeSlots as $slot)
                <!-- time slot -->
                    @php
                        $routine = $routines->firstWhere(fn($r) => 
                            $r->day == $day &&
                            $r->start_time == $slot['start'] &&
                            $r->end_time == $slot['end']
                        );
                    @endphp
                    <!-- check outerloop day and inner loop time slot -->

                    <td>
                        @if($routine)
                            <strong>{{ $routine->subject->subject ?? 'N/A' }}</strong><br>
                            <small>{{ $routine->teacher->name ?? 'N/A' }}</small>
                        @else
                            -
                        @endif
                    </td>
                @endforeach
            </tr>
        @endforeach
    </tbody>
                  <tfoot>
                 
                  </tfoot>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col-md-6 -->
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
  <!-- /.content-wrapper -->
@endsection
  @section('customjs')
    @endsection