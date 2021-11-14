@extends('AdminLayouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Payment System</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">View</li>
								<li class="breadcrumb-item active" aria-current="page"><a href="{{route('admin.paymentsystem.create')}}">Create</a></li>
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
						<div class="box-header with-border bg-twitter">
						  <h4 class="box-title" style="color: #fff;">Record</h4>
						</div>
						<div class="box-body bg-twitter">
						  




<div class="table-responsive">
  <table class="table table-centered table-nowrap table-hover table-stripped" id="coupons_datatable">
    <thead>
                                                    <tr>
                                                      <th>#</th>
                                                        <th>Country Name</th>
                                                      <th>Abbr</th>
                                                      <th>Rate</th>
                                                      <th>Code $ Symbol</th>
                                                      <th>Action</th>
                                                        <th>Created At</th>
                                                    </tr>
                                                </thead>
                                                <tfoot>
                                                    <th>#</th>
                                                        <th>Country Name</th>
                                                      <th>Abbr</th>
                                                      <th>Rate</th>
                                                      <th>Code $ Symbol</th>
                                                      <th>Action</th>
                                                        <th>Created At</th>
                                                </tfoot>
                                                
                                                <tbody>
                                                  <?php $no = 1;?>
                                                  @foreach($payments as $system)

                                                  <tr>

                                                    <td>{{$no}}</td>
                                                    <td>{{$system->country_name}}</td>
                                                   
                                                    <td>{{$system->abbr}}</td>
                                                    <td>{{$system->rate}}</td>
                                                    <td>{{$system->payment_code}} - {{$system->payment_symbol}}</td>
                                                    <td><a href="edit/{{$system->payment_system_id}}" class="btn btn-primary btn-sm">Edit</a></td>
                                                    <td>{{$system->created_at}}</td>
                                                    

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