@extends('AdminLayouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">Task Controller</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">Create</li>
                                <li class="breadcrumb-item active" aria-current="page"><a
                                        href="{{route('admin.task.index')}}">View</a></li>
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
                        <div class="box-header with-border">
                            <a href="{{route('admin.task.index')}}" class="btb btn-success btn-sm right">Record <i
                                    class="fa fa-book"></i></a>
                        </div>
                        <div class="box-body">



                            <form id="upload_backend_user" method="POST" enctype="multipart/form-data">
                                <div class="alert" id="message" style="display: none;"></div>
                                {{ csrf_field() }}



                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="control-label"
                                                style="font-weight: 500; color: #000;">Category</label>
                                            <select name="category_id" id="category_id" class="form-control">
                                                <option value="">Select</option>
                                                @foreach($category as $cat)
                                                <option value="{{$cat->category_id}}">{{$cat->category_name}}</option>
                                                @endforeach
                                            </select>

                                            <small style="color: #fff; font-weight: 500;"></small>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #000;">Available
                                                Order / Package</label>
                                            <select class="form-control" id="order_detail_id" name="order_detail_id">
                                                <option value="">Select</option>

                                            </select>
                                            <small style="color: #000; font-weight: 500;"></small>
                                        </div>
                                    </div>
                                </div>


                                <div class="row">
                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #000;">Deadline
                                            </label>
                                            <input type="date" name="deadline" id="deadline" class="form-control">
                                            <small style="color: red; font-weight: 500;">Optional for BrinT</small>
                                        </div>
                                    </div>
                                    <div class="col-md-7">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #000;">Task
                                                File</label>
                                            <input type="file" name="task_file" id="task_file" class="form-control"
                                                accept="application/pdf,.zip,.rar,.7zip,.docx">
                                            <small style="color: red; font-weight: 500;">Optional</small>
                                        </div>
                                    </div>
                                </div>




                                <div class="row">

                                    <div class="col-md-7">
                                        <div class="form-group">
                                            <label for="control-label"
                                                style="font-weight: 500; color: #000;">Description </label>

                                            <textarea name="desc" id="desc" class="form-control"
                                                placeholder="Enter Description"></textarea>

                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label for="control-label"
                                                style="font-weight: 500; color: #000;">User</label>
                                            <select name="admin_id" id="admin_id" class="form-control">
                                                <option value="">Select</option>
                                                @foreach($admins as $admin)
                                                <option value="{{$admin->id}}">{{$admin->name}} - {{$admin->type}}
                                                </option>
                                                @endforeach
                                            </select>

                                            <small style="color: #fff; font-weight: 500;"></small>
                                        </div>
                                    </div>



                                </div>







                                <div>
                                    <div class="loader"></div>
                                    <button class="btn btn-success" type="submit" value="Add Slide">
                                        <i class="fa fa-plus-circle fa-lg"></i> Create
                                    </button>


                                </div>

                        </div>

                    </div>











                    </form>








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
CKEDITOR.replace('desc');
</script>
<script type="text/javascript">
$(document).ready(function() {

    function validateEmail(email) {
        var re = /\S+@\S+\.\S+/;
        return re.test(email);
    }

    var _tokens = $('input[name=_token]').val();



    $('#upload_backend_user').on('submit', function(event) {

        for (instance in CKEDITOR.instances) {
            CKEDITOR.instances[instance].updateElement();
        }

        event.preventDefault();

        var category_id = $('#category_id').val();
        var order_detail_id = $('#order_detail_id').val();
        var admin_id = $('#admin_id').val();
        var desc = $('#desc').val();
        var deadline = $('#deadline').val();




        if (category_id == '') {

            $('#message').css('display', 'block');
            $('#message').html('Category Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else if (order_detail_id == '') {

            $('#message').css('display', 'block');
            $('#message').html('Order / Package Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else if (admin_id == '') {

            $('#message').css('display', 'block');
            $('#message').html('Admin Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else if (desc == '') {

            $('#message').css('display', 'block');
            $('#message').html('Description Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else if (category_id != 1 && deadline == '') {

            $('#message').css('display', 'block');
            $('#message').html('Deadline Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else {


            if (confirm("Are you sure?")) {

                $('#message').css('display', 'block');
                $('#message').html('processing.........');
                $('#message').addClass('alert-success');

                $('#loader').show();
                $.ajax({
                    url: "{{ route('admin.task.upload') }}",
                    method: "POST",
                    data: new FormData(this),
                    dataType: 'JSON',
                    contentType: false,
                    cache: false,
                    processData: false,
                    success: function(data) {

                        console.log(data);


                        if (data == 1) {

                            $('#loader').hide();
                            $('#message').hide();

                            swal("Success!", "Created Successfully", "success");


                            // $('#name').val('');
                            // $('#email').val('');
                            // $('#phone_no').val('');
                            // $('#user_type').val('');
                            // $('#password').val('');

                            window.location.reload();

                        } else {

                            $('#loader').hide();
                            $('#message').hide();

                            swal("Error!", data, "error");

                        }







                    }


                });

            }




        }


    });









    function FetchOrders(category_id = "") {

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{route('admin.task.fetchPackages')}}",
            method: "POST",
            data: {
                category_id: category_id,
                _tokens: _tokens
            },
            success: function(data) {

                //console.log(data);
                var option = '<option value="">Select</option>';
                $('#order_detail_id').empty();
                if (data == '') {
                    $('#order_detail_id').html('<option value="">No Record Found</option>');
                } else {

                    $('#order_detail_id').append(option);
                    $.each(data, function(i, value) {



                        var order_detail_id = '<option value="' + value.order_detail_id +
                            '">' + value.detail_order_id + ' - ' + value.p_name + ' - ' +
                            value.name + ' (' + value.date + ')</option>';
                        //$('#order_detail_id').html(option);
                        $('#order_detail_id').append(order_detail_id);
                    });

                }

            }

        })

    }







    $("#category_id").keyup(function() {

        var category_id = $(this).val();

        FetchOrders(category_id);

    });

    $("#category_id").bind("change keyup", function(event) {
        var category_id = $(this).val();

        FetchOrders(category_id);

    });



























});
</script>


@endsection