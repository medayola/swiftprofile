@extends('AdminLayouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">Package</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">Record</li>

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
                        <!-- <div class="box-header with-border bg-twitter">
              <h4 class="box-title" style="color: #fff;">Record</h4>
            </div> -->
                        <div class="box-body">





                            <div class="table-responsive">


                                <table class="table table-centered table-nowrap table-hover table-stripped"
                                    id="orders_datatable">
                                    <thead>
                                        <tr style="font-size: 11px;">
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Order ID</th>

                                            <th>Total <i class="fa fa-money" style="color: blue; font-weight: 700;"></i>
                                            </th>
                                            <th><i class="fa fa-money" style="color: blue; font-weight: 700;"></i> Paid
                                            </th>
                                            <th><i class="fa fa-shopping-cart"
                                                    style="color: blue; font-weight: 700;"></i></th>
                                            <th>Type</th>
                                            <th>Status</th>
                                            <th>Payment</th>
                                            <th>Action</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr style="font-size: 11px;">
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Order ID</th>

                                            <th>Total <i class="fa fa-money" style="color: blue; font-weight: 700;"></i>
                                            </th>
                                            <th><i class="fa fa-money" style="color: blue; font-weight: 700;"></i> Paid
                                            </th>
                                            <th><i class="fa fa-shopping-cart"
                                                    style="color: blue; font-weight: 700;"></i></th>
                                            <th>Type</th>
                                            <th>Status</th>
                                            <th>Payment</th>
                                            <th>Action</th>
                                            <th>Date</th>
                                        </tr>
                                    </tfoot>

                                    <tbody>
                                        <?php $no = 1; ?>
                                        @foreach($orders as $order)

                                        <tr style="font-size: 10px;">
                                            <td>{{$no}}</td>
                                            <td><a href="/admin/account/{{$order->id}}"
                                                    target="_blank">{{$order->name}}</a></td>
                                            <td>{{$order->order_unique_id}}</td>

                                            <td> @if(auth()->guard('admin')->user()->type ==
                                                'Admin')
                                                @if($order->total_amount == 0)
                                                Free
                                                @else
                                                {{$order->payment_symbol}}{{number_format($order->total_amount - $order->coupon_amount)}}
                                                @endif
                                                @else - @endif</td>

                                            <td> @if(auth()->guard('admin')->user()->type ==
                                                'Admin')
                                                @if($order->amount_paid == 0)
                                                Free
                                                @else
                                                {{$order->payment_symbol}}{{number_format($order->amount_paid)}}

                                                @endif
                                                @else - @endif</td>

                                            <td> @if(auth()->guard('admin')->user()->type ==
                                                'Admin'){{$order->selected}}@else - @endif</td>
                                            <td><span class="badge badge-success">{{$order->order_payment_type}}</span>
                                            </td>
                                            <td>
                                                @if($order->order_status == 'processing')
                                                <span class="badge badge-info">Processing</span>

                                                @elseif($order->order_status == 'in progress')

                                                <span class="badge badge-primary">In Progress</span>
                                                @else
                                                <span class="badge badge-success">Completed</span>
                                                @endif
                                            </td>
                                            <td> @if(auth()->guard('admin')->user()->type == 'Admin')
                                                @if($order->payment_status == 'half')
                                                <span class="badge badge-info">Part</span>

                                                @elseif($order->payment_status == 'first payment')
                                                <span class="badge badge-info">First Payment</span>
                                                @elseif($order->payment_status == 'second payment')
                                                <span class="badge badge-info">Second Payment</span>
                                                @elseif($order->payment_status == 'manual')
                                                <span class="badge badge-info">Manual Payment</span>
                                                @elseif($order->payment_status == 'placement')
                                                <span class="badge badge-info">Placement Payment</span>
                                                @else

                                                <span class="badge badge-primary">Full Payment</span>
                                                @endif

                                                @else - @endif

                                            </td>
                                            <td> @if(auth()->guard('admin')->user()->type == 'Admin')<a
                                                    href="invoice/{{$order->order_unique_id}}"
                                                    class="btn btn-success btn-sm btn-icon" title="Invoice Button"
                                                    target="_blank"><i class="fa fa-book"></i></a> <a
                                                    href="/admin/paymentlog/log/breakdown/{{$order->order_unique_id}}"
                                                    class="btn btn-info btn-sm btn-icon" title="Payment Log Button"
                                                    target="_blank"><i class="fa fa-money"></i></a> <a
                                                    href="start/{{$order->order_unique_id}}"
                                                    class="btn btn-primary btn-sm btn-icon" target="_blank"
                                                    title="Start Button"><i class="fa fa-gear"></i></a> <button
                                                    class="btn btn-danger btn-sm btn-icon"
                                                    data-id="{{$order->order_unique_id}}" data-name="{{$order->name}}"
                                                    id="deleteButton"><i class="fa fa-trash"></i></button> @else -
                                                @endif
                                            </td>
                                            <td>{{date('Y-m-d',strtotime($order->time_created))}}</td>

                                        </tr>


                                        <?php $no++; ?>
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

    $('#orders_datatable').DataTable();

    // $('#click').click(function(){
    //   Export();
    // });




    $('body').delegate('#deleteButton', 'click', function(e) {

        e.preventDefault();
        var name = $(this).data('name');
        var id = $(this).data('id');




        swal({
            title: name + ', ID:' + id,
            text: "You re about to delete this record !!!",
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
                    url: "{{route('admin.user.packages.deleteAll')}}",
                    method: "POST",
                    data: {
                        id: id,

                        _tokens: _tokens
                    },
                    success: function(data) {

                        //console.log(data)


                        if (data == 1) {
                            swal({
                                title: "Success!",
                                text: "Deleted Successfully",
                                icon: "success",
                                timer: 3000,
                                showConfirmButton: false

                            })
                            $('.overlays').hide();
                            window.location.reload();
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








});
</script>




@endsection