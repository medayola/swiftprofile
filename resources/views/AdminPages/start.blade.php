@extends('AdminLayouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Package</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">Start</li>
					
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
            <div class="box-header with-border bg-twitter">
              <h4 class="box-title" style="color: #fff;">Breakdown</h4> [ <small style="color: #fff;">Amount Paid: {{$symbol}}{{number_format($order->amount_paid)}}</small> <small style="color: #fff;">of {{$symbol}}{{number_format($order->total_amount)}}.</small> <small style="color: #fff;">Payment Status: @if($order->payment_status == 'half')
                                                      <span class="badge badge-info">Part</span>

                                                      @elseif($order->payment_status == 'first payment')
                                                      <span class="badge badge-info">First Payment</span>
                                                      @elseif($order->payment_status == 'first payment')
                                                      <span class="badge badge-info">Second Payment</span>
                                                      @else

                                                      <span class="badge badge-primary">Full Payment</span>
                                                      @endif</small> ]
              <button class="btn btn-warning btn-sm float-right" id="open_update_order_status" style="color: #000;">Update Order Status</button> <small style="color: #fff;">Order Status: @if($order->order_status == 'processing')
                                                      <span class="badge badge-info">Processing</span>

                                                      @elseif($order->order_status == 'in progress')

                                                      <span class="badge badge-primary">In Progress</span>
                                                      @else
                                                      <span class="badge badge-success">Completed</span>
                                                      @endif</small>

            </div>
            <div class="box-body bg-twitter">
              




<div class="table-responsive">
  <table class="table table-centered table-nowrap table-hover table-stripped" id="orders_datatable">
    <thead>
                                                    <tr>
                                                      <th>#</th>
                                                        <th>Category</th>
                                                     
                                                      <th>Amount</th>
                                                      <th>Selected</th>
                                                      
                                                      <th>Action</th>
                                                        
                                                    </tr>
                                                </thead>
                                                <tfoot>
                                                     <th>#</th>
                                                         <th>Category</th>
                                                     
                                                      <th>Amount</th>
                                                      <th>Selected</th>
                                                      
                                                      <th>Action</th>
                                                </tfoot>
                                                
                                                <tbody>
                                                  <?php $no = 1;?>
                                                  @foreach($categories as $cat)

                                                  <tr>
                                                    <td>{{$no}}</td>
                                                    <td>{{$cat->category_name}}</td>
                                                  
                                                    <td>{{$cat->payment_symbol}}{{number_format($cat->amount)}}</td>
                                                    <td>{{$cat->selected}}</td>
                                                    <td>

                                                       @if($cat->category_id == 2) 
                <a href="{{ URL::to('admin/packages/start/cv/' . $cat->category_id).'/'. $cat->detail_order_id }}" class="btn btn-primary btn-sm">Open Cv</a>
                @elseif($cat->category_id == 1)
                <a href="/admin/brint/v1/{{$cat->category_id}}/{{$cat->detail_order_id}}" class="btn btn-primary btn-sm">Open</a>
                @else
                <a href="javascript:void(0);" class="btn btn-primary btn-sm">Open</a>
                @endif
                                                    </td>
                                                  
                                                  </tr>
                                                 

                                                  <?php $no++;?>
                                                  @endforeach
                                    
                                                </tbody>

                                            </table>
                                        </div>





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

$('#close_up_status').click(function(){

$('#StatusModal').hide();

});

$('#open_update_order_status').click(function(){

  $('#StatusModal').show();
});


var old_status = $('#old_status').val();
$('#status').val(old_status);


$('#upload_testimony').on('submit', function(event){



  event.preventDefault();



 
    if (confirm("Are you sure?")) {

      $('#message').css('display', 'block');
$('#message').html('processing.........');
$('#message').addClass('alert-success');

      $('#loader').show();
$.ajax({
    url:"{{ route('admin.user.packages.orderstatusupdate') }}",
    method:"POST",
    data:new FormData(this),
    dataType:'JSON',
    contentType:false,
    cache:false,
    processData:false,
    success:function(data){

   console.log(data);   


   if (data == 'success') {

    $('#loader').hide();
    $('#message').hide();

    swal("Success!", "Updated Successfully", "success");
    window.location.reload();

  //$('#name').val('');
  

   }else{

      $('#loader').hide();
    $('#message').hide();

    swal("Error!", data, "error");

   }







    }


  });

    }




  //}


});





	});
</script>


@include('AdminInc.update_status')
@endsection