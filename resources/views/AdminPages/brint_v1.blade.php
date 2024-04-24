@extends('AdminLayouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">Brint</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">v1</li>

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
                        <div class="box-header with-border bg-twitter">
                            <h4 class="box-title" style="color: #fff;">Breakdown</h4> [ <small
                                style="color: #fff;">Amount Paid:
                                {{$symbol}}{{number_format($order->amount_paid)}}</small> <small style="color: #fff;">of
                                {{$symbol}}{{number_format($order->total_amount)}}.</small> <small
                                style="color: #fff;">Payment Status: @if($order->payment_status == 'half')
                                <span class="badge badge-info">Part</span>

                                @elseif($order->payment_status == 'first payment')
                                <span class="badge badge-info">First Payment</span>
                                @elseif($order->payment_status == 'first payment')
                                <span class="badge badge-info">Second Payment</span>
                                @else

                                <span class="badge badge-primary">Full Payment</span>
                                @endif</small> ]
                            <button class="btn btn-warning btn-sm float-right" id="open_update_order_status"
                                style="color: #000;">Update Order Status</button> <small style="color: #fff;">Order
                                Status: @if($order->order_status == 'processing')
                                <span class="badge badge-info">Processing</span>

                                @elseif($order->order_status == 'in progress')

                                <span class="badge badge-primary">In Progress</span>
                                @else
                                <span class="badge badge-success">Completed</span>
                                @endif</small>
                        </div>
                        <div class="box-body bg-twitter">





                            <div class="table-responsive">
                                <table class="table table-centered table-nowrap table-hover table-stripped"
                                    id="orders_datatable">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Package Name</th>

                                            <th>Amount</th>
                                            <th>Setup</th>
                                            <th>Access <i class="fa fa-lock"></i></th>


                                            <th>Action</th>

                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <th>#</th>
                                        <th>Package Name</th>

                                        <th>Amount</th>

                                        <th>Setup</th>
                                        <th>Access <i class="fa fa-lock"></i></th>
                                        <th>Action</th>
                                    </tfoot>

                                    <tbody>
                                        <?php $no = 1;?>
                                        @foreach($order_details as $detail)

                                        <tr>
                                            <td>{{$no}}</td>
                                            <td>{{$detail->p_name}}</td>

                                            <td>{{$symbol}}{{number_format($detail->detail_price)}}</td>

                                            <td>
                                                @if(count($detail->brintRegs) > 0)
                                                <button class="btn btn-success btn-sm btn-icon"><i
                                                        class="fa fa-check"></i></button>
                                                @else
                                                <button class="btn btn-danger btn-sm btn-icon"><i
                                                        class="fa fa-times"></i></button>
                                                @endif
                                            </td>
                                            <td>
                                                @if(count($detail->s_access) == 0)
                                                <button class="btn btn-success btn-sm" id="access"
                                                    data-package="{{$detail->detail_p_id}}"
                                                    data-user="{{$detail->detail_user_id}}"
                                                    data-order="{{$detail->detail_order_id}}" data-type="grant">Grant
                                                    Access</button>
                                                @else
                                                <button class="btn btn-danger btn-sm" id="access"
                                                    data-package="{{$detail->detail_p_id}}"
                                                    data-user="{{$detail->detail_user_id}}"
                                                    data-order="{{$detail->detail_order_id}}"
                                                    data-type="decline">Decline Access</button>
                                                @endif
                                            </td>
                                            <td><a href="/admin/brint/v2/{{$detail->detail_p_id}}/{{$detail->detail_cat_id}}/{{$detail->detail_order_id}}"
                                                    class="btn btn-info btn-sm">Open</a></td>

                                        </tr>


                                        <?php $no++;?>
                                        @endforeach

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

    $('#orders_datatable').DataTable();


    $('#close_up_status').click(function() {

        $('#StatusModal').hide();

    });

    $('#open_update_order_status').click(function() {

        $('#StatusModal').show();
    });


    var old_status = $('#old_status').val();
    $('#status').val(old_status);


    $('#upload_testimony').on('submit', function(event) {



        event.preventDefault();




        if (confirm("Are you sure?")) {

            $('#message').css('display', 'block');
            $('#message').html('processing.........');
            $('#message').addClass('alert-success');

            $('#loader').show();
            $.ajax({
                url: "{{ route('admin.user.packages.orderstatusupdate') }}",
                method: "POST",
                data: new FormData(this),
                dataType: 'JSON',
                contentType: false,
                cache: false,
                processData: false,
                success: function(data) {

                    console.log(data);


                    if (data == 'success') {

                        $('#loader').hide();
                        $('#message').hide();

                        swal("Success!", "Updated Successfully", "success");
                        window.location.reload();

                        //$('#name').val('');


                    } else {

                        $('#loader').hide();
                        $('#message').hide();

                        swal("Error!", data, "error");

                    }







                }


            });

        }




        //}


    });










    $('body').delegate('#access', 'click', function() {

        var type = $(this).data('type');
        var package = $(this).data('package');
        // var category = $(this).data('category');
        // var video = $(this).data('video');
        var order = $(this).data('order');
        var user = $(this).data('user');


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
                    url: "{{route('admin.brint.generateaccess')}}",
                    method: "POST",
                    data: {
                        type: type,
                        package: package,
                        order: order,
                        user: user,
                        _tokens: _tokens
                    },
                    success: function(data) {

                        //console.log(data);

                        if (data == 'success') {

                            swal("Success!", "Updated Successfully", "success");

                            window.location.reload();

                        } else {

                            swal("Error!", data, "error");

                        }


                    }

                })


            } else {
                swal("Cancelled", "No data was sent to database", "info");
            }
        })






    });





















});
</script>


@include('AdminInc.update_status')

@endsection