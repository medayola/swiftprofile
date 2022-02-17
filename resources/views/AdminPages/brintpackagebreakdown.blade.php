@extends('AdminLayouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">{{$package->p_name}}</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">Breakdown</li>
					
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
              



  <a href="/admin/csv/brint/package/breakdown/{{$package->package_id}}" class="btn btn-primary btn-sm">Export Data</a>
<div class="table-responsive">
  

  <table class="table table-centered table-nowrap table-hover table-stripped" id="orders_datatable">
    <thead>
                                                    <tr>
                                                      <th>#</th>
                                                        <th>User Name</th>
                                                     
                                                      <th>Email</th>
                                                      <th>Cohort</th>
                                                      
                                                      
                                                    </tr>
                                                </thead>
                                                <tfoot>
                                                     <th>#</th>
                                                        <th>User Name</th>
                                                     
                                                      <th>Email</th>
                                                      <th>Cohort</th>
                                                      
                                                </tfoot>
                                                
                                                <tbody>
                                                  <?php $no = 1;?>
                                                  @foreach($brints as $brint)

                                                  <tr>
                                                    <td>{{$no}}</td>
                                                    <td>{{$brint->name}} - {{$brint->country_name}}</td>
                                                    <td>{{$brint->email}}</td>
                                                    <td>@if($brint->usercohort == null)
                                                      <i>No Setup</i>
                                                    @else
                                                    {{$brint->usercohort->batch_name}}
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