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
                                <li class="breadcrumb-item" aria-current="page">View</li>
                                <li class="breadcrumb-item active" aria-current="page"><a
                                        href="{{route('admin.events.create')}}">Create</a></li>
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
                                    id="events_datatable">
                                    <thead>
                                        <tr style="font-size: 11px;">
                                            <th>#</th>
                                            <th>Shareable Link</th>
                                            <th>Title & Headings</th>
                                            <th>Date & Time</th>

                                            <th>Speakers</th>
                                            <th>Video</th>
                                            <th>Regs</th>
                                            <th>Comments</th>
                                            <th>Views </th>
                                            <th>Status</th>

                                            <th>Action</th>
                                            <th>#</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr style="font-size: 11px;">
                                            <th>#</th>
                                            <th>Shareable Link</th>
                                            <th>Title & Headings</th>
                                            <th>Date & Time</th>

                                            <th>Video</th>
                                            <th>Speakers</th>
                                            <th>Regs</th>
                                            <th>Comments</th>
                                            <th>Views</th>
                                            <th>Status</th>

                                            <th>Action</th>
                                            <th>#</th>
                                        </tr>
                                    </tfoot>

                                    <tbody>
                                        <?php $no = 1;?>
                                        @foreach($events as $event)

                                        <tr style="font-size: 11px;">

                                            <td>{{$no}}</td>
                                            <td><a href="https://www.swiftprofile.com/event/{{$event->title}}"
                                                    target="_blank">https://www.swiftprofile.com/event/{{$event->title}}</a>
                                            </td>
                                            <td>{{$event->title}}: {{$event->headings}}</td>
                                            <td>{{$event->date}} : {{$event->time}} </td>
                                            <td><a href="/admin/events/speakers/{{$event->id}}" target="_blank"><span
                                                        class="text-primary">{{$event->speakers->count()}}</span></a>
                                            </td>
                                            <td>@if($event->video_link != null) 
                                                <a href="{{$event->video_link}}" class="btn btn-primary btn-icon btn-sm" target="_blank"><i class="fa fa-film"></i></a>
                                            @endif</td>
                                            <td><a href="/admin/events/registration/{{$event->id}}"
                                                    target="_blank"><span
                                                        class="text-primary">{{$event->regs->count()}}</span></a></td>
                                            <td><a href="/admin/events/comments/{{$event->id}}" target="_blank"><span
                                                        class="text-primary">{{$event->comments->count()}}</span></a>
                                            </td>
                                            <td> <span class="text-primary">{{$event->views->count()}}</span></td>
                                            <td>
                                                @if($event->status == 'ACTIVE')
                                                <span class="badge badge-success">ACTIVE</span>
                                                @else
                                                <span class="badge badge-dark">{{$event->status}}</span>
                                                @endif
                                            </td>

                                            <td>
                                                <a href="/admin/events/edit/{{$event->id}}" class="btn btn-dark btn-sm">
                                                    Edit
                                                    Event</a>

                                                <a href="/admin/events/details/{{$event->id}}"
                                                    class="btn btn-info btn-sm">
                                                    Details </a>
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
    $('#events_datatable').DataTable();


});
</script>


@endsection