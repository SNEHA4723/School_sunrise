@extends('admin.layout')
 @section('content')
 <!-- Content Wrapper. Contains page content -->
 <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-12">
           <h1>Fee Structurer</h1>
          </div>
          <div class="col-sm-12">
           
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{route('admin.index')}}">Home</a></li>
              <li class="breadcrumb-item active">Fee Structurer</li>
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
            <h3 class="card-title">Add Section</h3>
          </div>

          <!-- Middle: Form Body -->
          <form action="{{ route('feestructures.store') }}" method="POST">
            @csrf
            <div class="card-body">
              <!-- Row 1 -->
              <div class="form-row">
                <div class="form-group col-md-6">
                  <label for="classes_id">Class</label>
                  <select name="classes_id" id="classes_id" class="form-control" required>
                    <option value="">-- Select Class --</option>
                    @foreach($classes as $class)
                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                    @endforeach
                  </select>
                  @error('classes_id') <p class="text-danger">{{ $message }}</p> @enderror
                </div>

                <div class="form-group col-md-6">
                  <label for="fee_heads_id">Fee Head</label>
                  <select name="fee_heads_id" id="fee_heads_id" class="form-control" required>
                    <option value="">-- Select Fee Head --</option>
                    @foreach($feeHeads as $feeHead)
                    <option value="{{ $feeHead->id }}">{{ $feeHead->name }}</option>
                    @endforeach
                  </select>
                  @error('fee_heads_id') <p class="text-danger">{{ $message }}</p> @enderror
                </div>
              </div>

              <!-- Row 2 -->
              <div class="form-row">
                <div class="form-group col-md-6">
                  <label for="academicyears_id">Academic Year</label>
                  <select name="academicyears_id" id="academicyears_id" class="form-control" required>
                    <option value="">-- Select Academic Year --</option>
                    @foreach($academicYears as $year)
                    <option value="{{ $year->id }}">{{ $year->name }}</option>
                    @endforeach
                  </select>
                  @error('academicyears_id') <p class="text-danger">{{ $message }}</p> @enderror
                </div>

                <div class="form-group col-md-6">
                  <label for="month">Month</label>
                  <input type="text" name="month" id="month" class="form-control" placeholder="e.g. April" required>
                  @error('month') <p class="text-danger">{{ $message }}</p> @enderror
                </div>
              </div>

              <!-- Row 3 -->
              <div class="form-row">
                <div class="form-group col-md-6">
                  <label for="amount">Amount</label>
                  <input type="number" step="0.01" name="amount" id="amount" class="form-control" required>
                  @error('amount') <p class="text-danger">{{ $message }}</p> @enderror
                </div>

                <div class="form-group col-md-6">
                  <label for="status">Status</label>
                  <select name="status" id="status" class="form-control" required>
                    <option value="">-- Select Status --</option>
                    <option value="Unpaid">Unpaid</option>
                    <option value="Paid">Paid</option>
                  </select>
                  @error('status') <p class="text-danger">{{ $message }}</p> @enderror
                </div>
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

