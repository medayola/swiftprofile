@extends('AdminLayouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">Speaker</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">Edit</li>
                                <li class="breadcrumb-item active" aria-current="page"><a
                                        href="/admin/events/speakers/{{$speaker->event_id}}">Speakers</a></li>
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
                            <a href="/admin/events/speakers/{{$speaker->event_id}}"
                                class="btb btn-success btn-sm right">Speaker
                                <i class="fa fa-book"></i></a>
                        </div>
                        <div class="box-body">



                            <form id="update_speaker" method="POST" enctype="multipart/form-data">
                                <div class="alert" id="message" style="display: none;"></div>
                                {{ csrf_field() }}



                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="control-label"
                                                style="font-weight: 500; color: #000;">Image</label>
                                            <input type="file" name="image" id="image" class="form-control"
                                                placeholder="Enter Link" accept=".png, .jpg, .jpeg">
                                            <small style="color: #000; font-weight: 500;"></small>
                                            <img src="{{$speaker->image}}" width="100px" />
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="control-label"
                                                style="font-weight: 500; color: #000;">Name</label>
                                            <input type="text" name="name" id="name" class="form-control"
                                                placeholder="Enter Name" value="{{$speaker->name}}">
                                            <small style="color: #000; font-weight: 500;"></small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #000;">Position
                                            </label>
                                            <input type="text" name="position" id="position" class="form-control"
                                                placeholder="Enter Position" value="{{$speaker->position}}">
                                            <small style="color: #000; font-weight: 500;"></small>
                                        </div>
                                    </div>
                                </div>


                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #000;">Company
                                            </label>
                                            <input type="text" name="company" id="company" class="form-control"
                                                placeholder="Enter Company" value="{{$speaker->company}}">
                                            <small style="color: #000; font-weight: 500;"></small>
                                        </div>
                                    </div>

                                    <input type="hidden" id="id" name="id" value="{{$speaker->id}}" />
                                    <input type="hidden" id="old_speaker_status" name="old_speaker_status"
                                        value="{{$speaker->status}}" />
                                    <!-- <div class="row"> -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #000;">linkedIn -
                                                Optional
                                            </label>
                                            <input type="text" name="linkedin" id="linkedin" class="form-control"
                                                placeholder="Enter LinkedIn" value="{{$speaker->linkedin}}">
                                            <small style="color: #000; font-weight: 500;"></small>
                                        </div>
                                    </div>


                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #000;">Instagram
                                                - Optional
                                            </label>
                                            <input type="text" name="instagram" id="instagram" class="form-control"
                                                placeholder="Enter Instagram" value="{{$speaker->instagram}}">
                                            <small style="color: #000; font-weight: 500;"></small>
                                        </div>
                                    </div>



                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #000;">Twitter -
                                                Optional
                                            </label>
                                            <input type="text" name="twitter" id="twitter" class="form-control"
                                                placeholder="Enter Twitter" value="{{$speaker->twitter}}">
                                            <small style="color: #000; font-weight: 500;"></small>
                                        </div>
                                    </div>



                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #000;">
                                                Status
                                            </label>

                                            <select class="form-control" id="speaker_status" name="speaker_status">
                                                <option value="INACTIVE">INACTIVE</option>
                                                <option value="ACTIVE">ACTIVE</option>

                                            </select>

                                            <small style="color: #000; font-weight: 500;"></small>
                                        </div>
                                    </div>

                                </div>




                                <div>
                                    <div class="loader"></div>
                                    <button class="btn btn-warning" type="submit">
                                        <i class="fa fa-pencil fa-lg"></i> Update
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
<script type="text/javascript" src="{{asset('js/app.js')}}"></script>
<script type="text/javascript">
$(document).ready(function() {

    var _tokens = $('input[name=_token]').val();

    var old_speaker_status = $('#old_speaker_status').val();
    $('#speaker_status').val(old_speaker_status);

    $('#update_speaker').on('submit', function(event) {


        event.preventDefault();



        var image = $('#image').val();
        var name = $('#name').val();
        var position = $('#position').val();
        var company = $('#company').val();
        var linkedin = $('#linkedin').val();
        var instagram = $('#instagram').val();
        var twitter = $('#twitter').val();


        // else if (linkedin == '') {

        //             $('#message').css('display', 'block');
        //             $('#message').html('LinkedIn Field Must not be empty');
        //             $('#message').addClass('alert-danger');


        //         } else if (instagram == '') {

        //             $('#message').css('display', 'block');
        //             $('#message').html('Instagram Field Must not be empty');
        //             $('#message').addClass('alert-danger');


        //         } else if (twitter == '') {

        //             $('#message').css('display', 'block');
        //             $('#message').html('Twitter Field Must not be empty');
        //             $('#message').addClass('alert-danger');


        //         }


        if (name == '') {

            $('#message').css('display', 'block');
            $('#message').html('Name Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else if (position == '') {

            $('#message').css('display', 'block');
            $('#message').html('Position Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else if (company == '') {

            $('#message').css('display', 'block');
            $('#message').html('Company Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else {


            if (confirm("Are you sure?")) {

                $('#message').css('display', 'block');
                $('#message').html('processing.........');
                $('#message').addClass('alert-success');

                $('#loader').show();
                $.ajax({
                    url: "{{ route('admin.events.speakers.update') }}",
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

                            swal("Success!", 'Created successfully', "success");


                            // $('#name').val('');
                            // $('#image').val('');
                            // $('#position').val('');
                            // $('#company').val('');
                            // $('#linkedin').val('');
                            // $('#twitter').val('');
                            // $('#instagram').val('');


                            // CKEDITOR.instances['desc'].setData('');
                            // window.location.href = '/admin/events/speakers/' + data.id;
                            window.location.reload();
                        } else {

                            $('#loader').hide();
                            $('#message').hide();

                            swal("Error!", data.message, "error");

                        }







                    }


                });

            }




        }


    });









});
</script>


@endsection