@extends('AdminLayouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">Interview Prep</h4>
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


        <div class="container row">

            <div class="col-md-10"></div>
            <div class="col-md-2"><a href="/admin/interviewprep/add-a-course" target="_blank" class="btn btn-primary btn info btn-sm">+
                    Add</a></div>
        </div>



        <!-- Main content -->
        <section class="content">
            <div class="row">
                <div class="col-12">
                    <div class="box">
                        <div class="box-header with-border bg-twitter">
                            <h4 class="box-title" style="color: #fff;">Record</h4>
                        </div>
                        <div class="box-body bg-twitter">


                            <div class="table-responsive">
                                <table class="table table-centered table-nowrap table-hover table-stripped" id="categories_datatable">
                                    <thead>
                                        <tr style="background: #fff; color: #000;">
                                            <th>#</th>
                                            <th>Course Title</th>
                                            <th>Status</th>
                                            <th>Preps</th>
                                            <th>Cohort Access</th>
                                            <th>Actions</th>
                                            <th>Created AT</th>



                                        </tr>
                                    </thead>
                                    <tfoot style="background: #fff; color: #000;">
                                        <th>#</th>
                                        <th>Course Title</th>
                                        <th>Status</th>
                                        <th>Preps</th>
                                        <th>Cohort Access</th>
                                        <th>Actions</th>
                                        <th>Created AT</th>


                                    </tfoot>

                                    <tbody>
                                        <?php $no = 1; ?>
                                        @foreach($interviewpreps as $prep)

                                        <tr style="color: #fff;">

                                            <td>{{$no}}</td>
                                            <td>{{$prep->package->p_name}}</td>
                                            <td>@if($prep->status == 'ACTIVE') <span class="badge badge-success">Active</span> @else <span class="badge badge-danger">DISABLED</span> @endif</td>

                                            <td></td>
                                            <td><a href="/admin/interviewprep/cohort-access/{{base64_encode($prep->package_id)}}" target="_blank" class="btn btn-info btn-sm">{{$prep->package->cohort->count()}}</a>
                                            </td>
                                            <td></td>
                                            <td>{{$prep->created_at}}</td>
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
@endsection