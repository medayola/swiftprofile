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
                                <li class="breadcrumb-item" aria-current="page">View</li>
                                <li class="breadcrumb-item active" aria-current="page"><a
                                        href="{{route('admin.package.create')}}">Create</a></li>
                            </ol>
                        </nav>
                    </div>
                </div>

            </div>
        </div>

        <!-- Main content -->
        <section class="content">
            <div class="row">

                @foreach($packages as $pac)


                <div class="col-xl-4 col-lg-6">
                    <div class="box box-inverse box-primary">
                        <div class="box-body">
                            <a class="avatar float-start me-20" href="javascript:void(0)"
                                style="background-color:#fff;">
                                <img src="{{$pac->app_image}}" alt="">

                            </a>
                            <a class="avatar float-start me-20" href="javascript:void(0)"
                                style="background-color:#fff;">
                                <img src="{{$pac->p_icon}}" alt="">

                            </a>
                            <div>
                                <small class="float-end">${{number_format($pac->p_price,2)}}


                                    @if(auth()->guard('admin')->user()->type ==
                                    'Admin')<a href="edit/{{$pac->package_id}}" class="text-white"><i
                                            class="fa fa-pencil"> </i></a>
                                    @if($pac->p_status == 'active') <i class="fa fa-eye" style="color: red;"
                                        id="deactivate" data-id="{{$pac->package_id}}"></i> @else <i class="fa fa-eye"
                                        style="color: green;" id="activate" data-id="{{$pac->package_id}}"></i> @endif
                                    @else - @endif </small>


                                <div class="fs-6">{{$pac->category_name}}</div>
                                <div class="fs-5 mb-10">{{$pac->p_name}}</div>




                                <blockquote class="blockquote my-20 fs-16 text-white"> {!! $pac->p_desc !!}
                                </blockquote>
                                <blockquote class="blockquote my-20 fs-16 text-white"> {!! $pac->p_instruction !!}
                                </blockquote>

                            </div>
                            <div class="text-center">@if($pac->p_old_price == '') @else old price:
                                <s>${{number_format($pac->p_old_price, 2) }}</s>, @endif status: {{$pac->p_status}}
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach



            </div>
        </section>
        <!-- /.content -->

    </div>
</div>
<!-- /.content-wrapper -->

<script type="text/javascript" src="{{ asset('js/app.js') }}"></script>
<script type="text/javascript">
$(document).ready(function() {

    var _tokens = $('input[name=_token]').val();



    $('body').delegate('#deactivate', 'click', function(e) {

        e.preventDefault();
        var id = $(this).data('id');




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
                    url: "{{route('admin.package.deactivate')}}",
                    method: "POST",
                    data: {
                        id: id,
                        _tokens: _tokens
                    },
                    success: function(data) {

                        //console.log(data)


                        if (data == 'success') {
                            swal({
                                title: "Success!",
                                text: "deleted successfully",
                                icon: "success",
                                timer: 3000,
                                showConfirmButton: false

                            })
                            $('.overlays').hide();
                            window.location.reload();
                        } else {
                            swal({
                                title: "Opps!",
                                text: data,
                                icon: "error",
                                timer: 3000,
                                showConfirmButton: false

                            })
                            $('.overlays').hide();
                        }



                    }

                })




            } else {
                swal("Cancelled", "No data was sent to database", "info");
            }
        })


        //}

    });













    $('body').delegate('#activate', 'click', function(e) {

        e.preventDefault();
        var id = $(this).data('id');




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
                    url: "{{route('admin.package.activate')}}",
                    method: "POST",
                    data: {
                        id: id,
                        _tokens: _tokens
                    },
                    success: function(data) {

                        //console.log(data)


                        if (data == 'success') {
                            swal({
                                title: "Success!",
                                text: "deleted successfully",
                                icon: "success",
                                timer: 3000,
                                showConfirmButton: false

                            })
                            $('.overlays').hide();
                            window.location.reload();
                        } else {
                            swal({
                                title: "Opps!",
                                text: data,
                                icon: "error",
                                timer: 3000,
                                showConfirmButton: false

                            })
                            $('.overlays').hide();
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