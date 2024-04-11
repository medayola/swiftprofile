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
                                    id="comments_datatable">
                                    <thead>
                                        <tr style="font-size: 11px;">
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Comment</th>

                                            <th>Status</th>


                                            <th>Created_AT </th>
                                            <!-- <th>Status</th> -->

                                            <th>Action</th>
                                            <th>#</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr style="font-size: 11px;">
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Comment</th>

                                            <th>Status</th>


                                            <th>Created_AT</th>
                                            <!-- <th>Status</th> -->

                                            <th>Action</th>
                                            <th>#</th>
                                        </tr>
                                    </tfoot>

                                    <tbody>
                                        <?php $no = 1;?>
                                        @foreach($comments as $comment)

                                        <tr style="font-size: 11px;">

                                            <td>{{$no}}</td>
                                            <td>{{$comment->name}}</a>
                                            </td>
                                            <td>{{$comment->email}}</td>
                                            <td>{{$comment->comment}} </td>
                                            <td>
                                                @if($comment->status == 'ACTIVE')
                                                <span class="badge badge-success">ACTIVE</span>
                                                @else
                                                <span class="badge badge-dark">{{$comment->status}}</span>
                                                @endif
                                            </td>

                                            <td>
                                                {{$comment->created_at}}
                                            </td>

                                            <td>
                                                @if($comment->status == 'ACTIVE')
                                                <button class="btn btn-danger btn-sm" id="ActionBtn"
                                                    data-id="{{$comment->id}}" data-type="DISABLED">DISABLE</button>
                                                @else
                                                <button class="btn btn-success btn-sm" id="ActionBtn"
                                                    data-id="{{$comment->id}}" data-type="ACTIVE">ACTIVATE</button>
                                                @endif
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
    $('#comments_datatable').DataTable();



    $('body').delegate('#ActionBtn', 'click', function(e) {

        e.preventDefault();
        var type = $(this).data('type');
        var id = $(this).data('id');


        // alert(type)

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
                    url: "{{route('admin.events.comments.status')}}",
                    method: "POST",
                    data: {
                        id: id,
                        type: type,
                        _tokens: _tokens
                    },
                    success: function(data) {

                        //console.log(data)


                        if (data == 1) {
                            swal({
                                title: "Success!",
                                text: "Done successfully",
                                icon: "success",
                                timer: 3000,
                                showConfirmButton: false

                            })
                            //$('.overlays').hide();
                            window.location.reload();
                        } else {
                            swal({
                                title: "Opps!",
                                text: data,
                                icon: "error",
                                timer: 3000,
                                showConfirmButton: false

                            })
                            //$('.overlays').hide();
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