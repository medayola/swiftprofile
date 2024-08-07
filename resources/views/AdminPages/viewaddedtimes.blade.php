@extends('AdminLayouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">Calender</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">View</li>
                                <li class="breadcrumb-item active" aria-current="page"><a
                                        href="{{route('admin.calender.create')}}">Create</a></li>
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
                            <h4 class="box-title" style="color: #fff;">{{$package->p_name}}:
                                Start_Date[{{$calender->starting_date}}] - End_Date[{{$calender->ending_date}}]</h4>
                        </div>
                        <div class="box-body bg-twitter">





                            <div class="table-responsive">
                                <table class="table table-centered table-nowrap table-hover table-stripped"
                                    id="categories_datatable">
                                    <thead>
                                        <tr style="background: #fff; color: #000;">
                                            <th>#</th>

                                            <th>Start</th>
                                            <th>End</th>
                                            <th>Day</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                            <th>Created At</th>
                                        </tr>
                                    </thead>
                                    <tfoot style="background: #fff; color: #000;">
                                        <th>#</th>

                                        <th>Start</th>
                                        <th>End</th>
                                        <th>Day</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                        <th>Created At</th>
                                    </tfoot>

                                    <tbody>
                                        <?php $no = 1;?>
                                        @foreach($calendertimes as $cal)

                                        <tr style="color: #fff;">

                                            <td>{{$no}}</td>

                                            <td>{{date('h:i:s A', strtotime($cal->starting_time))}}</td>
                                            <td>{{date('h:i:s A', strtotime($cal->ending_time))}}</td>
                                            <td>{{$cal->day_name}}</td>
                                            <td>@if($cal->time_status == 'active') <span
                                                    class="badge badge-success">Active</span> @else <span
                                                    class="badge badge-danger">InActive</span> @endif</td>
                                            <td><a href="/admin/calender/editaddedtime/{{$cal->calender_time_id}}"
                                                    class="btn btn-warning btn-sm">Edit<i class="fa fa-pencil"></i></a>
                                            </td>

                                            <td>{{$cal->created_at}}</td>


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
<script src="{{ asset('vendor/unisharp/laravel-ckeditor/ckeditor.js') }}"></script>
<script>
CKEDITOR.replace('comment');
</script>
<script type="text/javascript">
$(document).ready(function() {

    var _tokens = $('input[name=_token]').val();

    //$('#categories_datatable').DataTable();
    $('body').delegate('#open_form', 'click', function() {

        var id = $(this).data('id');
        var from = $(this).data('from');
        var to = $(this).data('to');
        var title = $(this).data('title');
        $('#from').html(from);
        $('#to').html(to);
        $('#title').html(title);
        $('#time_c_id').val(id);

        $('#AddTimeModal').show();


    });

    $('#close_up_add_time').click(function() {

        $('#AddTimeModal').hide();

    });






    $('#add_time_btn').click(function(event) {
        event.preventDefault();


        var starting_time = $('#starting_time').val();
        var ending_time = $('#ending_time').val();
        var time_c_id = $('#time_c_id').val();

        if (starting_time == '') {
            swal("Start Time!", "Field is Required", "info");

        } else if (ending_time == '') {
            swal("End Time!", "Field is Required", "info");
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
                        url: "{{route('admin.calender.addtime')}}",
                        method: "POST",
                        data: {
                            starting_time: starting_time,
                            ending_time: ending_time,
                            time_c_id: time_c_id,
                            _tokens: _tokens
                        },
                        success: function(data) {

                            //console.log(data);

                            if (data == 'success') {

                                $('#starting_time').val('');
                                $('#ending_time').val('');

                                swal("Success!", "Added Successfully", "success");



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

@include('AdminInc.addtime')
@endsection