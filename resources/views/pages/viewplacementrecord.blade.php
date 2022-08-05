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
                  <th style="font-size: 10px;">Status</th>
                  <th style="font-size: 10px;">Payment Status</th>
                  <th style="font-size: 10px;">Placement ID</th>
                  <th style="font-size: 10px;">Amount Paid</th>
                  <th style="font-size: 10px;">Total Amount</th>
        <!--           <th style="font-size: 10px;">First Name</th>

                  <th style="font-size: 10px;">Second Name</th>
                  <th style="font-size: 10px;">School Name</th>
                  <th style="font-size: 10px;">Course</th> -->
                <!--   <th>Selected</th> -->
                  
               
                </tr>
              </thead>
              <tfoot>
                <th style="font-size: 10px;">#</th>
                  <th style="font-size: 10px;">Status</th>
                  <th style="font-size: 10px;">Payment Status</th>
                  <th style="font-size: 10px;">Placement ID</th>
                  <th style="font-size: 10px;">Amount Paid</th>
                  <th style="font-size: 10px;">Total Amount</th>
             </tfoot>

             <tbody>
              <?php $no = 1;?>
              @foreach($placements as $placement)

              <tr>
                <td>{{$no}}</td>
                 <td>
                  @if($placement->placement_status == 'pending') <span class="badge badge-warning">Pending</span>  @elseif($placement->placement_status == 'rejected') 
                  <span class="badge badge-danger">Rejected</span>
                  @elseif($placement->placement_status == 'approved' AND $placement->paid == '0') <a href="/user/placement/payment/{{$placement->unique_code}}" class="btn btn-success btn-sm">Pay</a> @else  <a href="/user/placement/details/{{$placement->unique_code}}" class="btn btn-primary btn-sm">Details</a>@endif 
                </td>
                 <td>
                  @if($placement->payment_status == 'pending' AND $placement->placement_status == 'approved') <a href="/user/placement/payment/{{$placement->unique_code}}" class="btn btn-success btn-sm">Pay</a> @elseif($placement->payment_status == 'pending' AND $placement->placement_status == 'rejected') <span class="badge badge-danger">Rejected</span> @elseif($placement->payment_status == 'pending' AND $placement->placement_status == 'pending') <span class="badge badge-warning">Pending</span> @elseif($placement->payment_status == 'FPP' ) <a href="/user/placement/payment2/{{$placement->unique_code}}" class="btn btn-success btn-sm">Proceed with second payment</a> @elseif($placement->payment_status == 'PSP' ) <a href="/user/placement/payment3/{{$placement->unique_code}}" class="btn btn-success btn-sm">Proceed with third payment</a> @elseif($placement->payment_status == 'PTP' ) <a href="/user/placement/payment4/{{$placement->unique_code}}" class="btn btn-success btn-sm">Proceed with fourth payment</a> @elseif($placement->payment_status == 'manual' ) <span class="badge badge-dark">Manual Payment</span> @else <span class="badge badge-primary">Full Payment</span> @endif 
                </td>
                <td>{{$placement->unique_code}}</td>
                <td>£{{number_format($placement->paid)}}</td>
                <td>£{{number_format($placement->amount)}}</td>
                
      
              
      
               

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