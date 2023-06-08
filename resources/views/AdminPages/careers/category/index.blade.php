@extends('AdminLayouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">Job Categories</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">View</li>
                                <li class="breadcrumb-item active" aria-current="page"><a
                                        href="{{route('admin.careers.category.create')}}">Create</a></li>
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
                                            <th>Category Name</th>
                                            <th>Company(s)</th>
                                            <th>Job(s)</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                            <th>Created At</th>
                                        </tr>
                                    </thead>
                                    <tfoot style="">
                                        <th>#</th>
                                        <th>Category Name</th>
                                        <th>Company(s)</th>
                                        <th>Job(s)</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                        <th>Created At</th>
                                    </tfoot>

                                    <tbody>
                                        <?php $no = 1; ?>
                                        @foreach($category as $cat)

                                        <tr>

                                            <td>{{$no}}</td>
                                            <td>{{$cat->category_name}}</td>
                                            <td>{{$cat->comp->count()}}</td>
                                            <td>{{$cat->jobs->count()}}</td>
                                            <td>@if($cat->category_status == 'active') <span
                                                    class="badge badge-success btn-sm">Active</span> @else <span
                                                    class="badge badge-danger">InActive</span> @endif</td>
                                            <td> @if($cat->category_status == 'active') <button
                                                    class="btn btn-danger btn-sm" id="action_btn"
                                                    data-id="{{$cat->job_category_id}}"
                                                    data-value="inactive">Deactivate</button> @else <button
                                                    class="btn btn-success btn-sm" id="action_btn"
                                                    data-id="{{$cat->job_category_id}}"
                                                    data-value="active">Activate</button> @endif <a
                                                    href="/admin/careers/category/edit/{{$cat->job_category_id}}"
                                                    class="btn btn-info btn-sm"><i class="fa fa-pencil"></i></a> </td>
                                            <td>{{$cat->created_at}}</td>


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