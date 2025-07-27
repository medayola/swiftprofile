@extends('AdminLayouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">InterviewPrep Videos | Edit</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">{{$prep->title}}</li>
                                <li class="breadcrumb-item active" aria-current="page"><a
                                        href="{{route('admin.interviewprepvideos.view')}}">View</a></li>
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
                           Edit 
                        </div>
                        <div class="box-body">



                            <form id="UpdateForm" method="POST" enctype="multipart/form-data">
                                <div class="alert" id="message" style="display: none;"></div>
                                {{ csrf_field() }}



                                <div class="row">
                                    
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #000;">Courses</label>
                                            <select class="form-control" id="package_id" name="package_id">
                                                <option value="">Select</option>

                                                @foreach($packages as $package)

                                                <option value="{{$package->package_id}}">{{$package->p_name}}</option>
                                                @endforeach

                                            </select>
                                            <small style="color: #000; font-weight: 500;"></small>
                                        </div>
                                    </div>


                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #000;">Title
                                            </label>
                                            <input type="text" name="title" id="title" class="form-control" placeholder="Enter Title" value="{{$prep->title}}">
                                            
                                        </div>
                                    </div>


                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #000;">Status
                                            </label>
                                            <select class="form-control" id="prep_status" name="prep_status">
                                                <option value="DISABLED">DISABLE</option>
                                                <option value="ACTIVE">ACTIVE</option>
                                            </select>
                                            <small style="color: red; font-weight: 500;"></small>
                                        </div>
                                    </div>
                                </div>


                                <div class="row">
                                  
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #000;">Cover
                                                </label>
                                            <input type="file" name="cover" id="cover" class="form-control"
                                                accept=".jpeg,.jpg,.png">
                                                <small>Optional</small>

                                                <br />
                                                <a href="{{$prep->cover}}" target="_blank"><img class="" src="{{$prep->cover}}" width="100px;" /></a>
                                            
                                        </div>
                                    </div>

                                     <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #000;">Video Link
                                            </label>
                                            <input type="text" name="video_link" id="video_link" class="form-control" placeholder="Enter Video Link" value="{{$prep->video_link}}">
                                            
                                        </div>
                                    </div>

                                     <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #000;">Sort
                                            </label>
                                            <input type="text" name="sort" id="sort" class="form-control" placeholder="E.g number or alphabet" value="{{$prep->sort}}">

                                            <small>ASC</small>
                                            
                                        </div>
                                    </div>
                                </div>




                        


                                <input type="hidden" name="id" id="id" value="{{$prep->id}}">
                                 <input type="hidden" name="old_status" id="old_status" value="{{$prep->status}}">
                                   <input type="hidden" name="old_package_id" id="old_package_id" value="{{$prep->package_id}}">




                                <div>
                                    <div class="loader"></div>
                                    <button class="btn btn-warning" type="submit">
                                        <i class="fa fa-pencil fa-lg"></i> Update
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


    var old_status = $('#old_status').val();
        $('#prep_status').val(old_status);

        var old_package_id = $('#old_package_id').val();
        $('#package_id').val(old_package_id);

    var _tokens = $('input[name=_token]').val();




$('#UpdateForm').on('submit', function(event) {

        for (instance in CKEDITOR.instances) {
            CKEDITOR.instances[instance].updateElement();
        }

        event.preventDefault();

        var package_id = $('#package_id').val();
        var title = $('#title').val();
        var cover = $('#cover').val();
        var video_link = $('#video_link').val();
        var sort = $('#sort').val();




        if (package_id == '') {

            $('#message').css('display', 'block');
            $('#message').html('Course Field is required!');
            $('#message').addClass('alert-danger');


        } else if (title == '') {

            $('#message').css('display', 'block');
            $('#message').html('Title Field is required!');
            $('#message').addClass('alert-danger');


        }  else if (video_link == '') {

            $('#message').css('display', 'block');
            $('#message').html('Video Link Field is required!');
            $('#message').addClass('alert-danger');


        } else if (sort == '') {

            $('#message').css('display', 'block');
            $('#message').html('Sort Field is required!');
            $('#message').addClass('alert-danger');


        } else {


            if (confirm("Are you sure?")) {

                $('#message').css('display', 'block');
                $('#message').html('processing.........');
                $('#message').addClass('alert-success');

                $('#loader').show();
                $.ajax({
                    url: "{{ route('admin.interviewprepvideos.update') }}",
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

                            swal("Success!", "Updated Successfully", "success");


                            // $('#package_id').val('');
                            $('#cover').val('');
                            // $('#title').val('');
                            // $('#sort').val('');
                            // $('#video_link').val('');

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







});
</script>    

@endsection
