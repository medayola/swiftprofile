@extends('AdminLayouts.app')
@section('content')
 <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">{{$prep->title}}</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i> InterviewPrep Views</a></li>
								<li class="breadcrumb-item" aria-current="page">{{$prep->package->p_name}}</li>
					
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
  

  <table class="table table-centered table-nowrap table-hover table-stripped" id="videos_datatable">
    <thead>
                                                    <tr style="font-size: 11px;">
                                                      <th>#</th>
                                                        <th>Student Details</th>
                                                     
                                                      
                                                      <th>Cohort</th>
                                                     
                                                     
                                                      <th>CreatedAT</th>
                                                      
                                                    </tr>
                                                </thead>
                                                <tfoot>
                                                  <tr style="font-size: 11px;">
                                                     <th>#</th>
                                                        <th>Student Details</th>
                                                     
                                                      
                                                      <th>Cohort</th>
                                                     
                                                     
                                                      <th>CreatedAT</th>
                                                    </tr>
                                                </tfoot>
                                                
                                                <tbody>
                                                 
                                                 <?php $no = 1;?>
                                                  @foreach($views as $view)

                                                  <tr style="font-size: 12px;">
                                                    <td>{{$no}}</td>
                                                      <td>{{$view->user->name}} - {{$view->user->email}}</td>
                                                    		
                                                   <td>{{$view->cohort->batch_name}}</td> 	
                                                   <td>{{$view->created_at}}</td>	
                                                  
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

$('#videos_datatable').DataTable();


	});
</script>
@endsection	


