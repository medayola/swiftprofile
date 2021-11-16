@extends('layouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Payment</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">Final Payment: {{$order->order_unique_id}}</li>
					
							</ol>
						</nav>
					</div>
				</div>
				
			</div>
		</div>





<?php

  // if ($order->coupon == '') {
  //    $three = $order->total_amount - $order->amount_paid;
  // }else{
    
  //   $code_cal = ($order->coupon_percentage/100) * $order->total_amount;
  //   $code_cal_new = ceil($code_cal);
  //   $amount_use = $order->total_amount - $code_cal_new;
  //    $three = $amount_use - $order->amount_paid;
  // }
 
  $half = $order->total_amount / 3;
  $char = (2.90/100) * $half + 0.50;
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
                    @endif


                            @if (Session::has('error'))
                        <div class="alert alert-danger text-center">
                            <a href="#" class="close" data-dismiss="alert" aria-label="close">×</a>
                            <p>{{ Session::get('error') }}</p>
                        </div>
                    @endif
                      <h4 class="mt-2">Checkout</h4>

                      <p class="text-muted mb-4">Kindly pay for your order.</p>

                      
                 

<form  role="form" action="{{ route('user.thirdpaymentpay') }}" method="post" class="require-validation" data-cc-on-file="false"
                                                    data-stripe-publishable-key="{{ env('STRIPE_KEY') }}"
                                                    id="payment-form">
 
 {{ csrf_field() }}

 <div class="row">
 <!--  <div class="col-md-6">
       <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Coupon Code</label>
            <input type="text" name="coupon_code" id="coupon_code" class="form-control" placeholder="Enter Coupon Code" >
<small style="color: red; font-weight: 500;">Optional: only if you have.</small>
</div>
  </div> -->
  <div class="col-md-6">
    <div class="form-group">
          <label style="color: #000;">Name on Card</label>
            <input class='form-control' size='4' type='text' placeholder="Enter Card Name">
         <small style="color: #000; font-weight: 700;"></small>
        </div>
  </div>
    <div class="col-md-6">
    <div class="form-group">
          <label style="color: #000;">Card Number</label>
    <input autocomplete='off' class='form-control card-number' size='20' type='text' placeholder="Enter Card Number">
        </div>
  </div>
</div>

<!-- <div class="row"> -->
<!--   <div class="col-md-12">
    <div class="form-group">
          <label style="color: #000;">Card Number</label>
    <input autocomplete='off' class='form-control card-number' size='20' type='text' placeholder="Enter Card Number" value="4242424242424242">
        </div>
  </div> -->
  <input type="hidden" name="order_unique_id" id="order_unique_id" value="{{$order->order_unique_id}}">
  <input type="hidden" name="order_id" id="order_id" value="{{$order->order_id}}">
<!--   <div class="col-md-5">
    <div class="form-group">
          <label style="color: #000;">Payment Chioce</label>
    <select class="form-control" id="payment_status" name="payment_status">
        <option value="full">Full Payment</option>
        <option value="half">Part Payment</option>
    </select>
        </div>
  </div> -->
<!-- </div> -->

 

<div class="row">
  <div class="col-md-6">
      <div class="form-group">
          <label style="color: #000;">Expiration Year</label>
            <input class='form-control card-expiry-year' placeholder='YYYY' size='4' type='text'>
        </div>
  </div>

    <div class="col-md-3">
   <div class="form-group">
          <label style="color: #000;">Expiration Month</label>
           <input class='form-control card-expiry-month' placeholder='MM' size='2' type='text'>
         
        </div>
  </div>
    <div class="col-md-3">
    <div class="form-group">
          <label style="color: #000;">CSV</label>
           <input autocomplete='off' class='form-control card-cvc' placeholder='ex. 311' size='4' type='text'>
         
        </div>
  </div>

</div>



      


         <div class='form-row row'>
              <div class='col-md-12 error form-group hide'>
                  <div class='alert-danger alert'>charges of £{{number_format($charge)}} is involve on this payment.</div>
              </div>
              </div>

  
<button class="btn btn-success btn-md " type="submit">Pay Now</button>

  


      </form>

                    </div>
                    <div class="col-lg-4">
                      <div class="border p-3 mt-4 mt-lg-0 rounded">
                        <h4 class="header-title mb-3">Balance</h4>

                        <div class="table-responsive">
                          <table class="table table-centered mb-0">
                            <tbody>

                           
                              
                              
                              <tr class="text-end">
                                <td>
                                  <h6 class="m-0">Sub Total:</h6>
                                </td>
                                <td class="text-end">
                                  {{$symbol}}{{number_format($half)}}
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
                                  {{$symbol}}{{number_format($half)}}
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

  
<script type="text/javascript" src="https://js.stripe.com/v2/"></script>
  
<script type="text/javascript">

$(function() {
    var $form         = $(".require-validation");
  $('form.require-validation').bind('submit', function(e) {
    var $form         = $(".require-validation"),
        inputSelector = ['input[type=email]', 'input[type=password]',
                         'input[type=text]', 'input[type=file]',
                         'textarea'].join(', '),
        $inputs       = $form.find('.required').find(inputSelector),
        $errorMessage = $form.find('div.error'),
        valid         = true;
        $errorMessage.addClass('hide');
 
        $('.has-error').removeClass('has-error');
    $inputs.each(function(i, el) {
      var $input = $(el);
      if ($input.val() === '') {
        $input.parent().addClass('has-error');
        $errorMessage.removeClass('hide');
        e.preventDefault();
      }
    });
  
    if (!$form.data('cc-on-file')) {
      e.preventDefault();
      Stripe.setPublishableKey($form.data('stripe-publishable-key'));
      Stripe.createToken({
        number: $('.card-number').val(),
        cvc: $('.card-cvc').val(),
        exp_month: $('.card-expiry-month').val(),
        exp_year: $('.card-expiry-year').val()
      }, stripeResponseHandler);
    }
  
  });
  
  function stripeResponseHandler(status, response) {
        if (response.error) {
            $('.error')
                .removeClass('hide')
                .find('.alert')
                .text(response.error.message);
        } else {

          $('#loader').show();
            // token contains id, last4, and card type
            var token = response['id'];
            // insert the token into the form so it gets submitted to the server
            $form.find('input[type=text]').empty();
            $form.append("<input type='hidden' name='stripeToken' value='" + token + "'/>");
            $form.get(0).submit();
        }
    }
  
});
</script>           




@endsection