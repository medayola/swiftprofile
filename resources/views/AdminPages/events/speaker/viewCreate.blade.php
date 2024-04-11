@extends('AdminLayouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">Speakers - {{$event->title}}</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">Create</li>
                                <li class="breadcrumb-item active" aria-current="page"><a
                                        href="{{route('admin.events.view')}}">Events</a></li>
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
                            <a href="{{route('admin.events.view')}}" class="btb btn-success btn-sm right">Events
                                <i class="fa fa-book"></i></a>
                        </div>
                        <div class="box-body">



                            <form id="create_speakers" method="POST" enctype="multipart/form-data">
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
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="control-label"
                                                style="font-weight: 500; color: #000;">Name</label>
                                            <input type="text" name="name" id="name" class="form-control"
                                                placeholder="Enter Name">
                                            <small style="color: #000; font-weight: 500;"></small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #000;">Position
                                            </label>
                                            <input type="text" name="position" id="position" class="form-control"
                                                placeholder="Enter Position">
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
                                                placeholder="Enter Company">
                                            <small style="color: #000; font-weight: 500;"></small>
                                        </div>
                                    </div>

                                    <input type="hidden" id="event_id" name="event_id" value="{{$event->id}}" />

                                    <!-- <div class="row"> -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #000;">linkedIn -
                                                Optional
                                            </label>
                                            <input type="text" name="linkedin" id="linkedin" class="form-control"
                                                placeholder="Enter LinkedIn">
                                            <small style="color: #000; font-weight: 500;"></small>
                                        </div>
                                    </div>


                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #000;">Instagram
                                                - Optional
                                            </label>
                                            <input type="text" name="instagram" id="instagram" class="form-control"
                                                placeholder="Enter Instagram">
                                            <small style="color: #000; font-weight: 500;"></small>
                                        </div>
                                    </div>



                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="control-label" style="font-weight: 500; color: #000;">Twitter -
                                                Optional
                                            </label>
                                            <input type="text" name="twitter" id="twitter" class="form-control"
                                                placeholder="Enter Twitter">
                                            <small style="color: #000; font-weight: 500;"></small>
                                        </div>
                                    </div>





                                </div>




                                <div>
                                    <div class="loader"></div>
                                    <button class="btn btn-success" type="submit">
                                        <i class="fa fa-plus-circle fa-lg"></i> Create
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











    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-12">
                <div class="box">
                    <!-- <div class="box-header with-border">
						  <h4 class="box-title" style="color: #fff;">Record</h4>
						</div> -->
                    <div class="box-body">





                        <div class="table-responsive">
                            <table class="table table-centered table-nowrap table-hover table-stripped"
                                id="comments_datatable">
                                <thead>
                                    <tr style="font-size: 11px;">
                                        <th>#</th>
                                        <th>Image</th>
                                        <th>Name</th>
                                        <th>Position & Company</th>

                                        <th>LinkedIn</th>
                                        <th>Instagram</th>
                                        <th>Twitter</th>
                                        <th>Status</th>


                                        <th>Created_AT </th>


                                        <th>Action</th>
                                        <th>#</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr style="font-size: 11px;">
                                        <th>#</th>
                                        <th>Image</th>
                                        <th>Name</th>
                                        <th>Position & Company</th>

                                        <th>LinkedIn</th>
                                        <th>Instagram</th>
                                        <th>Twitter</th>
                                        <th>Status</th>


                                        <th>Created_AT</th>


                                        <th>Action</th>
                                        <th>#</th>
                                    </tr>
                                </tfoot>

                                <tbody>
                                    <?php $no = 1;?>
                                    @foreach($speakers as $speaker)

                                    <tr style="font-size: 11px;">

                                        <td>{{$no}}</td>
                                        <td><a href="{{$speaker->image}}" target="_blank"><img src="{{$speaker->image}}"
                                                    width="200"> </a></td>
                                        <td>{{$speaker->name}}</a>
                                        </td>
                                        <td>{{$speaker->position}}, {{$speaker->company}}</td>
                                        <td><a target="_blank" href="{{$speaker->linkedin}}">{{$speaker->linkedin}}</a>
                                        </td>
                                        <td><a target="_blank"
                                                href="{{$speaker->instagram}}">{{$speaker->instagram}}</a> </td>
                                        <td><a target="_blank" href="{{$speaker->twitter}}">{{$speaker->twitter}} </a>
                                        </td>
                                        <td>
                                            @if($speaker->status == 'ACTIVE')
                                            <span class="badge badge-success">ACTIVE</span>
                                            @else
                                            <span class="badge badge-dark">{{$speaker->status}}</span>
                                            @endif
                                        </td>

                                        <td>
                                            {{$speaker->created_at}}
                                        </td>

                                        <td>
                                            <a href="/admin/events/speakers/edit/{{$speaker->id}}"
                                                class="btn btn-info btn-sm" target="_blank">Edit</a>
                                        </td>

                                        <td>{{$no}}</td>
                                    </tr>

                                    <?php    $no++;?>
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
<script type="text/javascript" src="{{asset('js/app.js')}}"></script>
<script type="text/javascript">
$(document).ready(function() {

    var _tokens = $('input[name=_token]').val();



    $('#create_speakers').on('submit', function(event) {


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


        if (image == '') {

            $('#message').css('display', 'block');
            $('#message').html('Image Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else if (name == '') {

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
                    url: "{{ route('admin.events.speakers.store') }}",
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

                            swal("Success!", 'Created successfully', "success");


                            $('#name').val('');
                            $('#image').val('');
                            $('#position').val('');
                            $('#company').val('');
                            $('#linkedin').val('');
                            $('#twitter').val('');
                            $('#instagram').val('');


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