  @extends('layouts.app')
  @section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
   <div class="container-full">
    <!-- Content Header (Page header) -->	  
    <div class="content-header">
     <div class="d-flex align-items-center">
      <div class="me-auto">
       <h4 class="page-title">Placement</h4>
       <div class="d-inline-block align-items-center">
        <nav>
         <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
          <li class="breadcrumb-item" aria-current="page">Record</li>

        </ol>
      </nav>
    </div>
  </div>

</div>
</div>








<!-- Main content -->
<section class="content">
  <div class="row">
    <div class="col-12">
      <div class="box">
      <!--   <div class="box-header with-border bg-twitter">
          <h4 class="box-title" style="color: #fff;">Record</h4>
        </div> -->
        <div class="box-body">



@if(count($placements) > 0)

          <div class="table-responsive">
            <table class="table table-centered table-nowrap table-hover table-stripped" id="orders_datatable">
              <thead>
                <tr>
                  <th style="font-size: 10px;">#</th>
                  <th style="font-size: 10px;">First Name</th>

                  <th style="font-size: 10px;">Second Name</th>
                  <th style="font-size: 10px;">School Name</th>
                  <th style="font-size: 10px;">Course</th>
                <!--   <th>Selected</th> -->
                  <th style="font-size: 10px;">Status</th>
               
                </tr>
              </thead>
              <tfoot>
                <th style="font-size: 10px;">#</th>
                  <th style="font-size: 10px;">First Name</th>

                  <th style="font-size: 10px;">Second Name</th>
                  <th style="font-size: 10px;">School Name</th>
                  <th style="font-size: 10px;">Course</th>

                <!--   <th>Selected</th> -->
                  <th style="font-size: 10px;">Status</th>
             </tfoot>

             <tbody>
              <?php $no = 1;?>
              @foreach($placements as $placement)

              <tr>
                <td>{{$no}}</td>
                <td>{{$placement->first_name}}</td>
                <td>{{$placement->second_name}}</td>
                <td>{{$placement->school_name}}</td>
                <td>{{$placement->course}}</td>
                <td>
                  @if($placement->placement_status == 'pending') <span class="badge badge-warning">Pending</span>@else @endif 
                </td>
      
               

              </tr>


              <?php $no++;?>
              @endforeach

            </tbody>

          </table>
        </div>
@else

NO RECORD FOUND! <a href="{{route('user.placement.index')}}" class="btn btn-info btn-sm">Apply</a>

@endif




      </div>
    </div>
  </div>
</div>
</section>
<!-- /.content -->



















</div>
</div>
<!-- /.content-wrapper -->
<script type="text/javascript" src="{{asset('js/app.js')}}"></script>
<script type="text/javascript">

 $(document).ready(function(){

  var _tokens = $('input[name=_token]').val();

  $('#orders_datatable').DataTable();












});
</script>




@endsection