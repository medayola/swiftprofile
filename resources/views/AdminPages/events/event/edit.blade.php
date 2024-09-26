@extends('AdminLayouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">Events</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">Edit</li>
                                <li class="breadcrumb-item active" aria-current="page"><a
                                        href="{{route('admin.events.view')}}">View</a></li>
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
                            <a href="{{route('admin.events.view')}}" class="btb btn-success btn-sm right">Record
                                <i class="fa fa-book"></i></a>
                        </div>
                        <div class="box-body">



                            <form id="update_event" method="POST" enctype="multipart/form-data">
                                <div class="alert" id="message" style="display: none;"></div>
                                {{ csrf_field() }}



                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="control-label"
                                                style="font-weight: 500; color: #000;">Image</label>
                                            <input type="text" name="image" id="image" class="form-control"
                                                placeholder="Enter Link" value="{{$event->image}}">
                                            <small style="color: #000; font-weight: 500;"></small>
                                            <img src="{{$event->image}}" />
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="control-label"
                                                style="font-weight: 500; color: #000;">Title</label>
                                            <input type="text" name="title" id="title" class="form-control"
                                                placeholder="Enter Title" value="{{$event->title}}">
                                            <small style="color: #000; font-weight: 500;"></small>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #000;">Headings
                                            </label>
                                            <input type="text" name="headings" id="headings" class="form-control"
                                                placeholder="Enter Headings" value="{{$event->headings}}">
                                            <small style="color: #000; font-weight: 500;"></small>
                                        </div>
                                    </div>
                                </div>


                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #000;">Date
                                            </label>
                                            <input type="date" name="date" id="date" class="form-control"
                                                value="{{$event->date}}">
                                            <small style="color: #000; font-weight: 500;"></small>
                                        </div>
                                    </div>


                                    <!-- <div class="row"> -->
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #000;">Time
                                            </label>
                                            <input type="time" name="time" id="time" class="form-control"
                                                value="{{$event->time}}">
                                            <small style="color: #000; font-weight: 500;"></small>
                                        </div>
                                    </div>


                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #000;">Location
                                            </label>
                                            <input type="text" name="location" id="location" class="form-control"
                                                placeholder="Enter Location" value="{{$event->location}}">
                                            <small style="color: #000; font-weight: 500;"></small>
                                        </div>
                                    </div>



                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #000;">Tags
                                            </label>
                                            <input type="text" name="tags" id="tags" class="form-control"
                                                placeholder="Enter Tags" value="{{$event->tags}}">
                                            <small style="color: #000; font-weight: 500;"></small>
                                        </div>
                                    </div>


                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #000;">Duration
                                            </label>
                                            <input type="text" name="duration" id="duration" class="form-control"
                                                placeholder="Enter Duration" value="{{$event->duration}}">
                                            <small style="color: #000; font-weight: 500;"></small>
                                        </div>
                                    </div>


                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #000;">Webinar
                                                Link
                                            </label>
                                            <input type="text" name="webinar_link" id="webinar_link"
                                                class="form-control" placeholder="Enter Webinar Link"
                                                value="{{$event->webinar_link}}">
                                            <small style="color: #000; font-weight: 500;"></small>
                                        </div>
                                    </div>





                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #000;">Access
                                                Code - optional
                                            </label>
                                            <input type="text" name="access_code" id="access_code" class="form-control"
                                                placeholder="Enter Access code" value="{{$event->access_code}}">
                                            <small style="color: #000; font-weight: 500;"></small>
                                        </div>
                                    </div>


                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #000;">
                                                Status
                                            </label>

                                            <select class="form-control" id="event_status" name="event_status">

                                                <option value="ACTIVE">ACTIVE</option>
                                                <option value="INACTIVE">INACTIVE</option>
                                            </select>

                                            <small style="color: #000; font-weight: 500;"></small>
                                        </div>
                                    </div>


                                     <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #000;">
                                                Video Link
                                            </label>

                                            <input type="text" name="video_link" id="video_link" class="form-control"
                                                placeholder="Enter Video Link" value="{{$event->video_link}}">

                                            <small style="color: #000; font-weight: 500;">Optional</small>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="control-label"
                                                style="font-weight: 500; color: #000;">Description
                                            </label>
                                            <textarea class="form-control" name="desc" id="desc" rows="9"
                                                placeholder="Enter Description">{{$event->desc}}</textarea>
                                            <small style="color: #000; font-weight: 500;"></small>
                                        </div>
                                    </div>





                                </div>


                                <input type="hidden" id="id" name="id" value="{{$event->id}}" />
                                <input type="hidden" id="old_event_status" name="old_event_status"
                                    value="{{$event->status}}" />

                                <div>
                                    <div class="loader"></div>
                                    <button class="btn btn-warning" type="submit">
                                        <i class="fa fa-plus-circle fa-lg"></i> Update
                                    </button>


                                </div>

                                <!-- </div> -->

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

    var _tokens = $('input[name=_token]').val();

    var old_event_status = $('#old_event_status').val();
    $('#event_status').val(old_event_status);
    //alert(old_event_status)

    $('#update_event').on('submit', function(event) {

        for (instance in CKEDITOR.instances) {
            CKEDITOR.instances[instance].updateElement();
        }

        event.preventDefault();



        var image = $('#image').val();
        var title = $('#title').val();
        var headings = $('#headings').val();
        var date = $('#date').val();
        var time = $('#time').val();
        var desc = $('#desc').val();
        var location = $('#location').val();
        var tags = $('#tags').val();
        var duration = $('#duration').val();
        var webinar_link = $('#webinar_link').val();




        if (image == '') {

            $('#message').css('display', 'block');
            $('#message').html('Image Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else if (title == '') {

            $('#message').css('display', 'block');
            $('#message').html('Title Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else if (date == '') {

            $('#message').css('display', 'block');
            $('#message').html('Date Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else if (time == '') {

            $('#message').css('display', 'block');
            $('#message').html('Time Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else if (headings == '') {

            $('#message').css('display', 'block');
            $('#message').html('Headings Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else if (location == '') {

            $('#message').css('display', 'block');
            $('#message').html('Location Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else if (tags == '') {

            $('#message').css('display', 'block');
            $('#message').html('Tags Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else if (duration == '') {

            $('#message').css('display', 'block');
            $('#message').html('Duration Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else if (webinar_link == '') {

            $('#message').css('display', 'block');
            $('#message').html('Webinar Link Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else if (desc == '') {

            $('#message').css('display', 'block');
            $('#message').html('Desc Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else {


            if (confirm("Are you sure?")) {

                $('#message').css('display', 'block');
                $('#message').html('processing.........');
                $('#message').addClass('alert-success');

                $('#loader').show();
                $.ajax({
                    url: "{{ route('admin.events.update') }}",
                    method: "POST",
                    data: new FormData(this),
                    dataType: 'JSON',
                    contentType: false,
                    cache: false,
                    processData: false,
                    success: function(data) {

                        //console.log(data);


                        if (data == 1) {

                            $('#loader').hide();
                            $('#message').hide();

                            swal("Success!", 'Updated successfully!', "success");


                            // $('#title').val('');
                            // $('#image').val('');
                            // $('#headings').val('');
                            // $('#date').val('');
                            // $('#time').val('');
                            // $('#tags').val('');
                            // $('#duration').val('');
                            // $('#webinar_link').val('');
                            // $('#access_code').val('');


                            // CKEDITOR.instances['desc'].setData('');


                            //  window.location.href = '/admin/events/speakers/' + data.id;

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