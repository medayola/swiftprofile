@extends('AdminLayouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">Payment Reminder</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">Record</li>
                                <li class="breadcrumb-item active" aria-current="page"><a
                                        href="{{route('admin.payment.reminder.create')}}">Create</a></li>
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
                        <!-- <div class="box-header with-border">
						  <h4 class="box-title" style="color: #fff;">Record</h4>
						</div> -->
                        <div class="box-body">





                            <div class="table-responsive">
                                <table class="table table-centered table-nowrap table-hover table-stripped"
                                    id="coupons_datatable">
                                    <thead>
                                        <tr style="font-size: 11px;">
                                            <th>#</th>
                                            <th>Title</th>
                                            <th>Status</th>
                                            <th>Total</th>
                                            <th>Pending</th>
                                            <th>Sent</th>
                                            <th>Paid</th>
                                            <th>Owing</th>
                                            <th>Action</th>
                                            <th>Created At</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr style="font-size: 11px;">
                                            <th>#</th>
                                            <th>Title</th>
                                            <th>Status</th>
                                            <th>Total</th>
                                            <th>Pending</th>
                                            <th>Sent</th>
                                            <th>Paid</th>
                                            <th>Owing</th>
                                            <th>Action</th>
                                            <th>Created At</th>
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
<script type="text/javascript">
$(document).ready(function() {

    var _tokens = $('input[name=_token]').val();
    // $('#coupons_datatable').DataTable();
    fetchUsers();

    function fetchUsers() {

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{route('admin.payment.reminder.list')}}",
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

                        if (value.status == 'finished') {

                            if (value.paid == 0) {
                                var status =
                                    '<span class="badge badge-primary">Finished</span>';
                                var action =
                                    '<button class="btn btn-info btn-sm" id="ActionBtn" data-id="' +
                                    value.payment_reminder_id +
                                    '" data-value="restart">Restart</button> <button class="btn btn-danger btn-sm" id="ActionBtn" data-id="' +
                                    value.payment_reminder_id +
                                    '" data-value="delete"><i class="fa fa-trash"></i></button>';
                            } else {
                                var status =
                                    '<span class="badge badge-primary">Finished</span>';
                                var action =
                                    '<button class="btn btn-danger btn-sm" id="ActionBtn" data-id="' +
                                    value.payment_reminder_id +
                                    '" data-value="delete"><i class="fa fa-trash"></i></button>';
                            }

                        } else if (value.status == 'stopped') {
                            var status = '<span class="badge badge-danger">Stopped</span>';
                            var action =
                                '<button class="btn btn-info btn-sm" id="ActionBtn" data-id="' +
                                value.payment_reminder_id +
                                '" data-value="continue">Continue</button> <button class="btn btn-danger btn-sm" id="ActionBtn" data-id="' +
                                value.payment_reminder_id +
                                '" data-value="delete"><i class="fa fa-trash"></i></button>';
                        } else {
                            var status =
                                '<span class="badge badge-success">Processing</span>';
                            var action =
                                '<button class="btn btn-info btn-sm" id="ActionBtn" data-id="' +
                                value.payment_reminder_id +
                                '" data-value="stopped">Stop</button> <button class="btn btn-danger btn-sm" id="ActionBtn" data-id="' +
                                value.payment_reminder_id +
                                '" data-value="delete"><i class="fa fa-trash"></i></button>';
                        }

                        var view =
                            '<a href="/admin/payment/reminder/view/' + value
                            .payment_reminder_id +
                            '" target="_blank" class="btn btn-primary btn-sm"><i class="fa fa-eye"></i></a>';

                        var list = '<tr style="font-size: 11px;"><td>' + no +
                            '</td><td>' + value.title +
                            '</td><td>' + status + '</td><td class="badge-info">' + value
                            .total +
                            '</td><td class="badge-warning">' + value.pending +
                            '</td><td class="badge-primary">' + value.sent +
                            '</td><td class="badge-success">' + value.paid +
                            '</td><td class="badge-danger">' +
                            value.owing +
                            '</td><td>' + view + ' ' + action + '</td><td>' + value
                            .created_at +
                            '</td></tr>';
                        $('#list').append(list);
                        no++;
                    });

                }

                $('#coupons_datatable').DataTable();

            }



        })

    }






    $('body').delegate('#ActionBtn', 'click', function(e) {

        e.preventDefault();
        var id = $(this).data('id');
        var value = $(this).data('value');



        $.ajax({

            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{route('admin.payment.reminder.actionBtn')}}",
            method: "POST",
            data: {
                id: id,
                value: value,
                _tokens: _tokens
            },
            success: function(data) {

                console.log(data)


                if (data == 1) {

                    fetchUsers();
                } else {
                    swal({
                        title: "Opps!",
                        text: data,
                        icon: "error",
                        timer: 3000,
                        showConfirmButton: false

                    })
                    //$('.overlays').hide();
                }



            }

        })



    });
















});
</script>
@endsection