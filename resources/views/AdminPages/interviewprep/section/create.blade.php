@extends('AdminLayouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">Interview Prep Section - Create</h4>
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


        <div class="container row">

            <div class="col-md-10"></div>
            <div class="col-md-2"><a href="/admin/interviewprep/section/{{base64_encode($package->package_id)}}" target="_blank" class="btn btn-primary btn info btn-md">
                    Record</a></div>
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



                            <form id="createSection" method="POST" enctype="multipart/form-data">
                                <div class="alert" id="message" style="display: none;"></div>
                                {{ csrf_field() }}

                                <div class="row">
                                    <div class="col-md-9">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #fff;">Name</label>
                                            <input type="text" name="name" id="name" class="form-control" placeholder="Enter Name">
                                            <small style="color: #fff; font-weight: 500;"></small>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #fff;">Points
                                                (Optional)</label>
                                            <input type="text" name="points" id="points" class="form-control" placeholder="Enter Points">
                                            <small style="color: red; font-weight: 500;">For ASC or DESC</small>
                                        </div>
                                    </div>
                                </div>


                                <input type="hidden" id="package_id" name="package_id" value="{{$package->package_id}}" />
                                <input type="hidden" id="prep_id" name="prep_id" value="{{$package->interviewprep->id}}" />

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
    CKEDITOR.replace('comment');
</script>
<script type="text/javascript">
    $(document).ready(function() {

        var _tokens = $('input[name=_token]').val();



        $('#createSection').on('submit', function(event) {



            event.preventDefault();



            var name = $('#name').val();




            if (name == '') {

                $('#message').css('display', 'block');
                $('#message').html('Name Field Must not be empty');
                $('#message').addClass('alert-danger');


            } else {


                if (confirm("Are you sure?")) {

                    $('#message').css('display', 'block');
                    $('#message').html('processing.........');
                    $('#message').addClass('alert-success');

                    $('#loader').show();
                    $.ajax({
                        url: "{{ route('admin.interviewprep.section.store') }}",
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

                                swal("Success!", "Inserted Successfully", "success");


                                $('#name').val('');
                                $('#points').val('');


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