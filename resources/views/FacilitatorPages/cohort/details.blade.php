@extends('FacilitatorLayouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">{{$fca->cohort->batch_name}}</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">Details</li>
						
							</ol>
						</nav>
					</div>
				</div>
				
			</div>
		</div>

    <input type="hidden" name="cohort_id" id="cohort_id" value="{{$fca->cohort_id}}">
    <input type="hidden" name="package_id" id="package_id" value="{{$fca->package_id}}">
    <input type="hidden" name="facilitator_id" id="facilitator_id" value="{{$fca->facilitator_id}}">
    
    <input type="hidden" name="assigned_by" id="assigned_by" value="{{$fca->assigned_by}}">
     <input type="hidden" name="currency" id="currency" value="{{$fca->currency}}">
    
    
    

		<!-- Main content -->
		<section class="content">
			<div class="row">
				<div class="col-12">
					<div class="box">
						<div class="box-header with-border">
						<h5 id="edit_page">Details</h5>
						</div>
						<div class="box-body">
						  
<form id="update_form" method="POST" enctype="multipart/form-data">

 <div class="alert" id="message3" style="display: none;"></div>
 {{ csrf_field() }}
<div class="row">
  <div class="col-md-4">
     <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Course Title</label>
   <input type="text" class="form-control" value="{{$fca->package->p_name}}" readonly>
            
<small style="color: #fff; font-weight: 500;"></small>
</div>
  </div>

  <div class="col-md-4">
       <div class="form-group">
             <label for="control-label" style="font-weight: 500; color: #000;">Batch / Cohort</label>
             <input type="text" class="form-control" value="{{$fca->cohort->batch_name}}" readonly>
     
             <small style="color: #000; font-weight: 500;"></small>
           </div>
  </div>


 <div class="col-md-4">
    <div class="form-group">
             <label for="control-label" style="font-weight: 500; color: #000;">Status</label>
             <input type="text" class="form-control" value="{{$fca->cohort->status}}" readonly>
     
             <small style="color: #000; font-weight: 500;"></small>
           </div>
  </div>


   <div class="col-md-6">
    <div class="form-group">
             <label for="control-label" style="font-weight: 500; color: #000;">Amount</label>
           <input type="text" class="form-control" value="{{$fca->currency}}{{number_format($fca->amount)}}" readonly>
     
             <small style="color: #000; font-weight: 500;"></small>
           </div>
  </div>
   <div class="col-md-6">
    <div class="form-group">
             <label for="control-label" style="font-weight: 500; color: #000;">Paid</label>
           <input type="text" class="form-control" value="{{$fca->currency}}{{number_format($fca->paid)}}" readonly>
     
             <small style="color: #000; font-weight: 500;"></small>
           </div>
  </div>





</div>

           

<div class="container">
    <div class="loader"></div>
      <a href="/facilitator/cohort/videos/{{$fca->package_id}}/{{$fca->cohort_id}}" class="btn btn-info btn-sm" target="_blank">
              Videos {{$fca->videos->count()}}
              </a> <a href="/facilitator/cohort/students/{{$fca->package_id}}/{{$fca->cohort_id}}" target="_blank" class="btn btn-primary btn-sm btn-icon" title="Students"> Students {{$fca->reg->count()}}</a>
            </div> 




      </form>


						</div>
					</div>
				</div>
			</div>




      <div class="row">
        <div class="col-12">
          <div class="box">
            <div class="box-header with-border">
                  <h5 id="add_a_coordinator">Coordinators</h5> 
            </div>
            <div class="box-body">
              


<div class="table-responsive">
  <table class="table table-centered table-nowrap table-hover table-stripped" id="coordinator_datatable">
    <thead>
                                                    <tr style="font-size: 10px;">
                                                      <th>#</th>
                                                            <th>Admin Name</th>
                                                      <th>Role</th>
                                                      <th>Email Address</th>
                                                      <th>Phone Number</th>
                                                      <th>Created At</th>
                                                   
                                                       
                                                    </tr>
                                                </thead>
                                                <tfoot>
                                                  <tr style="font-size: 10px;">
                                                    <th>#</th>
                                                          <th>Admin Name</th>
                                                      <th>Role</th>
                                                      <th>Email Address</th>
                                                      <th>Phone Number</th>
                                                      <th>Created At</th>
                                                      
                                                      </tr>
                                                </tfoot>
                                                
                                                <tbody>
                                                   <?php $no = 1;?>
                                      @foreach($coors as $coor)
                                      <tr>
                                        <td>{{$no}}</td>
                                        <td>{{$coor->admin->name}}</td>
                                        <td>{{$coor->role}}</td>
                                        <td>{{$coor->admin->email}}</td>
                                        <td>{{$coor->admin->phone_no}}</td>
                                        <td>{{$coor->created_at}}</td>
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





      <div class="row">
        <div class="col-12">
          <div class="box">
            <div class="box-header with-border">
            <h5 id="add_payment"> Payment History</h5> 
            </div>
            <div class="box-body">
              



<div class="table-responsive">
  <table class="table table-centered table-nowrap table-hover table-stripped" id="payment_datatable">
    <thead>
                                                    <tr style="font-size: 10px;">
                                                      <th>#</th>
                                                        <th>Amount</th>
                                                      <th>ref ID</th>
                                                      <th>Status</th>
                                                      <th>Created at</th>
                                                    
                                                   
                                                       
                                                    </tr>
                                                </thead>
                                                <tfoot>
                                                  <tr style="font-size: 10px;">
                                                    <th>#</th>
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
                                        <td>{{$fca->currency}}{{number_format($payment->amount)}}</td>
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

$('#coordinator_datatable').DataTable();
$('#payment_datatable').DataTable();

var _tokens = $('input[name=_token]').val();

function addCommas(nStr){

    nStr +='';
    x = nStr.split('.');
    x1 = x[0];
    x2 = x.length > 1 ? '.' + x[1] : '';
    var rgx = /(\d+)(\d{3})/;
    while(rgx.test(x1)){
      x1 = x1.replace(rgx, '$1' + ',' + '$2');
    }
    return x1 + x2;
  }





	});
</script>


@endsection