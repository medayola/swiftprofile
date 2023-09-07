@extends('layouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">Certificates and Badges</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">Record</li>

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
                        <!--   <div class="box-header with-border bg-twitter">
          <h4 class="box-title" style="color: #fff;">Record</h4>
        </div> -->
                        <div class="box-body">

                            @if (Session::has('success'))
                            <div class="alert alert-success text-center">
                                <a href="#" class="close" data-dismiss="alert" aria-label="close">×</a>
                                <p>{{ Session::get('success') }}</p>
                            </div>
                            @endif


                            @if (Session::has('error'))
                            <div class="alert alert-danger text-center">
                                <a href="#" class="close" data-dismiss="alert" aria-label="close">×</a>
                                <p>{{ Session::get('error') }}</p>
                            </div>
                            @endif

                            <div class="table-responsive">
                                <table class="table table-centered table-nowrap table-hover table-stripped"
                                    id="certs_datatable">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Course</th>
                                            <th>Action</th>

                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <th>#</th>
                                        <th>Course</th>
                                        <th>Action</th>

                                    </tfoot>


                                    <tbody>
                                        <?php $no = 1; ?>
                                        @foreach($badges as $badge)

                                        <tr>
                                            <td>{{$no}}</td>
                                            <td>{{$badge->package->p_name}}</td>
                                            <td>
                                                @if($badge->ending_date < date('Y-m-d')) @if($badge->cert == null)
                                                    <a href="/user/brint/badge/generate/{{$badge->b_order_id}}/{{$badge->package->package_id}}"
                                                        class="btn btn-primary btn-sm">Generate
                                                    </a>
                                                    @else
                                                    <a href="{{asset('/'.$badge->cert->cert_name)}}"
                                                        class="btn btn-success btn-sm" download>Download</a>
                                                    @endif

                                                    @else <button class="btn btn-danger btn-sm disabled">Not
                                                        Available</button>

                                                    @endif </td>
                                        </tr>
                                        <?php $no++; ?>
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

    function validateEmail(email) {
        var re = /\S+@\S+\.\S+/;
        return re.test(email);
    }


    var _tokens = $('input[name=_token]').val();

    $('#certs_datatable').DataTable();







});
</script>




@endsection