@extends('AdminLayouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">Brint Manual Payment</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">Create</li>
                                <li class="breadcrumb-item active" aria-current="page"><a
                                        href="{{route('admin.badge.index')}}">View</a></li>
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

                        <div class="box-body">



                            <form id="make_manual_payment" method="POST" enctype="multipart/form-data">
                                <div class="alert" id="message" style="display: none;"></div>
                                {{ csrf_field() }}


                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="control-label"
                                                style="font-weight: 500; color: #000;">User-name</label>
                                            <input type="text" class="form-control" value="{{$user->name}}" readonly>
                                            <small style="color: #000; font-weight: 500;"></small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="control-label"
                                                style="font-weight: 500; color: #000;">User-email</label>
                                            <input type="text" class="form-control" value="{{$user->email}}" readonly>
                                            <small style="color: #000; font-weight: 500;"></small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="control-label"
                                                style="font-weight: 500; color: #000;">Package</label>
                                            <select class="form-control" id="package_id" name="package_id">
                                                <option value="">Select</option>
                                                @foreach($packages as $pac)
                                                <option value="{{$pac->package_id}}">{{$pac->p_name}}</option>
                                                @endforeach
                                            </select>
                                            <small style="color: #000; font-weight: 500;"></small>
                                        </div>
                                    </div>


                                </div>
                                @foreach($payments as $payment)
                                <input type="hidden" name="user_id" id="user_id" value="{{$user->id}}">
                                <input type="hidden" name="payment_symbol" id="payment_symbol"
                                    value="{{$payment->payment_symbol}}">
                                <input type="hidden" name="rate" id="rate" value="{{$payment->rate}}">

                                <hr>

                                <div class="row">
                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #000;">Cohort /
                                                Batch</label>
                                            <select class="form-control" id="calender_id" name="calender_id">
                                                <option value="">Select</option>

                                            </select>
                                            <small style="color: #000; font-weight: 500;"></small>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #000;">Price *
                                                rate</label>
                                            <div class="input-group mb-3">
                                                <span class="input-group-text bg-primary"><i class=""
                                                        id="">{{$payment->payment_symbol}}</i></span>
                                                <input type="text" name="p_price" id="p_price" class="form-control"
                                                    value="0" readonly>
                                            </div>
                                            <small style="color: #fff; font-weight: 500;"></small>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #000;">Coupon
                                                Code</label>
                                            <input type="text" name="coupon_code" id="coupon_code" class="form-control"
                                                placeholder="Enter Coupon Code">
                                            <small style="color: #0828B9; font-weight: 500;">Optional.</small>
                                        </div>
                                    </div>

                                </div>


                                <hr>

                                <div class="row">
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #000;">Coupon
                                                Rate</label>
                                            <input type="text" name="coupon_rate" id="coupon_rate" class="form-control"
                                                readonly>

                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #000;">Coupon
                                                Discount</label>
                                            <div class="input-group mb-3">
                                                <span class="input-group-text bg-primary"><i class=""
                                                        id="">{{$payment->payment_symbol}}</i></span>
                                                <input type="text" name="coupon_bonus" id="coupon_bonus"
                                                    class="form-control" value="0" readonly>
                                            </div>

                                        </div>
                                    </div>


                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label for="control-label"
                                                style="font-weight: 500; color: #000;">Amount</label>
                                            <div class="input-group mb-3">
                                                <span class="input-group-text bg-primary"><i class=""
                                                        id="">{{$payment->payment_symbol}}</i></span>
                                                <input type="text" name="amount" id="amount" class="form-control"
                                                    placeholder="Enter Amount">
                                            </div>

                                        </div>
                                    </div>


                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #000;">Total
                                                Amount</label>
                                            <div class="input-group mb-3">
                                                <span class="input-group-text bg-primary"><i class=""
                                                        id="">{{$payment->payment_symbol}}</i></span>
                                                <input type="text" name="total_amount" id="total_amount"
                                                    class="form-control" value="0" readonly>
                                            </div>

                                        </div>
                                    </div>


                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #000;">Payment
                                                Comment</label>
                                            <textarea cols="" rows="" class="form-control" name="comment" id="comment"
                                                placeholder="Say Something....."></textarea>
                                            <small style="color: red;">Optional</small>
                                        </div>
                                    </div>


                                </div>

                                @endforeach


                                <div>
                                    <div class="loader"></div>
                                    <button class="btn btn-info btn-sm" type="submit" value="Create">
                                        <i class="fa fa-plus-circle fa-lg"></i> Create
                                    </button>


                                </div>

                        </div>

                    </div>











                    </form>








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
<script src="{{ asset('vendor/unisharp/laravel-ckeditor/ckeditor.js') }}"></script>
<!--   <script>
    CKEDITOR.replace('comment');
  
</script> -->
<script type="text/javascript">
$(document).ready(function() {

    function validateEmail(email) {
        var re = /\S+@\S+\.\S+/;
        return re.test(email);
    }

    var _tokens = $('input[name=_token]').val();



    $('#make_manual_payment').on('submit', function(event) {

        event.preventDefault();

        var package_id = $('#package_id').val();
        var calender_id = $('#calender_id').val();
        var coupon_code = $('#coupon_code').val();
        var coupon_rate = $('#coupon_rate').val();
        var amount = $('#amount').val();
        // var total_amount = $('#total_amount').val();
        var p_price = $('#p_price').val();
        //var trial_amount = $('#trial_amount').val();

        //     else if (trial_amount == 0) {

        // $('#message').css('display', 'block');
        // $('#message').html('Total Amount Field Must not be Zero (0)');
        // $('#message').addClass('alert-danger');


        //   }



        if (package_id == '') {

            $('#message').css('display', 'block');
            $('#message').html('Package Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else if (calender_id == '') {

            $('#message').css('display', 'block');
            $('#message').html('Calender Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else if (parseFloat(p_price) == 0) {

            $('#message').css('display', 'block');
            $('#message').html('Package Price Field Must not be Zero (0)');
            $('#message').addClass('alert-danger');


        } else if (parseFloat(amount) == 0) {

            $('#message').css('display', 'block');
            $('#message').html('Amount Field Must not be Zero (0)');
            $('#message').addClass('alert-danger');


        } else if (parseFloat(amount) > parseFloat(p_price)) {

            $('#message').css('display', 'block');
            $('#message').html('Amount is greater than Total Amount');
            $('#message').addClass('alert-danger');


        } else if (coupon_code != '' && coupon_rate == '') {

            $('#message').css('display', 'block');
            $('#message').html('Coupon Issue');
            $('#message').addClass('alert-danger');


        } else {

            if (confirm("Are you sure?")) {

                $('#message').css('display', 'block');
                $('#message').html('processing.........');
                $('#message').addClass('alert-success');

                $('#loader').show();


                $.ajax({
                    url: "{{ route('admin.manualpayment.makeOrder') }}",
                    method: "POST",
                    data: new FormData(this),
                    dataType: 'JSON',
                    contentType: false,
                    cache: false,
                    processData: false,
                    success: function(data) {

                        //console.log(data);


                        if (data == 1) {

                            $('#loader').hide();
                            $('#message').hide();

                            //   swal("Success!", "Created Successfully", "success");
                            // window.location.reload();

                            alert('Success, ........redirecting now!');
                            window.location.href = '/admin/manualpayment/create';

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








    function FetchCalender(package_id = "") {

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{route('admin.brint.fetchbatches')}}",
            method: "POST",
            data: {
                package_id: package_id,
                _tokens: _tokens
            },
            success: function(data) {

                //console.log(data);
                var option = '<option value="">Select</option>';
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

                        var calender_id = '<option value="' + value.calender_id + '">' +
                            value.batch_name + ' (' + starting_date + ' - ' + ending_date +
                            ')</option>';
                        //$('#calender_id').html(option);
                        $('#calender_id').append(calender_id);
                    });

                }

            }

        })

    }







    $("#package_id").keyup(function() {

        $('#coupon_code').val('');
        $('#coupon_rate').val('');
        $('#coupon_bonus').val('0');
        // $('#trial_amount').val('0');
        $('#amount').val('0');
        $('#total_amount').val('0');


        var package_id = $(this).val();
        var rate = $('#rate').val();




        if (package_id == '') {
            FetchCalender(package_id);
            FetchPrice(package_id, rate);

        } else {
            FetchCalender(package_id);
            FetchPrice(package_id, rate);

        }






    });

    $("#package_id").bind("change keyup", function(event) {

        $('#coupon_code').val('');
        $('#coupon_rate').val('');
        $('#coupon_bonus').val('0');
        // $('#trial_amount').val('0');
        $('#amount').val('0');
        $('#total_amount').val('0');

        var package_id = $(this).val();
        var rate = $('#rate').val();



        if (package_id == '') {
            FetchCalender(package_id);
            FetchPrice(package_id, rate);
            //FetchCoupon(coupon_code);
        } else {
            FetchCalender(package_id);
            FetchPrice(package_id, rate);
        }



    });






    // $("#calender_id").keyup(function(){

    //   var cohort_id = $(this).val();


    //  });

    // $("#calender_id").bind("change keyup", function(event){
    //   var cohort_id = $(this).val();

    //  });











    function FetchPrice(package_id, rate) {

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{route('admin.manualpayment.fetchPrice')}}",
            method: "POST",
            data: {
                package_id: package_id,
                _tokens: _tokens
            },
            success: function(data) {

                //console.log(data);
                var coupon_bonus = $('#coupon_bonus').val();
                $('#p_price').empty();
                if (data == '') {
                    var p_price = 0;
                    $('#p_price').val(p_price);
                    $('#total_amount').val('0');
                    //TotalAmount(p_price,coupon_bonus)
                } else {

                    var p_price = data * rate;
                    // $('#p_price').val(p_price);
                    // $('#total_amount').val(p_price);

                    $('#p_price').val(Math.round(p_price));
                    $('#total_amount').val(Math.round(p_price));

                    //TotalAmount(p_price,coupon_bonus)

                }


            }

        })

    }




    function TotalAmount(p_price, coupon_bonus) {

        // var total_amount = parseFloat(p_price) - parseFloat(coupon_bonus);
        var total_amount = parseFloat(p_price);

        // $('#total_amount').val(total_amount);
    }






    function FetchCoupon(coupon_code = "") {

        var user_id = $('#user_id').val();

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{route('admin.manualpayment.fetchCoupon')}}",
            method: "POST",
            data: {
                coupon_code: coupon_code,
                user_id: user_id,
                _tokens: _tokens
            },
            success: function(data) {

                //console.log(data);

                $('#coupon_bonus').empty();
                $('#coupon_rate').empty();
                var p_price = $('#p_price').val();
                if (data == '') {
                    var coupon_rate = '';
                    var coupon_bonus = 0;
                    $('#coupon_bonus').val(coupon_bonus);
                    $('#coupon_rate').val(coupon_rate);
                    // $('#trial_amount').val('0');
                    $('#amount').val('0');

                    var total_amount = parseFloat(p_price) - parseFloat(coupon_bonus);

                    $('#total_amount').val(Math.round(total_amount));
                    //TotalAmount(p_price,coupon_bonus)

                    $('#message').css('display', 'block');
                    $('#message').html('Invalid coupon code / used coupon code');
                    $('#message').addClass('alert-danger');


                } else {

                    $('#message').hide();

                    $.each(data, function(i, value) {

                        var coupon_rate = value.percentage;
                        var coupon_bonus = (coupon_rate / 100) * parseFloat(p_price);

                        $('#coupon_bonus').val(Math.round(coupon_bonus));
                        $('#coupon_rate').val(coupon_rate);
                        // $('#trial_amount').val('0');
                        $('#amount').val('0');

                        var total_amount = parseFloat(p_price) - parseFloat(coupon_bonus);

                        $('#total_amount').val(Math.round(total_amount));
                        //TotalAmount(p_price,coupon_bonus)

                    });

                }

            }

        })

    }




    $("#coupon_code").keyup(function() {
        var coupon_code = $(this).val();

        FetchCoupon(coupon_code);

    });



    $("#coupon_code").bind("change keyup", function(event) {
        var coupon_code = $(this).val();

        FetchCoupon(coupon_code);

    });




    // $("#amount").keyup(function(){
    //     var amount = $(this).val();
    //    var coupon_bonus = $('#coupon_bonus').val();
    //     var p_price = $('#p_price').val();
    //    var total_amount = parseFloat(p_price) - parseFloat(coupon_bonus);

    //    $('#total_amount').val(total_amount);


    //  });



    // $("#amount").bind("change keyup", function(event){
    //     var amount = $(this).val();
    //    var coupon_bonus = $('#coupon_bonus').val();
    //     var p_price = $('#p_price').val();
    //    var total_amount = parseFloat(p_price) - parseFloat(coupon_bonus);

    //    $('#total_amount').val(total_amount);


    //  });







});
</script>


@endsection