@extends('AdminLayouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">Interview Prep Cohort Students Access</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">{{$calender->batch_name}}</li>

                            </ol>
                        </nav>
                    </div>
                </div>

            </div>
        </div>


        <!-- <div class="container row">

            <div class="col-md-10"></div>
            <div class="col-md-2"><a href="/admin/interviewprep/add-a-course" target="_blank" class="btn btn-primary btn info btn-sm">+
                    Add</a></div>
        </div> -->



        <!-- Main content -->
        <section class="content">
            <div class="row">
                <div class="col-12">
                    <div class="box">
                        <div class="box-header with-border bg-twitter">
                            <h4 class="box-title" style="color: #fff;">Record</h4>
                        </div>
                        <div class="box-body bg-twitter">


                            <div class="table-responsive">
                                <table class="table table-centered table-nowrap table-hover table-stripped"
                                    id="student_list">
                                    <thead>
                                        <tr style="background: #fff; color: #000;">
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Access</th>

                                            <th>Actions</th>




                                        </tr>
                                    </thead>
                                    <tfoot style="background: #fff; color: #000;">
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Access</th>

                                        <th>Actions</th>



                                    </tfoot>

                                    <tbody>
                                        <?php $no = 1; ?>
                                        @foreach($students as $student)

                                        <tr style="color: #000;">

                                            <td>{{$no}}</td>
                                            <td>{{$student->order->user->name}}</td>
                                            <td>{{$student->order->user->email}}</td>
                                            <td>@if($student->interviewPrepAccess == null) <span
                                                    class="badge badge-success">Granted</span> @else <span
                                                    class="badge badge-danger">NO ACCESS</span> @endif</td>
                                            <td>
                                                @if($student->interviewPrepAccess == null)

                                                <button class="btn btn-danger btn-sm" id="actionBtn"
                                                    data-package_id="{{$student->package->package_id}}"
                                                    data-calender_id="{{$student->calender->calender_id}}"
                                                    data-prep="{{$student->package->interviewprep->id}}"
                                                    data-user_id="{{$student->order->user->id}}"
                                                    data-order_id="{{$student->order->order_unique_id}}"
                                                    data-value="REVOKED">Remove
                                                    Access</button>

                                                @else <button class="btn btn-success btn-sm" id="actionBtn"
                                                    data-package_id="{{$student->package->package_id}}"
                                                    data-calender_id="{{$student->calender->calender_id}}"
                                                    data-prep="{{$student->package->interviewprep->id}}"
                                                    data-user_id="{{$student->order->user->id}}"
                                                    data-order_id="{{$student->order->order_unique_id}}"
                                                    data-value="GRANTED">Grant
                                                    Access</button> @endif
                                            </td>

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


    $('#student_list').DataTable();

    var _tokens = $('input[name=_token]').val();




    $('body').delegate('#actionBtn', 'click', function(event) {
        event.preventDefault();

        var package_id = $(this).data('package_id');
        var calender_id = $(this).data('calender_id');
        var prep = $(this).data('prep');
        var value = $(this).data('value');
        var user_id = $(this).data('user_id');
        var order_id = $(this).data('order_id');

        // alert(package_id)
        // alert(calender_id)
        // alert(prep)
        // alert(value)
        // alert(user_id)
        // alert(order_id)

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
                    url: "{{route('admin.interviewprep.cohort-student-access.action')}}",
                    method: "POST",
                    data: {
                        package_id: package_id,
                        calender_id: calender_id,
                        prep: prep,
                        value: value,
                        user_id: user_id,
                        order_id: order_id,
                        _tokens: _tokens
                    },
                    success: function(data) {

                        console.log(data)


                        if (data == 1) {

                            swal({
                                title: "SUccess!",
                                text: value + " Successfully!",
                                icon: "success",
                                timer: 3000,
                                showConfirmButton: false

                            })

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




    });





});
</script>
@endsection