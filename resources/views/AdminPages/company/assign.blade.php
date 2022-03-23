@extends('AdminLayouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Placement Assign</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">{{$com->company_name}}</li>
								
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
                                                    <tr style="font-size: 11px;">
                                                      <th>#</th>
                                                      <th>Placement ID</th>
                                                        <th>Email</th>
                                                     
                                                      <th>firstName</th>
                                                      
                                                      
                                                      <th>schoolName</th>
                                                      <th>Course</th>
                                                      <th>Details</th>
                                                    </tr>
                                                </thead>
                                                <tfoot>
                                                  <tr style="font-size: 11px;">
                                                    <th>#</th>
                                                    <th>Placement ID</th>
                                                      <th>Email</th>
                                                     
                                                      <th>firstName</th>
                                                      
                                                     
                                                      <th>schoolName</th>
                                                      <th>Course</th>
                                                      <th>Details</th>
                                                      </tr>
                                                </tfoot>
                                                
                                                <tbody>
                                                  <?php $no = 1;?>
                                                  @foreach($assigns as $ass)

                                                  <tr style="font-size: 11px;">

                                                    <td>{{$no}}</td>
                                                    <td>{{$ass->unique_code}}</td>
                                                    <td>{{$ass->email}}</td>
                                                    <td>{{$ass->first_name}} {{$ass->second_name}}</td>
                                                    <td>{{$ass->school_name}}</td>
                                                    <td>{{$ass->course}}</td>
                                                    <td> <a href="/admin/placement/details/{{$ass->unique_code}}" class="btn btn-primary btn-sm" target="_blank">Details</a> </td>
                                                  
                                                  
                                                    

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