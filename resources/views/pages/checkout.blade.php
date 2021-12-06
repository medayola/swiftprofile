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
        <li class="breadcrumb-item" aria-current="page">Checkout</li>
        
      </ol>
    </nav>
  </div>
</div>

</div>
</div>





<?php

$char = (2.90/100) * $total_amount + 0.50;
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

              
              

              <form  role="form" id="payment-form" method="POST" action="{!! URL::to('user/paypal') !!}">
              
              {{ csrf_field() }}

              <div class="row">
                <div class="col-md-6">
                 <div class="form-group">
                   <label for="control-label" style="font-weight: 500; color: #000;">Coupon Code</label>
                   <input type="text" name="coupon_code" id="coupon_code" class="form-control" placeholder="Enter Coupon Code" >
                   <small style="color: red; font-weight: 500;">Optional.</small>
                 </div>
               </div>
               <div class="col-md-6">
                   <div class="form-group">
                  <label style="color: #000;">Payment Chioce</label>
                  <select class="form-control" id="payment_status" name="payment_status">
                    <option value="full">Full Payment</option>
                    <option value="half">Part Payment(50%)</option>
                    <option value="first payment">3-times Payment</option>
                  </select>
                </div>
              </div>
            </div>

            


          


          <div class='form-row row'>
            <div class='col-md-12 error form-group hide'>
              <div class='alert-danger alert'></div>
            </div>
          </div>

          
          <button class="btn btn-success btn-md " type="submit">Pay Now</button>

          


        </form>
        <br />

        <p class="" align="left" style="color: red;"><span><b>Note:</b></span> For security reasons, we do not store or save card holders details. All payments is processed directly by Stripe.</p>

      </div>
      <div class="col-lg-4">
        <div class="border p-3 mt-4 mt-lg-0 rounded">
          <h4 class="header-title mb-3">Order Summary</h4>

          <div class="table-responsive">
            <table class="table table-centered mb-0">
              <tbody>

                @foreach($carts as $cart)

                <tr>
                  <td>
                    <img src="../../../images/product_images/{{$cart->p_icon}}" class="rounded me-2" height="48" />
                    <p class="m-0 d-inline-block align-middle">
                      <a href="#" class="text-body fw-500">{{$cart->p_name}}</a>
                      <br>
                      <small>{{$cart->category_name}}</small>
                    </p>
                  </td>
                  <td class="text-end">
                    {{$symbol}}{{number_format($cart->p_price * $rate)}}
                  </td>
                </tr>

                @endforeach
                
                
                <tr class="text-end">
                  <td>
                    <h6 class="m-0">Sub Total:</h6>
                  </td>
                  <td class="text-end">
                    {{$symbol}}{{number_format($total_amount * $rate)}}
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
                                  {{$symbol}}{{number_format($total_amount * $rate)}}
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