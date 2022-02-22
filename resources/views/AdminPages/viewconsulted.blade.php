@extends('AdminLayouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">SwiftProfile</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">Consulted</li>
                <li class="breadcrumb-item active" aria-current="page"><a href="{{route('admin.consultation.view')}}">Consultation</a></li>
								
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
						
						<div class="box-body">
						  



  <a href="/admin/csv/consulted" class="btn btn-primary btn-sm">Export</a>
<div class="table-responsive">

  <table class="table table-centered table-nowrap table-hover table-stripped" id="coupons_datatable">
    <thead>
                                                    <tr style="font-size: 11px;">
                                                      <th>#</th>
                                                        <th>Name</th>
                                                      <th>Email</th>
                                                       
                                                      
                                                        <th>Registered At</th>
                                                    </tr>
                                                </thead>
                                                <tfoot>
                                                	<tr style="font-size: 11px;">
                                                    <th>#</th>
                                                       <th>Name</th>
                                                      <th>Email</th>
                                                      
                                                      
                                                        <th>Registered At</th>
                                                    </tr>
                                                </tfoot>
                                                
                                                <tbody>
                                                  <?php $no = 1;?>
                                                  @foreach($consulted as $user)

                                                  <tr style="font-size: 11px;">

                                                    <td>{{$no}}</td>
                                                    <td>{{$user->name}}</td>
                                                   
                                                    <td>{{$user->email}}</td>
                                                   
                                               
                                                    
                                                    <td>{{$user->time_created}}</td>
                                                    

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