@extends('AdminLayouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Brint Videos</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">View</li>
								<li class="breadcrumb-item active" aria-current="page"><a href="{{route('admin.brint.videoupload.file')}}">Create</a></li>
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
  <table class="table table-centered table-nowrap table-hover table-stripped" id="coupons_datatable">
    <thead>
                                                    <tr style="font-size: 10px;">
                                                      <th>#</th>
                                                      <th><i class="fa fa-search"></i></th>
                                                        <th>Package Name</th>
                                                        <th>Batch/Cohort</th>
                                                      <th>Video Name</th>
                                                      <th>Server Name</th>
                                                      <th>Viewers</th>
                                                      <th>Ordered By</th>
                                                      <th>Alt Access</th>
                                                      
                                                      <th>Action</th>
                                                      <th></th>
                                                       
                                                    </tr>
                                                </thead>
                                                <tfoot>
                                                  <tr style="font-size: 11px;">
                                                    <th>#</th>
                                                    <th><i class="fa fa-search"></i></th>
                                                          <th>Package Name</th>
                                                          <th>Batch/Cohort</th>
                                                      <th>Video Name</th>
                                                      <th>Server Name</th>
                                                      <th>Viewers</th>
                                                      <th>Ordered By</th>
                                                      <th>Alt Access</th>
                                                   
                                                      <th>Action</th>
                                                      <th></th>
                                                    </tr>
                                                </tfoot>
                                                
                                                <tbody>
                                                  <?php $no = 1;?>
                                                  @foreach($videos as $video)

                                                  <tr style="font-size: 11px;">

                                                    <td>{{$no}}</td>
                                                    <td>{{$video->by_text}}</td>
                                                    <td>{{$video->p_name}}</td>
                                                   <td>{{$video->batch_name}}</td>
                                                    <td>{{$video->video_name}}</td>
                                                    <td><a href="{{$video->video_server_name}}" target="_blank" class="btn btn-info btn-sm">watch</a></td>
                                                    <td> <a href="/admin/brint/video/views/{{$video->brint_video_id}}" class="btn btn-success btn-sm">{{count($video->views)}} User(s)</a></td>
                                                    <td>{{count($video->all_orders)}} User(s)</td>
                                                    <td>{{count($video->all_access)}} User(s)</td>
                                            
                                                    <td>
                                                      <!-- <a href="/admin/brint/video/access/{{$video->brint_video_id}}" class="btn btn-success btn-sm">Access <i class="fa fa-lock"></i></a> -->
                                                       <a href="/admin/brint/video/alt/access/{{$video->brint_video_id}}" class="btn btn-primary btn-sm">Alt Access <i class="fa fa-lock"></i></a>
                                                    </td>
                                                    <td>   @if(auth()->guard('admin')->user()->type == 'Admin')<a href="/admin/brint/videoupload/edit/{{$video->brint_video_id}}" class="btn btn-primary btn-icon btn-sm"><i class="fa fa-pencil"></i></a> @else - @endif</td>
                                                    

                                                  </tr>

                                                  <?php $no++;?>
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
	
	$(document).ready(function(){

var _tokens = $('input[name=_token]').val();

$('#coupons_datatable').DataTable();















	});
</script>


@endsection