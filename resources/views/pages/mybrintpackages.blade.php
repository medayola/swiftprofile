@extends('layouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">My Brint Package</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">Packages</li>

                            </ol>
                        </nav>
                    </div>
                </div>

            </div>
        </div>






        <!-- Main content -->
        <section class="content">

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




            <div class="row">
                <div class="col-12">
                    <div class="box">
                        <!-- <div class="box-header with-border bg-twitter">
              <h4 class="box-title" style="color: #fff;">Record</h4>
            </div> -->
                        <div class="box-body">





                            <div class="table-responsive">
                                <table class="table table-centered table-nowrap table-hover table-stripped" id="coupons_datatable">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Package Name</th>
                                            <th>Interview Prep</th>

                                            <th>Payment Status</th>
                                            <th>Cohort</th>

                                            <th>Status</th>
                                            <th>Resources</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <th>#</th>
                                        <th>Package Name</th>
                                        <th>Interview Prep</th>

                                        <th>Payment Status</th>
                                        <th>Cohort</th>

                                        <th>Status</th>
                                        <th>Resources</th>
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
<script type="text/javascript">
    $(document).ready(function() {

        function validateEmail(email) {
            var re = /\S+@\S+\.\S+/;
            return re.test(email);
        }


        var _tokens = $('input[name=_token]').val();



        List();

        function List() {

            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{route('user.mybrintpackages.list')}}",
                method: "POST",
                data: {
                    _tokens: _tokens
                },
                success: function(data) {

                    //console.log(data);
                    $('#list').empty();

                    if (data == '') {

                    } else {
                        var no = 1;

                        $.each(data, function(i, value) {

                            if (value.payment_status == 'half') {
                                var payment_status = '<a href="/user/balance/' + value
                                    .order_unique_id +
                                    '" class="btn btn-success btn-sm">Balance up</a>';
                            } else if (value.payment_status == 'first payment') {
                                var payment_status = '<a href="/user/secondpayment/' + value
                                    .order_unique_id +
                                    '" class="btn btn-success btn-sm">second payment</a>';
                            } else if (value.payment_status == 'second payment') {
                                var payment_status = '<a href="/user/thirdpayment/' + value
                                    .order_unique_id +
                                    '" class="btn btn-success btn-sm">final payment</a>';
                            } else if (value.payment_status == 'placement') {
                                var payment_status =
                                    '<span class="badge badge-info">Placement</span>  - <a href="/user/placement/details/' +
                                    value.order_unique_id +
                                    '" class="btn btn-success btn-sm">Pay</a>';
                            } else if (value.payment_status == 'manual') {
                                var payment_status =
                                    '<span class="badge badge-info">Placement</span>  - ';
                            } else {
                                var payment_status =
                                    '<span class="badge badge-primary">Full Payment</span>';
                            }


                            if (value.reg == null) {
                                var status = '<i>Setup</i>';
                                var resources = '<i>Setup</i>';
                                var cohort =
                                    '<button class="btn btn-primary btn-sm" id="open_setup" data-order="' +
                                    value.order_unique_id + '" data-package="' + value
                                    .package_id + '" data-category="' + value.p_cat_id +
                                    '" data-title="' + value.p_name + '">Setup Now !!</button>';
                            } else {

                                let start_date = new Date(value.reg.starting_date);
                                var starting_date = start_date.toLocaleString('en-us', {
                                    day: 'numeric',
                                    month: 'short',
                                    year: 'numeric'
                                });


                                var status = '<span class="badge badge-primary">' + value.reg
                                    .status + '</span>';
                                var resources = '<a href="/user/brint/v2/' + value.package_id +
                                    '/' + value.p_cat_id + '/' + value.order_unique_id +
                                    '" class="btn btn-success btn-sm">Open</a>';
                                var cohort = '<span>' + value.reg.batch_name + ' - ' +
                                    starting_date + '</span>';
                            }



                            //////////IntervievPrep////////

                            if (value.interviewprep != null && value.reg != null) {
                                if (value.reg.interview_prep_cohort_access != null && value
                                    .reg != null) {
                                    if (value.reg.interview_prep_access == null && value.reg !=
                                        null) {
                                        //////////

                                        if (value.reg.prep_saved == null) {
                                            var interviewprep =
                                                '<a href="/user/interviewprep/' + btoa(value.reg
                                                    .brint_reg_id) +
                                                '" class="btn btn-sm btn-info">Start</a>';
                                        } else {
                                            var interviewprep =
                                                '<a href="' + value.reg
                                                .prep_saved.route +
                                                '" class="btn btn-sm btn-dark">Continue</a>';
                                        }

                                        ///////////
                                    } else {
                                        var interviewprep = 'NO ACCESS';
                                    }
                                } else {
                                    var interviewprep = 'NO COHORT ACCESS';
                                }
                            } else {
                                var interviewprep = '<i>NULL</i>';
                            }


                            var list = '<tr><td>' + no + '</td><td>' + value.p_name +
                                '</td><td>' + interviewprep + '</td><td>' + payment_status +
                                '</td><td>' + cohort +
                                '</td><td>' + status + '</td><td>' + resources + '</td></tr>';
                            $('#list').append(list);
                            no++;
                        });

                    }

                    $('#coupons_datatable').DataTable();

                }

            })

        }












        $('body').delegate('#open_setup', 'click', function() {

            var order_id = $(this).data('order');
            var category_id = $(this).data('category');
            var package_id = $(this).data('package');
            var title = $(this).data('title');



            $('#title').html(title);
            $('#category_id').val(category_id);
            $('#package_id').val(package_id);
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
                url: "{{route('user.fetchcalender')}}",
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

                            var calender_id = '<option value="' + value.calender_id + '">' +
                                starting_date + ' - ' + ending_date + '</option>';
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
                url: "{{route('user.fetchtime')}}",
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
                            url: "{{route('user.brintsetup')}}",
                            method: "POST",
                            data: {
                                time_id: time_id,
                                calender_id: calender_id,
                                category_id: category_id,
                                package_id: package_id,
                                order_id: order_id,
                                _tokens: _tokens
                            },
                            success: function(data) {

                                //console.log(data);

                                if (data == 1) {



                                    swal("Success!", "Successful", "success");
                                    List();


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











    });
</script>

@include('Inc.brint')


@endsection