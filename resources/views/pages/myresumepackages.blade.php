@extends('layouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">My Resume Package</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">Packages</li>
					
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
  <table class="table table-centered table-nowrap table-hover table-stripped" id="coupons_datatable">
    <thead>
                                                    <tr>
                                                      <th>#</th>
                                                        <th>Package Name</th>
                                                     
                                                      <th>Payment Status</th>
                                                      
                                                        <th>Resources</th>
                                                        <th>Created At</th>
                                                    </tr>
                                                </thead>
                                                <tfoot>
                                                     <th>#</th>
                                                        <th>Package Name</th>
                                                     
                                                      <th>Payment Status</th>
                                                      
                                                        <th>Resources</th>
                                                        <th>Created At</th>
                                                </tfoot>
                                                
                                                <tbody>
                                                      <?php $no = 1;?>
                                                  @foreach($resumes as $res)

                                                  <tr>

                                                    <td>{{$no}}</td>
                                                    <td>{{$res->p_name}}</td>
                                                   
                                                 
                                                    <td>@if($res->payment_status == 'half')
                  <a href="/user/balance/{{$res->order_unique_id}}" class="btn btn-success btn-sm">Balance up</a>

                  @elseif($res->payment_status == 'first payment')
                  <a href="/user/secondpayment/{{$res->order_unique_id}}" class="btn btn-success btn-sm">second payment</a>
                  @elseif($res->payment_status == 'second payment')
                  <a href="/user/thirdpayment/{{$res->order_unique_id}}" class="btn btn-success btn-sm">final payment</a>
                  
                 @elseif($res->payment_status == 'manual')
                 <span class="badge badge-info">Manual</span> -
                  @else

                  <span class="badge badge-primary">Full Payment</span>
                  @endif</td>
                                                   
                        <td><a href="/user/cv/{{$res->p_cat_id}}/{{$res->order_unique_id}}" class="btn btn-primary btn-sm">Open Cv</a></td>
                                                    <td>{{$res->order_date}}</td>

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

    function validateEmail(email) 
    {
        var re = /\S+@\S+\.\S+/;
        return re.test(email);
    }


var _tokens = $('input[name=_token]').val();


    $('#coupons_datatable').DataTable();








	});
</script>




@endsection