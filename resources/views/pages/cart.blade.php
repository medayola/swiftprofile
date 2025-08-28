@extends('layouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Packages</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">Cart</li>
					
							</ol>
						</nav>
					</div>
				</div>
				
			</div>
		</div>




<?php

  

  if (count($carts) > 0) {
    $char = (2.90/100) * $total_amount + 0.50;
  $charge = ceil($char) * $rate;
  }else{

    $charge = 0;
  }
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
                    @endif
                  <div class="table-responsive">
                    <table class="table table-bordered table-centered mb-0">
                      <thead class="table-light">
                        <tr>
                          <th>Package</th>
                          <th>Price</th>
                          <th style="width: 50px;"></th>
                        </tr>
                      </thead>
                      <tbody>

                        @if(count($carts) > 0)
                        @foreach($carts as $cart)
                           <tr>
                          <td>
                            <img src="../../../images/product_images/{{$cart->p_icon}}" alt="" class="bg-gray-300 rounded me-3" height="64" />
                            <p class="m-0 d-inline-block align-middle fs-16">
                              <a href="#" class="text-body">{{$cart->p_name}}</a>
                              <br>
                              <small class="text-fade me-2">{{$cart->category_name}}</small>
                              
                            </p>
                          </td>
                          <td>{{$symbol}}{{number_format($cart->p_price * $rate)}}</td>
                          <td><a href="javascript:void(0);" class="action-icon" id="remove_from_cart" data-id="{{$cart->package_id}}"> <i class="fa fa-trash" style="color: red;"></i></a></td>
                        </tr>
                        @endforeach
                        @else

                        <center><h6>NO ROECOR FOUND</h6></center>

                        @endif
                        
                     
                      </tbody>
                    </table>
                  </div> <!-- end table-responsive-->

                  <!-- Add note input-->
                <!--   <div class="mt-3">
                    <label for="example-textarea" class="form-label">Add a Note:</label>
                    <textarea class="form-control" id="example-textarea" rows="3" placeholder="Write some note.."></textarea>
                  </div> -->

                  <!-- action buttons-->
                  <div class="row mt-4">
                    <div class="col-sm-6">
                      <a href="{{route('user.packages')}}" class="btn btn-primary-light">
                        <!-- <i class="mdi mdi-arrow-left"></i> --> Continue Shopping </a>
                    </div> <!-- end col -->
                    <div class="col-sm-6">

                      @if(count($carts) > 0)
                     <!--  <div class="text-sm-end">
                        <a href="{{route('user.checkout')}}" class="btn btn-primary"><i class="mdi mdi-cart-plus me-1"></i> Checkout </a>
                      </div> -->

                      <h5>For payment, kindly email us at <a href="mailto:payment@swiftprofile.com" class="text-primary">payment@swiftprofile.com</a></h5> 
                      @else

                      @endif
                      
                    </div> <!-- end col -->
                  </div> <!-- end row-->
                </div>
                <!-- end col -->

                <div class="col-lg-4">
                  <div class="border p-3 mt-4 mt-lg-0 rounded">
                    <h4 class="header-title mb-3">Order Summary</h4>

                    <div class="table-responsive">
                      <table class="table mb-0">
                        <tbody>
                          <tr>
                            <td>Grand Total :</td>
                            <td class="text-fade fw-500">{{$symbol}}{{number_format($total_amount * $rate)}}</td>
                          </tr>
                         <!--  <tr>
                            <td>Discount : </td>
                            <td class="text-fade fw-500">-$157.11</td>
                          </tr> -->
                         <!--  <tr>
                            <td>Charges :</td>
                            <td class="text-fade fw-500"></td>
                          </tr> -->
                          <tr>
                            <th>Total :</th>
                            <th>{{$symbol}}{{number_format($total_amount * $rate)}}</th>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                    <!-- end table-responsive -->
                  </div>

               <!--    <div class="alert alert-warning mt-3" role="alert">
                    Use coupon code <strong>HYPBM</strong> and get 10% discount !
                  </div>

                  <div class="input-group mt-3">
                    <input type="text" class="form-control" placeholder="Coupon code" aria-label="Recipient's username">
                    <button class="btn btn-primary" type="button">Apply</button>
                  </div> -->
                  <div class="box mt-3 no-shadow b-1 border-light">
                    <div class="box-header">
                    <h4 class="box-title">Support</h4>
                    </div>

                    <div class="box-body">
                    <h4 class="fw-500"><i class="ti-mobile"></i> +44 73 7723 2501<!-- <span class="text-primary">(Toll Free)</span> --></h4>
                    <p class="text-fade">Contact us for any queries. We are avalible 24x7x365.</p>
                    </div>
                  </div>

                </div> <!-- end col -->

              </div> <!-- end row -->
            </div> <!-- end card-body-->
          </div> <!-- end card-->
        </div> <!-- end col -->
      </div>
      <!-- end row -->
    </section>
    <!-- /.content -->






	  
	  </div>
  </div>
  <!-- /.content-wrapper -->
  <script type="text/javascript" src="{{asset('js/app.js')}}"></script>
<script type="text/javascript">
	
	$(document).ready(function(){

    function validateEmail(email) 
    {
        var re = /\S+@\S+\.\S+/;
        return re.test(email);
    }


var _tokens = $('input[name=_token]').val();





$('body').delegate('#remove_from_cart','click', function(event){

  event.preventDefault();

  var id = $(this).data('id');
  var p_name = $('#p_name').val();
var p_cat_id = $('#p_cat_id').val();


 $.ajax({
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},        
        url:"{{route('user.removeFromcart')}}",
        method:"POST",
        data:{id:id,_tokens:_tokens},
        success:function(data){

    //console.log(data);

    if (data == 1) {
swal("Success!","Removed Successfully", "success");

window.location.reload();
    }else{

swal("Opps!",data, "error");

    }

          }
        
         })



});






	});
</script>




@endsection