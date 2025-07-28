@extends('AdminLayouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">InterviewPrep Videos</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">Views</li>
					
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
            <!-- <div class="box-header with-border bg-twitter">
              <h4 class="box-title" style="color: #fff;">Record</h4>
            </div> -->
            <div class="box-body">
              



<div class="table-responsive">
  

  <table class="table table-centered table-nowrap table-hover table-stripped" id="videos_datatable">
    <thead>
                                                    <tr style="font-size: 11px;">
                                                      <th>#</th>
                                                        <th>Course</th>
                                                      <th>Title</th>
                                                      
                                                      <th>Status</th>
                                                      <th>Cohort Access</th>
                                                      <th>Views</th>
                                                      <th>Video</th>
                                                      <th>Cover</th>
                                                      <th>Sort</th>
                                                      <th>Action</th>
                                                      
                                                    </tr>
                                                </thead>
                                                <tfoot>
                                                  <tr style="font-size: 11px;">
                                                     <th>#</th>
                                                          <th>Course</th>
                                                      <th>Title</th>
                                                      
                                                      <th>Status</th>
                                                      <th>Cohort Access</th>
                                                      <th>Views</th>
                                                      <th>Video</th>
                                                      <th>Cover</th>
                                                      <th>Sort</th>
                                                      <th>Action</th>
                                                    </tr>
                                                </tfoot>
                                                
                                                <tbody>
                                                 
                                    	   <?php $no = 1;?>
                                                  @foreach($interviewpreps as $prep)

                                                  <tr style="font-size: 12px;">
                                                    <td>{{$no}}</td>
                                                      <td>{{$prep->package->p_name}}</td>
                                                      <td>{{$prep->title}}</td>
                                                      <td>@if($prep->status == 'ACTIVE')

                                                      <span class="badge badge-success">ACTIVE</span>


                                                      @else
                                                        <span class="badge badge-danger">DISABLED</span>
                                              
                                                    @endif
                                                  	</td>
                                                      <td><a href="/admin/interviewprepvideos/cohortAccess/{{base64_encode($prep->id)}}" class="btn btn-primary btn-sm" target="_blank">Cohorts</a></td>
                                                      <td><a href="/admin/interviewprepvideos/views/{{base64_encode($prep->id)}}" class="btn btn-primary btn-sm" target="_blank">Views ({{$prep->views->count()}})</a></td>
                                                      <td><a href="{{$prep->video_link}}" target="_blank"><i class="fa fa-film"></i></a></td>
                                                      <td><a href="{{$prep->cover}}" target="_blank"><img class="" src="{{$prep->cover}}" width="50px;" /></a></td>
                                                      <td>{{$prep->sort}}</td>
                                                      <td><a href="/admin/interviewprepvideos/edit/{{base64_encode($prep->id)}}" class="btn btn-primary btn-sm" target="_blank">Edit</a></td>
                                                  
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

$('#videos_datatable').DataTable();







	});
</script>




@endsection