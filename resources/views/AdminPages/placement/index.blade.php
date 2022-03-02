@extends('AdminLayouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Placement</h4>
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
            <!-- <div class="box-header with-border bg-twitter">
              <h4 class="box-title" style="color: #fff;">Record</h4>
            </div> -->
            <div class="box-body">
              



<div class="table-responsive">
  

  <table class="table table-centered table-nowrap table-hover table-stripped" id="orders_datatable">
    <thead>
                                                    <tr style="font-size: 11px;">
                                                      <th>#</th>
                                                        <th>Email</th>
                                                     
                                                      <th>firstName</th>
                                                      
                                                      <th>secondName</th>
                                                      <th>schoolName</th>
                                                      <th>Course</th>
                                                      <th>cv</th>
                                                      <th>Status</th>
                                                      <th>Created At</th>
                                                      
                                                    </tr>
                                                </thead>
                                                <tfoot>
                                                  <tr style="font-size: 11px;">
                                                     <th>#</th>
                                                        <th>Email</th>
                                                     
                                                      <th>firstName</th>
                                                      
                                                      <th>secondName</th>
                                                      <th>schoolName</th>
                                                      <th>Course</th>
                                                      <th>cv</th>
                                                      <th>Status</th>
                                                      <th>Created At</th>
                                                    </tr>
                                                </tfoot>
                                                
                                                <tbody>
                                                  <?php $no = 1;?>
                                                  @foreach($placements as $pla)

                                                  <tr style="font-size: 12px;">
                                                    <td>{{$no}}</td>
                                                    <td>{{$pla->email}}</td>
                                                      <td>{{$pla->first_name}}</td>
                                                      <td>{{$pla->second_name}}</td>
                                                      <td>{{$pla->school_name}}</td>
                                                      <td>{{$pla->course}}</td>
                                                      <td><a href="{{$pla->cv}}" class="btn btn-primary btn-sm btn-icon" target="_blank"><i class="fa fa-eye"></i></a></td>
                                                      <td> @if($pla->placement_status == 'pending') <span class="badge badge-warning">Pending</span>@else @endif </td>
                                                      <td>{{$pla->created_at}}</td>
                                                     
                                                  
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
<!--   <script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.11.4/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>

      <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script> -->
 

<script type="text/javascript">
	
	$(document).ready(function(){

var _tokens = $('input[name=_token]').val();

$('#orders_datatable').DataTable();

// $('#click').click(function(){
//   Export();
// });







	});
</script>




@endsection