@extends('AdminLayouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">Jobs</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">View</li>
                                <li class="breadcrumb-item active" aria-current="page"><a
                                        href="{{route('admin.job.post.create')}}">Create</a></li>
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
                                    id="categories_datatable">
                                    <thead>
                                        <tr style="">
                                            <th>#</th>
                                            <th>Title</th>
                                            <th> Cat.</th>
                                            <th> Com.</th>
                                            <th> Job Type</th>
                                            <th> Due Date</th>
                                            <th> Location</th>
                                            <th>Status</th>
                                            <th>Salary</th>
                                            <th>Gender</th>
                                            <th>Exp</th>
                                            <th>By</th>
                                            <th>Action</th>
                                            <th>Created At</th>
                                        </tr>
                                    </thead>
                                    <tfoot style="">
                                        <th>#</th>
                                        <th>Title</th>
                                        <th> Cat.</th>
                                        <th> Com.</th>
                                        <th> Job Type</th>
                                        <th> Due Date</th>
                                        <th> Location</th>
                                        <th>Status</th>
                                        <th>Salary</th>
                                        <th>Gender</th>
                                        <th>Exp</th>
                                        <th>By</th>
                                        <th>Action</th>
                                        <th>Created At</th>
                                    </tfoot>

                                    <tbody>
                                        <?php $no = 1; ?>
                                        @foreach($records as $record)

                                        <tr>

                                            <td>{{$no}}</td>
                                            <td>{{$record->job_title}}
                                            </td>
                                            <td>{{$record->cat->category_name}}</td>
                                            <td>{{$record->com->company_name}}</td>
                                            <td>{{$record->job_type}}</td>
                                            <td>{{$record->due_date}}</td>
                                            <td>{{$record->location}}</td>
                                            <td>@if($record->job_post_status == "active")
                                                <div class="badge badge-success">{{$record->company_status}}</div>
                                                @else
                                                <div class="badge badge-danger">{{$record->company_status}}</div>

                                                @endif
                                            </td>
                                            <td>{{$record->salary}}</td>
                                            <td>{{$record->gender}}</td>
                                            <td>{{$record->Exp}}</td>
                                            <td>{{$record->admin->name}}</td>
                                            <td>
                                                <a href="/admin/job/post/clicks?id={{$record->job_post_id}}"
                                                    class="btn btn-success btn-sm" target="_blank"><i
                                                        class="fa fa-eye"></i>
                                                    {{$record->applys->count()}}</a>

                                                <a href="/admin/job/post/edit/{{$record->job_post_id}}"
                                                    class="btn btn-info btn-sm" target="_blank">Edit</a>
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
<script src="{{ asset('vendor/unisharp/laravel-ckeditor/ckeditor.js') }}"></script>
<script>
CKEDITOR.replace('comment');
</script>
<script type="text/javascript">
$(document).ready(function() {

    var _tokens = $('input[name=_token]').val();

    $('#categories_datatable').DataTable();



    $('body').delegate('#action_btn', 'click', function(e) {

        e.preventDefault();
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
                    url: "{{route('admin.careers.category.Action')}}",
                    method: "POST",
                    data: {
                        id: id,
                        value: value,
                        _tokens: _tokens
                    },
                    success: function(data) {

                        //console.log(data)


                        if (data == 1) {
                            swal({
                                title: "Success!",
                                text: "Success",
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