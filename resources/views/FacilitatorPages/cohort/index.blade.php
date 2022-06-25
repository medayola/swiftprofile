@extends('FacilitatorLayouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Cohorts</h4>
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
				
						<div class="box-body">
						  




<div class="table-responsive">
  <table class="table table-centered table-nowrap table-hover table-stripped" id="coupons_datatable">
    <thead>
                                                    <tr style="font-size: 10px;">
                                                      <th>#</th>
                                                        <th>Cource Title</th>
                                                      <th>Cohort</th>
                                                      <th>Date</th>
                                                      <th>Admin</th>
                                                      <th>Amount</th>
                                                      <th>Paid</th>
                                                      <th>Status</th>
                                                      <th>Action</th>
                                                        <th>Created At</th>
                                                    </tr>
                                                </thead>
                                                <tfoot>
                                                  <tr style="font-size: 10px;">
                                                    <th>#</th>
                                                        <th>Cource Title</th>
                                                      <th>Cohort</th>
                                                      <th>Date</th>
                                                      <th>Admin</th>
                                                      <th>Amount</th>
                                                      <th>Paid</th>
                                                      <th>Status</th>
                                                      <th>Action</th>
                                                        <th>Created At</th>
                                                      </tr>
                                                </tfoot>
                                                
                                                <tbody>
                                                  <?php $no = 1;?>
                                                  @foreach($fcas as $fca)

                                                  <tr style="font-size: 10px;">

                                                    <td>{{$no}}</td>
                                                    <td>{{$fca->package->p_name}}</td>
                                                    <td>{{$fca->cohort->batch_name}}</td>
                                                    <td>{{$fca->cohort->starting_date}} - {{$fca->cohort->ending_date}}</td>
                                                    <td>

                                                       <a href="/admin/facilitator/assigned/cohort/settings/{{$fca->f_c_a_id}}#add_a_coordinator" class="btn btn-dark btn-sm btn-icon" target="_blank" title="Coordinators"><i class="fa fa-user"></i> {{$fca->admin->count()}}</a>

                                                    

                                                  </td>
                                                    <td>{{$fca->currency}}{{number_format($fca->amount)}}</td>
                                                    <td>{{$fca->currency}}{{number_format($fca->paid)}}</td>
                                                    <td><span class="badge badge-info">{{$fca->cohort->status}}</span></td>
                                                    <td><a href="/facilitator/cohort/students/{{$fca->package_id}}/{{$fca->cohort_id}}" target="_blank" class="btn btn-primary btn-sm btn-icon" title="Students"><i class="fa fa-users"></i> {{$fca->reg->count()}}</a>

                                                        <a href="/facilitator/cohort/videos/{{$fca->package_id}}/{{$fca->cohort_id}}" class="btn btn-info btn-sm btn-icon" target="_blank" title="Videos"><i class="fa fa-film"></i> {{$fca->videos->count()}}</a>

                                                     <a href="/facilitator/cohort/details/{{$fca->f_c_a_id}}" class="btn btn-warning btn-sm btn-icon" target="_blank" title="Details"><i class="fa fa-info-circle"></i> </a> 
                                                    </td>
                                                    <td>{{date('Y-m-d',strtotime($fca->created_at))}}</td>
                                              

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

$('body').delegate('#trigger','click', function(event){
$('#TriggerModal').show();

var per = $(this).data('per');
var code = $(this).data('code');
var id = $(this).data('id');

$('#coup_per').html(per+"%");

$('#coup_id').val(id);
$('#coup_code').val(code);



});

$('#close_up_trigger').click(function(){

$('#TriggerModal').hide();

});


function validateEmail(email) 
    {
        var re = /\S+@\S+\.\S+/;
        return re.test(email);
    }













	});
</script>


@endsection