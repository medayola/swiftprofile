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
								<li class="breadcrumb-item" aria-current="page">First Payment</li>
					
							</ol>
						</nav>
					</div>
				</div>
				
			</div>
		</div>





<?php

  $twenty = (25/100) * $placement->amount;

  $char = (2.90/100) * $twenty + 0.50;
  $charge = ceil($char);
?>




  <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-body">

         





<div class="row">
                    <div class="col-lg-8">

                              @if (Session::has('success'))
                        <div class="alert alert-success text-center">
                            <a href="#" class="close" data-dismiss="alert" aria-label="close">×</a>
                            <p>{{ Session::get('success') }}</p>
                        </div>
                        <?php Session::forget('success');?>
                    @endif


                            @if (Session::has('error'))
                        <div class="alert alert-danger text-center">
                            <a href="#" class="close" data-dismiss="alert" aria-label="close">×</a>
                            <p>{{ Session::get('error') }}</p>
                        </div>
                        <?php Session::forget('error');?>
                    @endif
                      <h4 class="mt-2">Checkout</h4>

                      <p class="text-muted mb-4">Kindly pay your first payment.</p>

                      
                 

<form role="form" id="payment-form" method="POST" action="{!! URL::to('/user/placement/paypal') !!}">
 
 {{ csrf_field() }}
     <div class="form-group">
                   <label for="control-label" style="font-weight: 500; color: #000;">Coupon Code</label>
                   <input type="text" name="coupon_code" id="coupon_code" class="form-control" placeholder="Enter Coupon Code" >
                   <small style="color: #0828B9; font-weight: 500;">Optional.</small>
                 </div>
 
  <input type="hidden" name="unique_code" id="unique_code" value="{{$placement->unique_code}}">
  <input type="hidden" name="placement_id" id="placement_id" value="{{$placement->placement_id}}">


  @if($placement->payment_status == 'pending')
<button class="btn btn-success btn-md " type="submit">Pay Now</button>

@else

@endif    

  

  


      </form>

                    </div>
                    <div class="col-lg-4">
                      <div class="border p-3 mt-4 mt-lg-0 rounded">
                        <h4 class="header-title mb-3">25% of £{{number_format($placement->amount)}}</h4>

                        <div class="table-responsive">
                          <table class="table table-centered mb-0">
                            <tbody>

                           
                              
                              
                              <tr class="text-end">
                                <td>
                                  <h6 class="m-0">Sub Total:</h6>
                                </td>
                                <td class="text-end">
                                  £{{number_format($twenty)}}
                                </td>
                              </tr>
                           <!--    <tr class="text-end">
                                <td>
                                  <h6 class="m-0">Charge:</h6>
                                </td>
                                <td class="text-end">
                                  
                                </td>
                              </tr> -->
                              <tr class="text-end">
                                <td>
                                  <h5 class="m-0">Total:</h5>
                                </td>
                                <td class="text-end fw-500">
                                  £{{number_format($twenty)}}
                                </td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                        <!-- end table-responsive -->
                      </div> <!-- end .border-->

                    </div> <!-- end col -->            
                  </div> <!-- end row-->















             </div>
           </div>
         </div>
       </div>
      <!-- end row-->
    </section>
    <!-- /.content -->












	  
	  </div>
  </div>
  <!-- /.content-wrapper -->
<script src="{{asset('js/app.js')}}"></script>

  




@endsection