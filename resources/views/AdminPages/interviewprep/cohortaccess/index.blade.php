@extends('AdminLayouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">Interview Prep Cohort Access</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">{{$package->p_name}}</li>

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
                                    id="cohort_list">
                                    <thead>
                                        <tr style="background: #fff; color: #000;">
                                            <th>#</th>
                                            <th>Cohort Title</th>
                                            <th>Access</th>
                                            <th>Student Access</th>
                                            <th>Actions</th>




                                        </tr>
                                    </thead>
                                    <tfoot style="background: #fff; color: #000;">
                                        <th>#</th>
                                        <th>Cohort Title</th>
                                        <th>Access</th>
                                        <th>Student Access</th>
                                        <th>Actions</th>



                                    </tfoot>

                                    <tbody>
                                        <?php $no = 1; ?>
                                        @foreach($calenders as $cal)

                                        <tr style="color: #000;">

                                            <td>{{$no}}</td>
                                            <td>{{$cal->batch_name}}</td>
                                            <td>@if($cal->interviewprepAccess != null) <span
                                                    class="badge badge-success">Granted</span> @else <span
                                                    class="badge badge-danger">NO ACCESS</span> @endif</td>


                                            <td><a href="/admin/interviewprep/cohort-student-access/{{base64_encode($cal->calender_id)}}"
                                                    target="_blank"
                                                    class="btn btn-info btn-sm">{{$cal->students->count()}}</a>
                                            </td>
                                            <td>
                                                @if($cal->interviewprepAccess != null)

                                                <button class="btn btn-danger btn-sm" id="actionBtn"
                                                    data-package_id="{{$package->package_id}}"
                                                    data-calender_id="{{$cal->calender_id}}"
                                                    data-prep="{{$package->interviewprep->id}}"
                                                    data-value="REVOKED">Remove
                                                    Access</button>

                                                @else <button class="btn btn-success btn-sm" id="actionBtn"
                                                    data-package_id="{{$package->package_id}}"
                                                    data-calender_id="{{$cal->calender_id}}"
                                                    data-prep="{{$package->interviewprep->id}}"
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
    $('#cohort_list').DataTable();
    var _tokens = $('input[name=_token]').val();




    $('body').delegate('#actionBtn', 'click', function(event) {
        event.preventDefault();

        var package_id = $(this).data('package_id');
        var calender_id = $(this).data('calender_id');
        var prep = $(this).data('prep');
        var value = $(this).data('value');

        //alert(value)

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
                    url: "{{route('admin.interviewprep.cohort-access.action')}}",
                    method: "POST",
                    data: {
                        package_id: package_id,
                        calender_id: calender_id,
                        prep: prep,
                        value: value,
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