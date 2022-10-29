@extends('AdminLayouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">{{$package->p_name}}</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">Breakdown</li>

                            </ol>
                        </nav>
                    </div>
                </div>

            </div>
        </div>



        <input type="hidden" name="user_type" id="user_type" value="{{auth()->guard('admin')->user()->type}}">




        <!-- Main content -->
        <section class="content">
            <div class="row">
                <div class="col-12">
                    <div class="box">
                        <!-- <div class="box-header with-border bg-twitter">
              <h4 class="box-title" style="color: #fff;">Record</h4>
            </div> -->
                        <div class="box-body">

                            <div class="row">
                                <div class="col-3">
                                    <div class="form-group">
                                        <label>Cohort</label>
                                        <select class="form-control" id="cohort" name="cohort" style="width: 150px;">

                                            <option value="">default</option>
                                            @if(count($cohorts) > 0)
                                            @foreach($cohorts as $cohort)
                                            <option value="{{$cohort->calender_id}}">{{$cohort->batch_name}}</option>
                                            @endforeach
                                            @else
                                            @endif
                                        </select>
                                    </div>
                                </div>

                                <div class="col-3">
                                    <div class="form-group">
                                        <label>Payment Option</label>
                                        <select class="form-control" id="payment" name="payment" style="width: 150px;">

                                            <option value="">default</option>
                                            <option value="half">Part</option>
                                            <option value="first payment">First Payment</option>
                                            <option value="Second payment">Second Payment</option>
                                            <option value="full">Full Payment</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-3">
                                    <div class="form-group">
                                        <label>Country</label>
                                        <select class="form-control" id="country" name="country" style="width: 150px;">

                                            <option value="">default</option>
                                            @if(count($payments) > 0)
                                            @foreach($payments as $payment)
                                            <option value="{{$payment->abbr}}">{{$payment->country_name}}</option>
                                            @endforeach
                                            @else
                                            @endif
                                        </select>
                                    </div>
                                    <input type="hidden" name="package_id" id="package_id"
                                        value="{{$package->package_id}}">
                                    <input type="hidden" name="p_name" id="p_name" value="{{$package->p_name}}">

                                </div>

                                <div class="col-3">
                                    @if(auth()->guard('admin')->user()->type == 'Admin')
                                    <div class="form-group">
                                        <label>Export by filter</label>
                                        <a href="javascript:void(0);" class="btn btn-primary btn-sm"
                                            id="export_btn">Export Data</a>

                                    </div>
                                    @else <div class="form-group">
                                        <label>Export by filter</label>
                                        <a href="javascript:void(0);" class="btn btn-primary btn-sm"
                                            id="export_btn">Export Data</a>

                                    </div> @endif
                                </div>
                            </div>
                            <!-- </form> -->




                            <div class="table-responsive">


                                <table class="table table-centered table-nowrap table-hover table-stripped"
                                    id="orders_datatable">
                                    <thead>
                                        <tr style="font-size: 10px;">
                                            <th>#</th>
                                            <th>User Name</th>

                                            <th>Email</th>
                                            <th>Total Payment</th>
                                            <th>Payment Status</th>


                                            <th>Cohort</th>
                                            <th>Resources</th>

                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr style="font-size: 10px;">
                                            <th>#</th>
                                            <th>User Name</th>

                                            <th>Email</th>
                                            <th>Total Payment</th>
                                            <th>Payment Status</th>
                                            <th>Cohort</th>
                                            <th>Resources</th>
                                        </tr>
                                    </tfoot>

                                    <tbody id="list">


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
<!--   <script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.11.4/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>

      <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script> -->


<script type="text/javascript">
$(document).ready(function() {

    var _tokens = $('input[name=_token]').val();
    var user_type = $('#user_type').val();

    function addCommas(nStr) {

        nStr += '';
        x = nStr.split('.');
        x1 = x[0];
        x2 = x.length > 1 ? '.' + x[1] : '';
        var rgx = /(\d+)(\d{3})/;
        while (rgx.test(x1)) {
            x1 = x1.replace(rgx, '$1' + ',' + '$2');
        }
        return x1 + x2;
    }



    // $('#click').click(function(){
    //   Export();
    // });

    List();

    function List(cohort = "", payment = "", country = "") {
        var package_id = $('#package_id').val();
        var p_name = $('#p_name').val();

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{route('admin.brint.package.breakdown.list')}}",
            method: "POST",
            data: {
                package_id: package_id,
                cohort: cohort,
                payment: payment,
                country: country,
                _tokens: _tokens
            },
            success: function(data) {

                //console.log(data);

                $('#list').empty();

                if (data == '') {
                    $('#list').html('<center><h5>NO RECORD FOUND!</h5></center>');
                } else {

                    var no = 1;
                    $.each(data, function(i, value) {




                        if (value.usercohort == null) {

                            var resources = '<i>No Setup</i>';
                            var cohort =
                                '<button class="btn btn-primary btn-sm" id="open_setup" data-order="' +
                                value.order_unique_id + '" data-package="' + value
                                .package_id + '" data-category="' + value.p_cat_id +
                                '" data-title="' + p_name + '" data-user="' + value.id +
                                '">Setup</button>';
                            var cohort_id = 0;
                        } else {

                            var resources = '<a href="/admin/brint/v2/' + value.package_id +
                                '/' + value.p_cat_id + '/' + value.order_unique_id +
                                '" class="btn btn-info btn-sm">Open</a> <button class="btn btn-warning btn-sm btn-icon" id="open_setup" data-order="' +
                                value.order_unique_id + '" data-package="' + value
                                .package_id + '" data-category="' + value.p_cat_id +
                                '" data-title="' + p_name + '" data-user="' + value.id +
                                '"><i class="fa fa-pencil"></i></button>';
                            var cohort = '<span>' + value.usercohort.batch_name + '</span>';
                            var cohort_id = value.usercohort.calender_id;
                        }



                        ////////////////////////


                        if (value.jobber == null) {
                            var jobber =
                                '<button data-name="' + value.name +
                                '" data-order="' + value.order_unique_id + '" data-id="' +
                                value.id +
                                '" data-package="' + value.package_id +
                                '" data-cohort="' + cohort_id +
                                '" id="open_jobber" class="btn btn-danger btn-sm btn-icon" title="No Job"> <i class="fa fa-briefcase"></i></button>';
                        } else {
                            var jobber =
                                '<button data-id="' +
                                value.id +
                                '" data-cohort="' + cohort_id +
                                '" data-order="' + value.order_unique_id +
                                '" data-package="' + value.package_id +
                                '" id="remove_jobber" class="btn btn-success btn-sm btn-icon" title="Gotten Job"> <i class="fa fa-briefcase"></i></button>';

                        }

                        ////////////////////////////

                        var c = parseFloat(value.coupon_amount);
                        var p = parseFloat(value.amount_paid);
                        var a = c + p;
                        var b = Math.abs(a - parseFloat(value.total_amount));
                        var t = parseFloat(value.total_amount) - parseFloat(value
                            .coupon_amount);

                        //////////////////////////

                        if (user_type == 'Admin') {

                            if (value.payment_status == 'half') {

                                var payment_status =
                                    '<span class="badge badge-info">Part</span> B=> ' +
                                    value.payment_symbol + '' + addCommas(b);

                                var manual =
                                    '<button class="btn btn-dark btn-sm btn-icon" id="manual_open" data-name="' +
                                    value.name + '" data-order="' + value.order_unique_id +
                                    '" data-total="' + t + '" data-symbol="' + value
                                    .payment_symbol + '" data-balance="' + b +
                                    '" data-user_id="' + value.id + '" data-coup="' + value
                                    .coupon_amount + '" data-paid="' + value.amount_paid +
                                    '"><i class="fa fa-money text-white"></i></button>';

                            } else if (value.payment_status == 'first payment') {

                                var payment_status =
                                    '<span class="badge badge-info">First Payment</span> B=> ' +
                                    value.payment_symbol + '' + addCommas(b);

                                var manual =
                                    '<button class="btn btn-dark btn-sm btn-icon" id="manual_open" data-name="' +
                                    value.name + '" data-order="' + value.order_unique_id +
                                    '" data-total="' + t + '" data-symbol="' + value
                                    .payment_symbol + '" data-balance="' + b +
                                    '" data-user_id="' + value.id + '" data-coup="' + value
                                    .coupon_amount + '" data-paid="' + value.amount_paid +
                                    '"><i class="fa fa-money text-white"></i></button>';

                            } else if (value.payment_status == 'second payment') {

                                var payment_status =
                                    '<span class="badge badge-info">Second Payment</span> B=> ' +
                                    value.payment_symbol + '' + addCommas(b);

                                var manual =
                                    '<button class="btn btn-dark btn-sm btn-icon" id="manual_open" data-name="' +
                                    value.name + '" data-order="' + value.order_unique_id +
                                    '" data-total="' + t + '" data-symbol="' + value
                                    .payment_symbol + '" data-balance="' + b +
                                    '" data-user_id="' + value.id + '" data-coup="' + value
                                    .coupon_amount + '" data-paid="' + value.amount_paid +
                                    '"><i class="fa fa-money text-white"></i></button>';

                            } else if (value.payment_status == 'placement') {

                                var payment_status =
                                    '<span class="badge badge-info">Placement</span> B=> ' +
                                    value.payment_symbol + '' + addCommas(b);

                                var manual = '';

                            } else if (value.payment_status == 'manual') {

                                var payment_status =
                                    '<span class="badge badge-info">Manual</span> B=> ' +
                                    value.payment_symbol + '' + addCommas(b);

                                var manual =
                                    '<button class="btn btn-dark btn-sm btn-icon" id="manual_open" data-name="' +
                                    value.name + '" data-order="' + value.order_unique_id +
                                    '" data-total="' + t + '" data-symbol="' + value
                                    .payment_symbol + '" data-balance="' + b +
                                    '" data-user_id="' + value.id + '" data-coup="' + value
                                    .coupon_amount + '" data-paid="' + value.amount_paid +
                                    '"><i class="fa fa-money text-white"></i></button>';

                            } else {
                                var manual = '';
                                var payment_status =
                                    '<span class="badge badge-primary">Full Payment</span>';

                            }

                            var total_payment = value.payment_symbol + '' + addCommas(
                                parseFloat(value.total_amount) - parseFloat(value
                                    .coupon_amount));

                        } else {


                            if (value.payment_status == 'half') {
                                var payment_status =
                                    '<span class="badge badge-info">Part</span> B=> ' +
                                    value.payment_symbol + '' + addCommas(b);;
                                var manual = '';
                            } else if (value.payment_status == 'first payment') {

                                var payment_status =
                                    '<span class="badge badge-info">First Payment</span> B=> ' +
                                    value.payment_symbol + '' + addCommas(b);
                                var manual = '';
                            } else if (value.payment_status == 'second payment') {

                                var payment_status =
                                    '<span class="badge badge-info">Second Payment</span> B=> ' +
                                    value.payment_symbol + '' + addCommas(b);
                                var manual = '';
                            } else if (value.payment_status == 'placement') {
                                var payment_status =
                                    '<span class="badge badge-info">Placement</span> B=> ' +
                                    value.payment_symbol + '' + addCommas(b);
                                var manual = '';
                            } else if (value.payment_status == 'manual') {
                                var payment_status =
                                    '<span class="badge badge-info">Manual</span> B=> ' +
                                    value.payment_symbol + '' + addCommas(b);
                                var manual = '';
                            } else {
                                var payment_status =
                                    '<span class="badge badge-primary">Full Payment</span>';
                                var manual = '';

                            }

                            var total_payment = value.payment_symbol + '' + addCommas(
                                parseFloat(value.total_amount) - parseFloat(value
                                    .coupon_amount));
                        }





                        var list = '<tr style="font-size: 12px;"><td>' + no + '</td><td>' +
                            jobber + ' ' +
                            value.name + ' - ' + value.country_name + '</td><td>' + value
                            .email + '</td><td>' + total_payment + '</td><td>' +
                            payment_status + ' ' + manual + '</td><td>' + cohort +
                            '</td><td>' + resources + '</td></tr>';
                        $('#list').append(list);
                        no++;
                    });

                    $('#orders_datatable').DataTable();
                }



            }

        })

    }









    $("#country").bind("change keyup", function(event) {
        var country = $(this).val();
        var cohort = $('#cohort').val();
        var payment = $('#payment').val();

        List(cohort, payment, country);

    });

    $("#payment").bind("change keyup", function(event) {
        var payment = $(this).val();
        var cohort = $('#cohort').val();
        var country = $('#country').val();

        List(cohort, payment, country);

    });


    $("#cohort").bind("change keyup", function(event) {
        var cohort = $(this).val();
        var payment = $('#payment').val();
        var country = $('#country').val();

        List(cohort, payment, country);

    });


    // $('#filter_btn').click(function(){

    //         var cohort = $('#cohort').val();
    //     var payment = $('#payment').val();
    //     var country = $('#country').val();

    //    List(cohort,payment,country);
    // });



    $('#export_btn').click(function() {

        var cohort = $('#cohort').val();
        var payment = $('#payment').val();
        var country = $('#country').val();
        var package_id = $('#package_id').val();

        if (cohort == '') {
            var cohort2 = 'e';
        } else {
            var cohort2 = cohort;
        }

        if (payment == '') {
            var payment2 = 'e';
        } else {
            var payment2 = payment;
        }

        if (country == '') {
            var country2 = 'e';
        } else {
            var country2 = country;
        }

        // window.open('/admin/csv/brint/package/breakdownNew/'+package_id+'/'+country2+'/'+cohort2+'/'+payment2,'_blank');

        window.location.href = '/admin/csv/brint/package/breakdownNew/' + package_id + '/' + country2 +
            '/' + cohort2 + '/' + payment2;
    });









    $('body').delegate('#open_setup', 'click', function() {

        var order_id = $(this).data('order');
        var category_id = $(this).data('category');
        var package_id = $(this).data('package');
        var title = $(this).data('title');
        var user_id = $(this).data('user');



        $('#title').html(title);
        $('#category_id').val(category_id);
        $('#user_id').val(user_id);
        $('#order_id').val(order_id);

        FetchCalende(package_id);

        $('#BrintModal').show();


    });

    $('#close_up_brint').click(function() {

        $('#BrintModal').hide();

    });





    function FetchCalende(package_id = "") {

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{route('admin.brint.package.fetchcalender')}}",
            method: "POST",
            data: {
                package_id: package_id,
                _tokens: _tokens
            },
            success: function(data) {

                //console.log(data);
                var option = '<option value="">Choose Your Preferred Date</option>';
                $('#calender_id').empty();
                if (data == '') {
                    $('#calender_id').html('<option value="">No Record Found</option>');
                } else {

                    $('#calender_id').append(option);
                    $.each(data, function(i, value) {

                        let start_date = new Date(value.starting_date);
                        var starting_date = start_date.toLocaleString('en-us', {
                            day: 'numeric',
                            month: 'short',
                            year: 'numeric'
                        });

                        let end_date = new Date(value.ending_date);
                        var ending_date = end_date.toLocaleString('en-us', {
                            day: 'numeric',
                            month: 'short',
                            year: 'numeric'
                        });

                        var calender_id = '<option value="' + value.calender_id + '"> ' +
                            value.batch_name + ' ' + starting_date + ' - ' + ending_date +
                            '</option>';
                        //$('#calender_id').html(option);
                        $('#calender_id').append(calender_id);
                    });

                }

            }

        })

    }






    function FetchTime(calender_id = "") {

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{route('admin.brint.package.fetchtime')}}",
            method: "POST",
            data: {
                calender_id: calender_id,
                _tokens: _tokens
            },
            success: function(data) {

                // console.log(data);
                var option = '<option value="">Select Your Preferred Time</option>';
                $('#time_id').empty();
                if (data == '') {
                    $('#time_id').html('<option value="">No Record Found</option>');
                } else {

                    //$('#time_id').append(option);
                    $.each(data, function(i, value) {

                        var time_id = '<option value="' + value.calender_time_id + '">' +
                            value.starting_time + ' - ' + value.ending_time + ' (' + value
                            .day_name + ')</option>';

                        $('#time_id').append(time_id);
                    });

                }

            }

        })

    }



    $("#calender_id").keyup(function() {
        var calender_id = $(this).val();

        FetchTime(calender_id);

    });

    $("#calender_id").bind("change keyup", function(event) {
        var calender_id = $(this).val();

        FetchTime(calender_id);

    });







    $('#submit_setup').click(function(event) {

        event.preventDefault();

        var time_id = $('#time_id').val();
        var calender_id = $('#calender_id').val();
        var category_id = $('#category_id').val();
        var package_id = $('#package_id').val();
        var order_id = $('#order_id').val();
        var user_id = $('#user_id').val();

        var cohort = $('#cohort').val();
        var payment = $('#payment').val();
        var country = $('#country').val();


        if (calender_id == '') {
            swal("Batch!", "Field is Required", "info");
        } else if (time_id == '') {
            swal("Time!", "Field is Required", "info");
        } else {

            swal({
                title: "Are you sure?",
                text: "",
                icon: "warning",
                buttons: [
                    'No, cancel it!',
                    'Yes, I am sure!'
                ],
                dangerMode: true,
            }).then(function(isConfirm) {
                if (isConfirm) {

                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: "{{route('admin.brint.package.brintsetup')}}",
                        method: "POST",
                        data: {
                            time_id: time_id,
                            calender_id: calender_id,
                            category_id: category_id,
                            package_id: package_id,
                            order_id: order_id,
                            user_id: user_id,
                            _tokens: _tokens
                        },
                        success: function(data) {

                            //console.log(data);

                            if (data == 1) {



                                swal("Success!", "Successful", "success");
                                List(cohort, payment, country);


                            } else {
                                swal("Error!", data, "error");

                            }

                        }

                    })


                } else {
                    swal("Cancelled", "No data was sent to database", "info");
                }
            })

        }



    });





    $('body').delegate('#manual_open', 'click', function() {

        var name = $(this).data('name');
        var order = $(this).data('order');
        var symbol = $(this).data('symbol');
        var total = $(this).data('total');
        var balance = $(this).data('balance');
        var user_id = $(this).data('user_id');
        var coup = $(this).data('coup');
        var paid = $(this).data('paid');




        $('#user').html(name);
        $('#user_name').val(name);
        $('#manual_order_id').val(order);
        $('#total_amount').val(total);
        $('#balance').val(balance);
        $('#manual_user_id').val(user_id);
        $('#amount_paid').val(paid);
        $('#coupon_amount').val(coup);
        $('#symbol').html(symbol);
        $('#a_symbol').html(symbol);
        $('#c_symbol').html(symbol);
        $('#b_symbol').html(symbol);
        $('#t_symbol').html(symbol);
        $('#user_symbol').val(symbol);

        $('#ManualOpenModal').show();
    });

    $('#close_up_manual_open').click(function() {
        $('#ManualOpenModal').hide();

    });















    $('#make_manual_payment').on('submit', function(event) {

        event.preventDefault();

        var amount = $('#amount').val();
        var total_amount = $('#total_amount').val();
        var balance = $('#balance').val();
        var coupon_amount = $('#coupon_amount').val();
        var amount_paid = $('#amount_paid').val();

        var cohort = $('#cohort').val();
        var payment = $('#payment').val();
        var country = $('#country').val();



        if (amount == '') {

            $('#message').css('display', 'block');
            $('#message').html('Amount Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else if (amount == 0) {

            $('#message').css('display', 'block');
            $('#message').html('Amount Field cannot be Zero');
            $('#message').addClass('alert-danger');


        } else if (parseFloat(amount) > parseFloat(balance)) {

            $('#message').css('display', 'block');
            $('#message').html('Amount cannot be  greater than Balance');
            $('#message').addClass('alert-danger');


        } else {


            if (confirm("Are you sure?")) {

                $('#message').css('display', 'block');
                $('#message').html('processing.........');
                $('#message').addClass('alert-success');

                $('#loader').show();
                $.ajax({
                    url: "{{ route('admin.manualpayment.manual') }}",
                    method: "POST",
                    data: new FormData(this),
                    dataType: 'JSON',
                    contentType: false,
                    cache: false,
                    processData: false,
                    success: function(data) {

                        console.log(data);


                        if (data == 1) {

                            List(cohort, payment, country);
                            $('#loader').hide();
                            $('#message').hide();

                            swal("Success!", "Paid Successfully", "success");


                            $('#amount').val('');
                            $('#ManualOpenModal').hide();



                        } else {

                            $('#loader').hide();
                            $('#message').hide();

                            swal("Error!", data, "error");

                        }







                    }


                });

            }




        }


    });








    ////////////////////////////////////////////////////////
    $('body').delegate('#open_jobber', 'click', function() {

        var name = $(this).data('name');
        var order = $(this).data('order');
        var id = $(this).data('id');
        var package = $(this).data('package');
        var cohort = $(this).data('cohort');





        $('#jobber_user_id').val(id);
        $('#jobber_order_id').val(order);
        $('#jobber_package_id').val(package);
        $('#jobber_cohort_id').val(cohort);
        $('#jobber_title').html(name);


        $('#JobberModal').show();
    });

    $('#close_up_jobber').click(function() {
        $('#JobberModal').hide();

    });










    $('#submit_jobber').click(function(event) {

        event.preventDefault();

        var jobber_user_id = $('#jobber_user_id').val();
        var jobber_cohort_id = $('#jobber_cohort_id').val();
        var jobber_package_id = $('#jobber_package_id').val();
        var jobber_order_id = $('#jobber_order_id').val();
        var jobber_comment = $('#jobber_comment').val();

        var cohort = $('#cohort').val();
        var payment = $('#payment').val();
        var country = $('#country').val();



        if (jobber_cohort_id == 0) {
            swal("Batch!", "You need to setup cohort first", "info");
        } else if (jobber_comment == '') {
            swal("Comment!", "Field is Required", "info");
        } else {

            swal({
                title: "Are you sure?",
                text: "",
                icon: "warning",
                buttons: [
                    'No, cancel it!',
                    'Yes, I am sure!'
                ],
                dangerMode: true,
            }).then(function(isConfirm) {
                if (isConfirm) {

                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: "{{route('admin.jobber.upload')}}",
                        method: "POST",
                        data: {
                            jobber_user_id: jobber_user_id,
                            jobber_cohort_id: jobber_cohort_id,
                            jobber_package_id: jobber_package_id,
                            jobber_order_id: jobber_order_id,
                            jobber_comment: jobber_comment,
                            _tokens: _tokens
                        },
                        success: function(data) {

                            //console.log(data);

                            if (data == 1) {



                                //swal("Success!", "Successful", "success");
                                List(cohort, payment, country);
                                $('#jobber_comment').val('');
                                $('#JobberModal').hide();


                            } else {
                                swal("Error!", data, "error");

                            }

                        }

                    })


                } else {
                    swal("Cancelled", "No data was sent to database", "info");
                }
            })

        }



    });







    $('body').delegate('#remove_jobber', 'click', function() {


        var id = $(this).data('id');
        var cohorts = $(this).data('cohort');
        var order = $(this).data('order');
        var package = $(this).data('package');

        var cohort = $('#cohort').val();
        var payment = $('#payment').val();
        var country = $('#country').val();

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{route('admin.jobber.delete')}}",
            method: "POST",
            data: {
                id: id,
                cohorts: cohorts,
                order: order,
                package: package,
                _tokens: _tokens
            },
            success: function(data) {

                //console.log(data);

                if (data == 1) {



                    //swal("Success!", "Successful", "success");
                    List(cohort, payment, country);



                } else {
                    swal("Error!", data, "error");

                }

            }

        })

    });










});
</script>



@include('AdminInc.brint_reg')
@include('AdminInc.manual_open')
@include('AdminInc.jobber')
@endsection