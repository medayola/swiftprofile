@extends('layouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Package</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">Start</li>
					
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
              <h4 class="box-title" style="color: #fff;">Breakdown</h4>
            </div>
            <div class="box-body bg-twitter">
              




<div class="table-responsive">
  <table class="table table-centered table-nowrap table-hover table-stripped" id="orders_datatable">
    <thead>
                                                    <tr>
                                                      <th>#</th>
                                                        <th>Category</th>
                                                     
                                                      <th>Amount</th>
                                                      <th>Selected</th>
                                                      
                                                      <th>Action</th>
                                                        
                                                    </tr>
                                                </thead>
                                                <tfoot>
                                                     <th>#</th>
                                                         <th>Category</th>
                                                     
                                                      <th>Amount</th>
                                                      <th>Selected</th>
                                                      
                                                      <th>Action</th>
                                                </tfoot>
                                                
                                                <tbody>
                                                  <?php $no = 1;?>
                                                  @foreach($categories as $cat)

                                                  <tr>
                                                    <td>{{$no}}</td>
                                                    <td>{{$cat->category_name}}</td>
                                                  
                                                    <td>{{$symbol}}{{number_format($cat->amount)}}</td>
                                                    <td>{{$cat->selected}}</td>
                                                    <td>
                                                       @if($cat->category_id == 2) 
                <a href="/user/cv/{{$cat->category_id}}/{{$cat->detail_order_id}}" class="btn btn-primary btn-sm">Open Cv</a>
                @elseif($cat->category_id == 1)
                 <a href="/user/brint/v1/{{$cat->category_id}}/{{$cat->detail_order_id}}" class="btn btn-primary btn-sm">Open Brint</a>
                @else
                <a href="javascript:void(0);" class="btn btn-primary btn-sm">Open</a>
                @endif
                                                    </td>
                                                  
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

$('#orders_datatable').DataTable();












	});
</script>




@endsection