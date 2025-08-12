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
              <li class="breadcrumb-item active">Fee Structure</li>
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
            <h3 class="card-title">Add Fee Structure</h3>
          </div>

          <!-- Middle: Form Body -->
          <form action="{{ route('feestructures.update',$structure->id)}}" method="POST">
            @csrf
              @method('PUT')
            <div class="card-body">
              <!-- Row 1 -->
              <div class="form-row">
                <div class="form-group col-md-6">
                  <label for="classes_id">Class</label>
                  <select name="classes_id" id="classes_id" class="form-control" required>
                    <option value="">-- Select Class --</option>
                    @foreach($class as $classes)
                    <option value="{{ $classes->id}}"{{ $structure->classes_id==$classes->id ?'selected':''}}>{{ $classes->name }}</option>
                    @endforeach
                  </select>
                  @error('classes_id') <p class="text-danger">{{ $message }}</p> @enderror
                </div>

                <div class="form-group col-md-6">
                  <label for="fee_heads_id">Fee Head</label>
                  <select name="fee_heads_id" id="fee_heads_id" class="form-control" required>
                    <option value="">-- Select Fee Head --</option>
                    @foreach($fee_head as $feeHead)
                    <option value="{{ $feeHead->id }}" {{$structure->fee_heads_id==$feeHead->id ?'selected':''}}>{{ $feeHead->name }}</option>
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
                    @foreach($academic as $year)
                    <option value="{{ $year->id }}" {{$structure->academicyears_id==$year->id ?'selected':''}}>{{ $year->name }}</option>
                    @endforeach
                  </select>
                  @error('academicyears_id') <p class="text-danger">{{ $message }}</p> @enderror
                </div>

                <div class="form-group col-md-6">
                  <label for="month">Month</label>
                  <input type="text" name="month" id="month" class="form-control" placeholder="e.g. April" value="{{$structure->month}}" required>
                  @error('month') <p class="text-danger">{{ $message }}</p> @enderror
                </div>
              </div>

              <!-- Row 3 -->
              <div class="form-row">
                <div class="form-group col-md-6">
                  <label for="amount">Amount</label>
                  <input type="number" step="0.01" name="amount" id="amount" class="form-control" value="{{$structure->amount}}" required>
                  @error('amount') <p class="text-danger">{{ $message }}</p> @enderror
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