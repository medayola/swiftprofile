@extends('AdminLayouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">Interview Prep Questions - {{$section->section_name}}</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">{{$section->package->p_name}}</li>

                            </ol>
                        </nav>
                    </div>
                </div>

            </div>
        </div>


        <div class="container row">

            <div class="col-md-10"></div>
            <div class="col-md-2"><a href="/admin/interviewprep/section/question/create/{{base64_encode($section->id)}}" target="_blank" class="btn btn-primary btn info btn-md">+
                    Add</a></div>
        </div>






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
                                <table class="table table-centered table-nowrap table-hover table-stripped" id="categories_datatable">
                                    <thead>
                                        <tr style="background: #fff; color: #000;">
                                            <th>#</th>
                                            <th>Question</th>
                                            <th>Answer(s)</th>
                                            <th>Status</th>
                                            <th>tags</th>
                                            <th>Points</th>
                                            <th>Actions</th>
                                            <th>Created AT</th>



                                        </tr>
                                    </thead>
                                    <tfoot style="background: #fff; color: #000;">
                                        <th>#</th>
                                        <th>Question</th>
                                        <th>Answer(s)</th>
                                        <th>Status</th>
                                        <th>tags</th>
                                        <th>Points</th>
                                        <th>Actions</th>
                                        <th>Created AT</th>


                                    </tfoot>

                                    <tbody>
                                        <?php $no = 1; ?>
                                        @foreach($questions as $question)

                                        <tr style="color: #fff;">

                                            <td>{{$no}}</td>
                                            <td>{{$question->question}}</td>
                                            <td><a href="/admin/interviewprep/section/question/answer/{{base64_encode($question->id)}}" target="_blank" class="btn btn-info btn-sm">{{$question->answers->count()}}</a>
                                            </td>
                                            <td>@if($question->status == 'ACTIVE') <span class="badge badge-success">Active</span> @else <span class="badge badge-danger">DISABLED</span> @endif</td>
                                            <td>{{$question->tags}}</td>
                                            <td>{{$question->points}}</td>
                                            <td>
                                                <a href="/admin/interviewprep/section/question/edit/{{base64_encode($question->id)}}" target="_blank" class="btn btn-info btn-md">Edit</a>
                                            </td>

                                            <td>{{$question->created_at}}</td>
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

            var id = $(this).data('id');
            var value = $(this).data('value');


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
                        url: "{{route('admin.interviewprep.action')}}",
                        method: "POST",
                        data: {
                            id: id,
                            value: value,
                            _tokens: _tokens
                        },
                        success: function(data) {

                            console.log(data)


                            if (data == 1) {

                                swal({
                                    title: "SUccess!",
                                    text: "Done Successfully!",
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