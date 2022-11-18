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
                                <li class="breadcrumb-item" aria-current="page">General</li>
                                <li class="breadcrumb-item active" aria-current="page">Record</li>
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
                                            <th>Created by</th>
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
                                            <th>Created by</th>
                                            <th>Created At</th>
                                        </tr>
                                    </tfoot>

                                    <tbody>
                                        <?php $no = 1; ?>
                                        @foreach($records as $record)

                                        <tr style="font-size: 11px;">

                                            <td>{{$no}}</td>

                                            <td>
                                                {{$record->title}}
                                            </td>
                                            <td>@if($record->status == 'finished')
                                                <span class="badge badge-primary">Finished</span>
                                                @elseif($record->status == 'stopped')
                                                <span class="badge badge-danger">Stopped</span>
                                                @else
                                                <span class="badge badge-success">Processing</span>
                                                @endif
                                            </td>
                                            <td class="badge-info">{{$record->total}}</td>
                                            <td class="badge-warning">{{$record->pending}}</td>
                                            <td class="badge-primary">{{$record->sent}}</td>
                                            <td class="badge-success">{{$record->paid}}</td>
                                            <td class="badge-danger">{{$record->owing}}</td>
                                            <td><a href="/admin/payment/reminder/view/{{$record->payment_reminder_id}}"
                                                    target="_blank" class="btn btn-primary btn-sm"><i
                                                        class="fa fa-eye"></i></a>
                                            </td>
                                            <td>@if($record->admin != null) {{$record->admin->name}}@endif
                                            </td>
                                            <td>{{$record->created_at}}</td>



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
<script type=" text/javascript" src="{{asset('js/app.js')}}"></script>
<script type="text/javascript">
$(document).ready(function() {

    var _tokens = $('input[name=_token]').val();
    $('#coupons_datatable').DataTable();









});
</script>
@endsection