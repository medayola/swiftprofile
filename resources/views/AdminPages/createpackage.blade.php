@extends('AdminLayouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">Packages</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">Create</li>
                                <li class="breadcrumb-item active" aria-current="page"><a
                                        href="{{route('admin.package.view')}}">View</a></li>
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
                            <h4 class="box-title" style="color: #fff;">Create</h4>
                        </div>
                        <div class="box-body bg-twitter">



                            <form id="upload_package" method="POST" enctype="multipart/form-data">
                                <div class="alert" id="message" style="display: none;"></div>
                                {{ csrf_field() }}

                                <div class="row">

                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label for="control-label"
                                                style="font-weight: 500; color: #fff;">Name</label>
                                            <input type="text" name="name" id="name" class="form-control"
                                                placeholder="Enter Name">
                                            <small style="color: #fff; font-weight: 500;"></small>
                                        </div>
                                    </div>

                                    <div class="col-md-4">

                                        <div class="form-group">
                                            <label for="control-label"
                                                style="font-weight: 500; color: #fff;">Category</label>
                                            <select name="category_id" id="category_id" class="form-control">
                                                <option value="">Select</option>
                                                @foreach($category as $cat)
                                                <option value="{{$cat->category_id}}">{{$cat->category_name}}</option>
                                                @endforeach
                                            </select>

                                            <small style="color: #fff; font-weight: 500;"></small>
                                        </div>
                                    </div>


                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="control-label"
                                                style="font-weight: 500; color: #fff;">Special</label>
                                            <input type="text" name="special" id="special" class="form-control"
                                                placeholder="Enter Special ID">
                                            <small style="color: #fff; font-weight: 500;"></small>
                                        </div>
                                    </div>


                                </div>





                                <div class="row">

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="control-label"
                                                style="font-weight: 500; color: #fff;">Icon</label>
                                            <input type="file" name="icon" id="icon" class="form-control">
                                            <small style="color: #fff; font-weight: 500;"></small>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="control-label"
                                                style="font-weight: 500; color: #fff;">Price</label>
                                            <input type="number" name="price" id="price" class="form-control"
                                                placeholder="Enter Price">
                                            <small style="color: #fff; font-weight: 500;"></small>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #fff;">Old
                                                Price</label>
                                            <input type="number" name="old_price" id="old_price" class="form-control"
                                                placeholder="Enter Price">
                                            <small style="color: #fff; font-weight: 500;"></small>
                                        </div>
                                    </div>




                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #fff;">App Image
                                            </label>
                                            <input type="file" name="app_image" id="app_image" class="form-control">


                                        </div>
                                    </div>


                                </div>










                                <div class="col-md-12">

                                    <div class="form-group">
                                        <label for="control-label"
                                            style="font-weight: 500; color: #fff;">Description</label>

                                        <textarea class="form-control" name="description" id="description"
                                            placeholder="Say Something Here......" rows="8"></textarea>
                                        <small style="color: #fff; font-weight: 500;"></small>
                                    </div>

                                    <div class="form-group">
                                        <label for="control-label"
                                            style="font-weight: 500; color: #fff;">Instruction</label>

                                        <textarea class="form-control" name="instruction" id="instruction"
                                            placeholder="Say Something Here......" rows="8"></textarea>
                                        <small style="color: #fff; font-weight: 500;"></small>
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
CKEDITOR.replace('description');
</script>
<script>
CKEDITOR.replace('instruction');
</script>
<script type="text/javascript">
$(document).ready(function() {

    var _tokens = $('input[name=_token]').val();



    $('#upload_package').on('submit', function(event) {

        for (instance in CKEDITOR.instances) {
            CKEDITOR.instances[instance].updateElement();
        }

        event.preventDefault();


        var description = $('#description').val();
        var name = $('#name').val();
        var price = $('#price').val();
        var icon = $('#icon').val();
        var category_id = $('#category_id').val();
        var old_price = $('#old_price').val();
        var app_image = $('#app_image').val();
        var instruction = $('#instruction').val();
        var special = $('#special').val();



        if (name == '') {

            $('#message').css('display', 'block');
            $('#message').html('Name Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else if (category_id == '') {

            $('#message').css('display', 'block');
            $('#message').html('Category Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else if (icon == '') {

            $('#message').css('display', 'block');
            $('#message').html('Icon Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else if (price == '') {

            $('#message').css('display', 'block');
            $('#message').html('Price Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else if (app_image == '') {

            $('#message').css('display', 'block');
            $('#message').html('App Image Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else if (description == '') {

            $('#message').css('display', 'block');
            $('#message').html('Description Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else if (instruction == '') {

            $('#message').css('display', 'block');
            $('#message').html('Instruction Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else {


            if (confirm("Are you sure?")) {

                $('#message').css('display', 'block');
                $('#message').html('processing.........');
                $('#message').addClass('alert-success');

                $('#loader').show();
                $.ajax({
                    url: "{{ route('admin.package.upload') }}",
                    method: "POST",
                    data: new FormData(this),
                    dataType: 'JSON',
                    contentType: false,
                    cache: false,
                    processData: false,
                    success: function(data) {

                        console.log(data);


                        if (data == 'success') {

                            $('#loader').hide();
                            $('#message').hide();

                            swal("Success!", "Inserted Successfully", "success");

                            CKEDITOR.instances['description'].setData('');
                            CKEDITOR.instances['instruction'].setData('');
                            $('#name').val('');
                            $('#price').val('');
                            $('#old_price').val('');
                            $('#icon').val('');
                            $('#category_id').val('');
                            $('#special').val('');
                            $('#app_image').val('');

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









});
</script>


@endsection