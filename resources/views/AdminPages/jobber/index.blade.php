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
                                <li class="breadcrumb-item" aria-current="page">Job</li>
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
                                            <th>Name</th>
                                            <th>Order</th>
                                            <th>Cohort</th>
                                            <th>Course</th>
                                            <th>Comment</th>
                                            <th>Created At</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr style="font-size: 11px;">
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Order</th>
                                            <th>Cohort</th>
                                            <th>Course</th>
                                            <th>Comment</th>
                                            <th>Created At</th>
                                        </tr>
                                    </tfoot>

                                    <tbody>
                                        <?php $no = 1; ?>
                                        @foreach($records as $record)

                                        <tr style="font-size: 11px;">

                                            <td>{{$no}}</td>
                                            <td>@if($record->user != null) {{$record->user->name}} -
                                                {{$record->user->country_name}} @endif
                                            </td>
                                            <td>{{$record->order_id}}</td>
                                            <td>@if($record->cohort != null) {{$record->cohort->batch_name}} @endif</td>
                                            <td>@if($record->package != null) {{$record->package->p_name}} @endif</td>
                                            <td>
                                                {{$record->comment}}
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
<script type="text/javascript" src="{{asset('js/app.js')}}"></script>
<script type="text/javascript">
$(document).ready(function() {

    var _tokens = $('input[name=_token]').val();
    $('#coupons_datatable').DataTable();









});
</script>
@endsection