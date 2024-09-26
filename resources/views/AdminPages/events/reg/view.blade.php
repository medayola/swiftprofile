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
                                <li class="breadcrumb-item" aria-current="page">{{$event->title}}: {{$event->headings}}
                                </li>
                                <li class="breadcrumb-item active" aria-current="page"><a
                                        href="{{route('admin.events.view')}}">Record</a></li>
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
                        <!-- <div class="box-header with-border">
						  <h4 class="box-title" style="color: #fff;">Record</h4>
						</div> -->
                        <div class="box-body">





                            <div class="table-responsive">
                                <table class="table table-centered table-nowrap table-hover table-stripped"
                                    id="regs_datatable">
                                    <thead>
                                        <tr style="font-size: 11px;">
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Phone Number</th>

                                            <!-- <th>School</th> -->
                                            <th>Country</th>
                                            <th>Tech Experience</th>
                                            <th>Take Through</th>
                                            <th>Brint Interest</th>
                                            <th>Training Interest</th>
                                            <th>Previous Webinar</th>
                                            <th>Receive Recording Link</th>
                                            <th>About Us</th>
                                            <!-- <th>Comments</th> -->
                                            <th>Created_AT </th>
                                            <!-- <th>Status</th> -->

                                            <!-- <th>Action</th> -->
                                            <th>#</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr style="font-size: 11px;">
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Phone Number</th>
                                            <th>Country</th>

                                            <th>Tech Experience</th>
                                            <th>Take Through</th>
                                            <th>Brint Interest</th>
                                            <th>Training Interest</th>
                                            <th>Previous Webinar</th>
                                            <th>Receive Recording Link</th>
                                            <th>About Us</th>
                            

                                            <th>Created_AT</th>
                                            <th>#</th>
                                        </tr>
                                    </tfoot>

                                    <tbody>
                                        <?php $no = 1;?>
                                        @foreach($registrations as $reg)

                                        <tr style="font-size: 11px;">

                                            <td>{{$no}}</td>
                                            <td>{{$reg->name}}</a>
                                            </td>
                                            <td>{{$reg->email}}</td>
                                            <td>{{$reg->phone_no}} </td>
                               <td> {{$reg->country}} </td>
                                            <td> {{$reg->tech_experience}} </td>
                                            <td> {{$reg->take_through}} </td>
                                            <td> {{$reg->brint_interest}} </td>
                                            <td> {{$reg->training_interest}} </td>
                                            <td> {{$reg->attended_previous_webinar}} </td>
                                            <td> {{$reg->receive_webinar_recording_link}} </td>
                                            <td> {{$reg->hear_about_us}} </td>

                                            <td>
                                                {{$reg->created_at}}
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
<!-- /.content-wrapper -->
<script type="text/javascript" src="{{asset('js/app.js')}}"></script>

<script type="text/javascript">
$(document).ready(function() {

    var _tokens = $('input[name=_token]').val();
    $('#regs_datatable').DataTable();

});
</script>




@endsection