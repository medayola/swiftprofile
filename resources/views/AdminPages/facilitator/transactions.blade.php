@extends('AdminLayouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Transactions</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">Cohort - History</li>
					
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
  <table class="table table-centered table-nowrap table-hover table-stripped" id="payment_datatable">
    <thead>
                                                    <tr style="font-size: 10px;">
                                                      <th>#</th>
                                                      <th>Facilitator</th>
                                                      <th>Cohort</th>
                                                        <th>Amount</th>
                                                      <th>ref ID</th>
                                                      <th>Status</th>
                                                      <th>Created at</th>
                                                    
                                                   
                                                       
                                                    </tr>
                                                </thead>
                                                <tfoot>
                                                  <tr style="font-size: 10px;">
                                                    <th>#</th>
                                                    <th>Facilitator</th>
                                                    <th>Cohort</th>
                                                                 <th>Amount</th>
                                                      <th>ref ID</th>
                                                      <th>Status</th>
                                                      <th>Created at</th>
                                                     
                                                      </tr>
                                                </tfoot>
                                                
                                                <tbody>
                                   
                                     <?php $no = 1;?>
                                      @foreach($payments as $payment)
                                      <tr>
                                        <td>{{$no}}</td>
                                        <td>{{$payment->facilitator->name}}</td>
                                        <td>{{$payment->cohort->batch_name}}</td>
                                        <td>{{$payment->assigned_cohort->currency}}{{number_format($payment->amount)}}</td>
                                        <td>{{$payment->ref_id}}</td>
                                        <td>{{$payment->status}}</td>
                                      
                                        <td>{{$payment->created_at}}</td>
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

$('#payment_datatable').DataTable();










	});
</script>


@endsection