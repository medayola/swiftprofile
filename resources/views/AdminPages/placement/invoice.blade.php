@extends('AdminLayouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">Placement Invoice</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">Invoice: {{$id}}</li>

                            </ol>
                        </nav>
                    </div>
                </div>

            </div>
        </div>



        <!-- Main content -->
        <section class="invoice printableArea">
            <div class="row">
                <div class="col-sm-6">
                    <div class="float-end mt-3">
                        <span class="light-logo text-dark"><img src="{{asset('images/logo-dark-text.png')}}"
                                alt="logo"></span><br /><br />

                        <p class="text-muted ">At SwiftProfile, we will help you with simulated learning, mentoring and
                            a strong profile with or without previous background in Tech.</p>
                        <p class="text-dark">Website: <a href="https://swiftprofile.com/">swiftprofile.com</a></p>
                        <p class="text-dark">Email: <a
                                href="mailto:support@swiftprofile.com">support@swiftprofile.com</a></p>
                        <p class="text-dark">Phone: <a href="tel:+44 73 7723 2501">+44 73 7723 2501</a></p>
                    </div>

                </div><!-- end col -->
                <div class="col-sm-4 offset-sm-2">
                    <div class="mt-3 float-sm-end">
                        <p class="text-fade">
                            <sapn class="text-dark">Placement ID: </sapn> &nbsp;&nbsp;&nbsp;&nbsp; <span
                                class="float-end">{{$id}}</span>
                        </p>
                        @if($placement->placement_status == 'approved')
                        <p class="text-fade">
                            <sapn class="text-dark">Placement Status: </sapn> &nbsp;&nbsp;<span
                                class="badge bg-success float-end">
                                Approved</span>
                        </p>


                        @else

                        <p class="text-fade">
                            <sapn class="text-dark">Placement Status: </sapn> &nbsp;&nbsp;<span
                                class="badge bg-danger float-end">
                                Rejected</span>
                        </p>
                        @endif

                        <p class="text-fade">
                            <sapn class="text-dark">Total Amount: </sapn> <span
                                class="badge bg-success float-end">£{{number_format($placement->amount + $placement->coupon_amount)}}</span>
                        </p>

                        @if($placement->amount == $placement->paid)
                        <p class="text-fade">
                            <sapn class="text-dark">Payment Status: </sapn> <span
                                class="badge bg-success float-end">Paid</span>
                        </p>

                        @elseif($placement->paid == 0)
                        <p class="text-fade">
                            <sapn class="text-dark">Payment Status: </sapn> <span class="badge bg-danger float-end">No
                                Payment</span>
                        </p>
                        @else

                        <p class="text-fade">
                            <sapn class="text-dark">Payment Status: </sapn> <span
                                class="badge bg-warning float-end">Part</span>
                        </p>
                        @endif

                        <p class="text-fade">
                            <sapn class="text-dark">Placement Date: </sapn> <span
                                class="float-end">{{date('M d, Y', strtotime($placement->created_at))}}</span>
                        </p>

                        @if($placement->coupon_amount != 0)
                        <p class="text-fade">
                            <sapn class="text-dark">Coupon: </sapn> &nbsp;&nbsp;&nbsp;<span
                                class="float-end">{{$placement->coupon}}</span>
                        </p>
                        <p class="text-fade">
                            <sapn class="text-dark">Coupon %: </sapn> &nbsp;&nbsp;&nbsp;<span
                                class="float-end">{{$placement->coupon_percentage}}%</span>
                        </p>
                        <p class="text-fade">
                            <sapn class="text-dark">Coupon Discount: </sapn> &nbsp;&nbsp;&nbsp;<span
                                class="float-end">£{{number_format($placement->coupon_amount)}}</span>
                        </p>

                        @endif
                    </div>
                </div><!-- end col -->
            </div>
            <!-- end row -->

            <div class="row mt-4">
                <div class="col-sm-4 text-fade">
                    <h6 class="text-dark">Billing Address</h6>
                    <address>
                        {{$placement->first_name}} - {{$placement->second_name}}<br>
                        {{$placement->school_name}} - {{$placement->course}}<br>

                        <abbr title="Phone">P:</abbr> {{$placement->contact_number}}
                    </address>
                </div> <!-- end col-->

                <div class="col-sm-4 text-fade">

                </div>

                <div class="col-sm-4">
                    <div class="text-sm-end">
                        <!--             <img src="../../../images/qrcode.png" alt="barcode-image" class="w-150 img-fluid me-2" /> -->
                        <img src="/fpdf/qr_generator.php?code=Order-ID:{{$id}},Order Date:{{date('M d, Y', strtotime($placement->created_at))}},By:{{$placement->first_name}},User-Verification-Code:{{$placement->school_name}}"
                            alt="barcode-image" class="w-150 img-fluid me-2" />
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
                                    <th class="text-dark">rate</th>
                                    <th class="text-dark">Discount</th>
                                    <th class="text-end text-dark">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; ?>


                                <tr>
                                    <td>{{$no}}</td>
                                    <td>
                                        <span class="text-dark">Placement-{{$id}}</span> <br />
                                        {{$placement->starting_date}} - {{$placement->ending_date}}
                                    </td>
                                    <td>£{{number_format($placement->amount + $placement->coupon_amount)}}</td>
                                    <td class="text-end">£{{number_format($placement->coupon_amount) }}</td>
                                    <td>£{{number_format($placement->amount)}}</td>
                                </tr>
                                <?php $no++; ?>



                            </tbody>
                        </table>
                    </div> <!-- end table-responsive-->
                </div> <!-- end col -->
            </div>
            <!-- end row -->

            <div class="row">
                <div class="col-sm-6 text-fade">
                    <!-- <div class="clearfix pt-3">
                        <h5 class="text-dark">Notes:</h5>
                        <small>
                            All accounts are to be paid within 7 days from receipt of
                            invoice. To be paid by cheque or credit card or direct payment
                            online. If account is not paid within 7 days the credits details
                            supplied as confirmation of work undertaken will be charged the
                            agreed quoted fee noted above.
                        </small>
                    </div> -->
                </div> <!-- end col -->
                <div class="col-sm-6">
                    <div class="float-end text-fade mt-3 mt-sm-0">
                        <p><span class="text-dark">Sub-total: </span> <span class="float-end">
                                £{{number_format($placement->amount)}}</span></p>

                        <p><span class="text-dark">Discount: </span> <span class="float-end">
                                £{{number_format($placement->coupon_amount)}}</span></p>
                        <p><span class="text-dark">Total: </span> <span class="float-end">
                                £{{number_format($placement->amount + $placement->coupon_amount)}}</span></p>

                        <h3><small>Paid:</small> £{{number_format($placement->paid)}}</h3>
                    </div>
                    <div class="clearfix"></div>
                </div> <!-- end col -->
            </div>
            <!-- end row-->

            <div class="d-print-none mt-4">
                <div class="text-end">
                    <a href="javascript:window.print()" class="btn btn-primary-light me-10"><i
                            class="mdi mdi-printer"></i> Print</a>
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
$(document).ready(function() {

    var _tokens = $('input[name=_token]').val();

    $('#orders_datatable').DataTable();












});
</script>




@endsection