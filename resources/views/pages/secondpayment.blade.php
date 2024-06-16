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
                                <li class="breadcrumb-item" aria-current="page">Second Payment:
                                    {{$order->order_unique_id}}</li>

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

  $fifty = (50/100) * $order->total_amount;
  $three = (50/100) * $fifty;
 
  $half = $three;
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

                                    <p class="text-muted mb-4">Kindly pay your second payment.</p>




                                    <form role="form" id="payment-form" method="POST"
                                        action="{!! URL::to('user/secondpaypal') !!}">

                                        {{ csrf_field() }}


                                        <input type="hidden" name="order_unique_id" id="order_unique_id"
                                            value="{{$order->order_unique_id}}">
                                        <input type="hidden" name="order_id" id="order_id" value="{{$order->order_id}}">








                                        @if($order->payment_status == 'first payment')
                                        <button class="btn btn-success btn-md " type="submit">Pay Now</button>

                                        @else

                                        @endif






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






@endsection