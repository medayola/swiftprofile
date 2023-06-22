@extends('AdminLayouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">Survey Form Record</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">@if(count($surveys) > 0 )
                                    {{$package->p_name}} @else {{$package}}@endif
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">@if(count($surveys) > 0 )
                                    {{$calender->batch_name}} @else {{$calender}}@endif
                                </li>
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
                                    id="coupons_datatable">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>User Name</th>
                                            <th>User Email</th>
                                            <th>Rate</th>
                                            <th>Comment</th>
                                            <th>HAU</th>

                                            <th>Date, Time</th>

                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <th>#</th>
                                        <th>User Name</th>
                                        <th>User Email</th>
                                        <th>Rate</th>
                                        <th>Comment</th>
                                        <th>HAU</th>

                                        <th>Date, Time</th>
                                    </tfoot>

                                    <tbody>
                                        <?php $no = 1; ?>
                                        @if(count($surveys) > 0)
                                        @foreach($surveys as $user)

                                        <tr>

                                            <td>{{$no}}</td>
                                            <td><button class="btn btn-info btn-sm" id="copyLink"
                                                    data-c_link="{{$user->url_link}}">copy link!</button>
                                                {{$user->name}}
                                            </td>

                                            <td>{{$user->email}} @if($user->rate == '') - <button
                                                    class="btn btn-primary btn-sm" id="send_link"
                                                    data-user="{{$user->id}}" data-package="{{$package->package_id}}"
                                                    data-link="{{$user->url_link}}">send link</button> @else @endif</td>
                                            <td>{{$user->rate}}</td>
                                            <td>{{$user->comment}}</td>
                                            <td>{{$user->hear}}</td>

                                            <td>
                                                {{$user->created_at}}
                                            </td>


                                        </tr>

                                        <?php $no++; ?>
                                        @endforeach
                                        @else

                                        @endif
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

    $('#coupons_datatable').DataTable();



    $('body').delegate('#send_link', 'click', function() {

        var user = $(this).data('user');
        var package = $(this).data('package');
        var link = $(this).data('link');

        if (confirm("Are you sure ?")) {

            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{route('admin.surveyform.sendlink')}}",
                method: "POST",
                data: {
                    user: user,
                    package: package,
                    link: link,
                    _tokens: _tokens
                },
                success: function(data) {

                    //console.log(data);

                    if (data == 1) {
                        alert('Success');
                    } else {
                        alert(data);
                    }

                }

            })


        }
    });






    $('body').delegate('#copyLink', 'click', function(event) {
        var c_link = $(this).data('c_link');
        var link = 'https://swiftprofile.com/survey/form/' + c_link;
        CopyToClipboard(link, true, "Copied");
        alert('copied!');

    });




    function CopyToClipboard(value, showNotification, notificationText) {
        var $temp = $("<input>");
        $("body").append($temp);
        $temp.val(value).select();
        document.execCommand("copy");
        $temp.remove();

        if (typeof showNotification === 'undefined') {
            showNotification = true;
        }
        if (typeof notificationText === 'undefined') {
            notificationText = "Copied to clipboard";
        }

        var notificationTag = $("div.copy-notification");
        if (showNotification && notificationTag.length == 0) {
            notificationTag = $("<div/>", {
                "class": "copy-notification",
                text: notificationText
            });
            $("body").append(notificationTag);

            notificationTag.fadeIn("slow", function() {
                setTimeout(function() {
                    notificationTag.fadeOut("slow", function() {
                        notificationTag.remove();
                    });
                }, 1000);
            });
        }
    }





});
</script>


@endsection