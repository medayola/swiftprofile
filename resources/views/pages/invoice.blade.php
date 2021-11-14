@extends('layouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Record</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">Invoice: {{$order_id}}</li>
					
							</ol>
						</nav>
					</div>
				</div>
				
			</div>
		</div>







         @if (Session::has('success'))
                        <div class="alert alert-success text-center">
                            <a href="#" class="close" data-dismiss="alert" aria-label="close">×</a>
                            <p>{{ Session::get('success') }}</p>
                        </div>
                    @endif


                            @if (Session::has('error'))
                        <div class="alert alert-danger text-center">
                            <a href="#" class="close" data-dismiss="alert" aria-label="close">×</a>
                            <p>{{ Session::get('error') }}</p>
                        </div>
                    @endif


    <!-- Main content -->
    <section class="invoice printableArea" >
      <div class="row">
        <div class="col-sm-6">
          <div class="float-end mt-3">
             <span class="light-logo text-dark"><img src="{{asset('images/logo-dark-text.png')}}" alt="logo"></span><br/><br/>
            <h5 class="text-dark">Hello, {{auth()->user()->name}}</h5>
            <p class="text-muted ">Please find below a cost-breakdown for the recent work completed. Please make payment at your earliest convenience, and do not hesitate to contact me with any questions.</p>
          </div>

        </div><!-- end col -->
        <div class="col-sm-4 offset-sm-2">
          <div class="mt-3 float-sm-end">
            <p class="text-fade"><sapn class="text-dark">Order ID: </sapn> &nbsp;&nbsp;&nbsp;&nbsp; <span class="float-end">{{$order->order_unique_id}}</span></p>
            @if($order->order_status == 'processing')
            <p class="text-fade"><sapn class="text-dark">Order Status: </sapn> <span class="badge bg-info float-end">Processing</span></p>
          

            @elseif($order->order_status == 'in progress')

             <p class="text-fade"><sapn class="text-dark">Order Status: </sapn> <span class="badge bg-primary float-end">In Progress</span></p>
            @else

            <p class="text-fade"><sapn class="text-dark">Order Status: </sapn> <span class="badge bg-success float-end">Paid</span></p>
            @endif
            
            @if($order->payment_status == 'half')
            <p class="text-fade"><sapn class="text-dark">Payment Status: </sapn>  <a href="/user/balance/{{$order->order_unique_id}}" class="btn btn-success btn-sm float-end">Balance up</a></p>
          

            @else

            <p class="text-fade"><sapn class="text-dark">Order Status: </sapn> <span class="badge bg-success float-end">Paid</span></p>
            @endif
            
            <p class="text-fade"><sapn class="text-dark">Order Date: </sapn> <span class="float-end">{{date('M d, Y', strtotime($order->created_at))}}</span></p>

            @if($order->coupon != '')
            <p class="text-fade"><sapn class="text-dark">Coupon: </sapn> &nbsp;&nbsp;&nbsp;<span class="float-end">{{$order->coupon}}</span></p>
            <p class="text-fade"><sapn class="text-dark">Coupon %: </sapn> &nbsp;&nbsp;&nbsp;<span class="float-end">{{$order->coupon_percentage}}%</span></p>
            <p class="text-fade"><sapn class="text-dark">Coupon Discount: </sapn> &nbsp;&nbsp;&nbsp;<span class="float-end">{{$symbol}}{{number_format($order->coupon_amount)}}</span></p>
            
            @endif
          </div>
        </div><!-- end col -->
      </div>
      <!-- end row -->

      <div class="row mt-4">
        <div class="col-sm-4 text-fade">
          <h6 class="text-dark">Billing Address</h6>
          <address>
            {{auth()->user()->country_name}}<br>
            {{auth()->user()->email}}<br>
            
            <abbr title="Phone">P:</abbr> {{auth()->user()->phone_no}}
          </address>
        </div> <!-- end col-->

        <div class="col-sm-4 text-fade">
          
        </div> 

        <div class="col-sm-4">
          <div class="text-sm-end">
<!--             <img src="../../../images/qrcode.png" alt="barcode-image" class="w-150 img-fluid me-2" /> -->
<img src="/fpdf/qr_generator.php?code=Order-ID:{{$order_id}},Order Date:{{date('M d, Y', strtotime($order->created_at))}},By:{{auth()->user()->name}},User-Verification-Code:{{auth()->user()->verification_code}}" alt="barcode-image" class="w-150 img-fluid me-2" />
          </div>
        </div> <!-- end col-->
      </div>    
      <!-- end row -->        

      <div class="row">
        <div class="col-12">
          <div class="table-responsive">
            <table class="text-fade table-bordered table mt-4">
              <thead>
                <tr>
                  <th class="text-dark">#</th>
                  <th class="text-dark">Item</th>
                
                  
                  <th class="text-end text-dark">Total</th>
                </tr>
              </thead>
              <tbody>
              <?php $no =1; ?>

      @foreach($order_details as $select)


<tr>
                <td>{{$no}}</td>
                <td>
                  <span class="text-dark">{{$select->p_name}}</span> <br/>
                  {{$select->category_name}}
                </td>
                
                <td class="text-end">{{$symbol}}{{number_format($select->detail_price) }}</td>
              </tr>
<?php $no++; ?>

@endforeach
              

              </tbody>
            </table>
          </div> <!-- end table-responsive-->
        </div> <!-- end col -->
      </div>
      <!-- end row -->

      <div class="row">
        <div class="col-sm-6 text-fade">
          <div class="clearfix pt-3">
            <h5 class="text-dark">Notes:</h5>
            <small>
              All accounts are to be paid within 7 days from receipt of
              invoice. To be paid by cheque or credit card or direct payment
              online. If account is not paid within 7 days the credits details
              supplied as confirmation of work undertaken will be charged the
              agreed quoted fee noted above.
            </small>
          </div>
        </div> <!-- end col -->
        <div class="col-sm-6">
          <div class="float-end text-fade mt-3 mt-sm-0">
            <p><span class="text-dark">Sub-total: </span> <span class="float-end">{{$symbol}}{{number_format($order->total_amount)}}</span></p>
           
            @if($order->coupon != '')
            <p><span class="text-dark">Discount: </span> <span class="float-end">{{$symbol}}{{number_format($order->coupon_amount)}}</span></p>
            @endif
            <h3>{{$symbol}}{{number_format($order->amount_paid)}} {{$code}}</h3>
          </div>
          <div class="clearfix"></div>
        </div> <!-- end col -->
      </div>
      <!-- end row-->

      <div class="d-print-none mt-4">
        <div class="text-end">
          <a href="javascript:window.print()" class="btn btn-primary-light me-10"><i class="mdi mdi-printer"></i> Print</a>
         <!--  <a href="javascript: void(0);" class="btn btn-primary">Submit</a> -->
        </div>
      </div>   
      <!-- end buttons -->      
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