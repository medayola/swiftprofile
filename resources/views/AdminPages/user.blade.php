@extends('AdminLayouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">SwiftProfile</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">Users</li>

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
                        <!-- 	<div class="box-header with-border bg-twitter">
						  <h4 class="box-title" style="color: #fff;">Record</h4>
						</div -->
                        <div class="box-body">



                            <a href="{{route('admin.csv.users')}}" class="btn btn-info btn-sm">Export Users</a>

                            <div class="table-responsive">
                                <table class="table table-centered table-nowrap table-hover table-stripped"
                                    id="coupons_datatable">
                                    <thead>
                                        <tr style="font-size: 11px;">
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Wallet</th>
                                            <th>Phone</th>
                                            <th>Consultation</th>
                                            <th>Action</th>
                                            <th>Created At</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr style="font-size: 11px;">
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Wallet</th>
                                            <th>Phone</th>
                                            <th>Consultation</th>
                                            <th>Action</th>
                                            <th>Date</th>
                                        </tr>
                                    </tfoot>

                                    <tbody id="user_lists">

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

    var _tokens = $('input[name=_token]').val();
    var user_type = $('#user_type').val();


    fetchUsers();

    $('body').delegate('#delete_file', 'click', function(e) {

        e.preventDefault();
        var id = $(this).data('id');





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
                    url: "{{route('admin.user.delete')}}",
                    method: "POST",
                    data: {
                        id: id,
                        _tokens: _tokens
                    },
                    success: function(data) {

                        //console.log(data)


                        if (data == 'success') {
                            //   swal({
                            //   title: "Success!",
                            //   text: "Deleted Successfully",
                            //   icon: "success",
                            //   timer: 3000,
                            //   showConfirmButton: false

                            // })
                            //    $('.overlays').hide();
                            //    window.location.reload();
                            fetchUsers();
                        } else {
                            swal({
                                title: "Opps!",
                                text: data,
                                icon: "error",
                                timer: 3000,
                                showConfirmButton: false

                            })
                            $('.overlays').hide();
                        }



                    }

                })




            } else {
                swal("Cancelled", "No data was sent to database", "info");
            }
        })


        //}

    });





    function fetchUsers() {

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{route('admin.user.fetchUsers')}}",
            method: "POST",
            data: {
                _tokens: _tokens
            },
            success: function(data) {

                //console.log(data);
                $('#user_lists').empty();

                if (data == '') {

                } else {
                    var no = 1;
                    $.each(data, function(i, value) {

                        if (value.consulted.length > 0) {
                            var consult =
                                ' <button class="btn btn-danger btn-sm" id="consult_btn" data-type="consulted" data-id="' +
                                value.id + '">Consulted</button>';
                        } else {
                            var consult =
                                '<button class="btn btn-success btn-sm" id="consult_btn" data-type="consult" data-id="' +
                                value.id + '">Consult</button>';
                        }

                        if (user_type == 'Admin') {
                            var delete_account = '<a href="account/' + value.id +
                                '" class="btn btn-primary btn-sm" btn-icon><i class="fa fa-user"></i></a> <a href="javascript:void(0);" class="btn btn-danger btn-icon btn-sm" data-id="' +
                                value.id +
                                '" id="delete_file"><i class="fa fa-trash"></i></a>';
                        } else {
                            var delete_account = '<a href="account/' + value.id +
                                '" class="btn btn-primary btn-sm" btn-icon><i class="fa fa-user"></i></a> ';
                        }


                        var user_lists = '<tr style="font-size: 11px;"><td>' + no +
                            '</td><td>' + value.name + '</td><td>' + value.email +
                            '</td><td>' + value.payment_symbol + ' ' + value.wallet +
                            '</td><td>' + value.phone_no + ' ' + value.country_name +
                            '</td><td>' + consult + '</td><td>' + delete_account +
                            '</td><td>' + value.time_created + '</td></tr>';
                        $('#user_lists').append(user_lists);
                        no++;
                    });

                }

                $('#coupons_datatable').DataTable();

            }



        })

    }














    $('body').delegate('#consult_btn', 'click', function(e) {

        e.preventDefault();
        var id = $(this).data('id');
        var type = $(this).data('type');





        // swal({
        //       title: "Are you sure?",
        //       text:"",
        //       icon: "warning",
        //       buttons: [
        //         'No, cancel it!',
        //         'Yes, I am sure!'
        //       ],
        //       dangerMode: true,
        //     }).then(function(isConfirm) {
        //       if (isConfirm) {


        $.ajax({

            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{route('admin.consultation.consult')}}",
            method: "POST",
            data: {
                id: id,
                type: type,
                _tokens: _tokens
            },
            success: function(data) {

                //console.log(data)




                if (type == 'consult') {

                    if (data == 1) {
                        //   swal({
                        //   title: "Success!",
                        //   text: "Consulted Successfully",
                        //   icon: "success",
                        //   timer: 3000,
                        //   showConfirmButton: false

                        // })
                        //    $('.overlays').hide();
                        //    window.location.reload();

                        fetchUsers();
                    } else {
                        swal({
                            title: "Opps!",
                            text: data,
                            icon: "error",
                            timer: 3000,
                            showConfirmButton: false

                        })
                        $('.overlays').hide();
                    }



                } else {


                    if (data == 1) {
                        //   swal({
                        //   title: "Success!",
                        //   text: "Remove Successfully",
                        //   icon: "success",
                        //   timer: 3000,
                        //   showConfirmButton: false

                        // })
                        //    $('.overlays').hide();
                        //    window.location.reload();
                        fetchUsers();
                    } else {
                        swal({
                            title: "Opps!",
                            text: data,
                            icon: "error",
                            timer: 3000,
                            showConfirmButton: false

                        })
                        $('.overlays').hide();
                    }
                }












            }

        })




        //   } else {
        //     swal("Cancelled", "No data was sent to database" ,"info");
        //   }
        // })


        //}

    });








});
</script>


@endsection