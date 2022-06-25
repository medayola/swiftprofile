@extends('FacilitatorLayouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Profile</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">Profile</li>
					
							</ol>
						</nav>
					</div>
				</div>
				
			</div>
		</div>










    

    <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xl-4 col-lg-5">
          <div class="card text-center">
            <div class="card-body">
              <img src="../../../images/avatar/{{auth()->guard('facilitator')->user()->avatar}}" class="bg-light w-100 h-100 rounded-circle avatar-lg img-thumbnail" alt="profile-image">

              <h4 class="mb-0 mt-2">{{auth()->guard('facilitator')->user()->name}}</h4>
              <p class="text-muted fs-14">{{auth()->guard('facilitator')->user()->job_title}}</p>


         
              <div class="text-start mt-3">
               <!--  <p class="header-title mb-2"><strong>About Me :</strong></p> -->
              <!--   <p class="text-muted  mb-3">
                  Hi I'm Johnathn Deo,has been the industry's standard dummy text ever since the
                  1500s, when an unknown printer took a galley of type.
                </p> -->
                <p class="text-muted mb-2 "><strong class="text-dark">Full Name :</strong> <span class="ms-2">{{auth()->guard('facilitator')->user()->name}}</span></p>

                <p class="text-muted mb-2 "><strong class="text-dark">Mobile :</strong><span class="ms-2">{{auth()->guard('facilitator')->user()->phone_no}}</span></p>

                <p class="text-muted mb-2 "><strong class="text-dark">Email :</strong> <span class="ms-2 ">{{auth()->guard('facilitator')->user()->email}}</span></p>

                <p class="text-muted mb-2 "><strong class="text-dark">Currency :</strong> <span class="ms-2">{{auth()->guard('facilitator')->user()->currency}}</span></p>

                <p class="text-muted mb-1 "><strong class="text-dark">Job Title :</strong> <span class="ms-2">{{auth()->guard('facilitator')->user()->job_title}}</span></p>
                <p class="text-muted mb-1 "><strong class="text-dark">Contract :</strong> <span class="ms-2">@if(auth()->guard('facilitator')->user()->contract != '') <a href="{{auth()->guard('facilitator')->user()->contract}}" target="_blank" class="btn btn-success btn-sm btn-icon"><i class="fa fa-eye"></i></a> @else <i>No Contract</i> @endif</span></p>
              </div>

              <ul class="social-list list-inline mt-3 mb-0">
                <li class="list-inline-item">
                  <a href="{{route('facilitator.cohort.video.categories')}}" class="waves-effect waves-circle btn btn-social-icon btn-circle btn-facebook-light" title="Cohorts"><i class="fa fa-file"></i></a>
                </li>
                <li class="list-inline-item">
                  <a href="{{route('facilitator.packages')}}" class="waves-effect waves-circle btn btn-social-icon btn-circle btn-twitter-light" title="Videos"><i class="fa fa-film"></i></a>
                </li>
                <li class="list-inline-item">
                  <a href="{{route('facilitator.account.settings')}}" class="waves-effect waves-circle btn btn-social-icon btn-circle btn-google-light" title="Profile Settings"><i class="fa fa-pencil"></i></a>
                </li>
                <li class="list-inline-item">
                  <a href="{{route('facilitator.account.passwordsettings')}}" class="waves-effect waves-circle btn btn-social-icon btn-circle btn-instagram-light" title="Reset Password"><i class="fa fa-lock"></i></a>
                </li>
              </ul>
            </div> <!-- end card-body -->
          </div> <!-- end card -->

          <!-- Messages-->
          <div class="card">
            <div class="card-body">
        <!--       <div class="dropdown float-end">
                <a href="#" class="dropdown-toggle no-caret" data-bs-toggle="dropdown" aria-expanded="false">
                  <i class="mdi mdi-dots-vertical"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-end"> -->
                  <!-- item-->
                 <!--  <a href="javascript:void(0);" class="dropdown-item">Settings</a> -->
                  <!-- item-->
                 <!--  <a href="javascript:void(0);" class="dropdown-item">Action</a>
                </div>
              </div> -->


              <h4 class="header-title mb-3 text-center"><button class="btn btn-danger btn-sm" id="hide_avatar">hide</button> <button class="btn btn-success btn-sm" id="show_avatar" style="display: none;">show</button> Avatars</h4>

              <div id="avatars">
                <div class="row">
                  @foreach($icons as $icon)
         <div class="col-md-3 col-sm-3"><img src="{{asset('images/avatar/'.$icon->icon_name) }}" alt="{{$icon->icon_name}}" class="rounded bg-danger-light w-150" width="100">
          <button class="btn btn-primary btn-sm" id="use_this" data-icon="{{$icon->icon_name}}">use</button>
         </div> 

        
         @endforeach


         </div>




              </div> 
            </div> 
          </div>  

        </div> 

        <div class="col-xl-8 col-lg-7">
          <div class="card bg-twitter">
            <div class="card-body">

              <div class="card">
            <div class="card-body">

              <ul class="nav nav-pills bg-nav-pills nav-justified mb-3">
                <li class="nav-item">
                  <a href="#aboutme" data-bs-toggle="tab" aria-expanded="false" class="nav-link rounded-0 active">
                    Transaction History
                  </a>
                </li>
          <!--       <li class="nav-item">
                  <a href="#timelinest" data-bs-toggle="tab" aria-expanded="true" class="nav-link rounded-0">
                    Coming soon...
                  </a>
                </li>
                <li class="nav-item">
                  <a href="#settings" data-bs-toggle="tab" aria-expanded="false" class="nav-link rounded-0">
                    Coming soon...
                  </a>
                </li> -->
              </ul>
            </div>
          </div>



              <div class="tab-content">
                <div class="tab-pane show active" id="aboutme">

                  <h5 class="text-uppercase" style="color: #fff; font-weight: 500;"><i class="mdi mdi-briefcase me-1"></i>
                    Transaction Record</h5>

                       <div class="card">
            <div class="card-body">

                    <div class="table-responsive">
  <table class="table table-centered table-nowrap table-hover table-stripped" id="coupons_datatable">
        <thead>
            <tr style="font-size: 10px;">
              <th>#</th>
                                                 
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
                                        
                                        <td>{{$payment->cohort->batch_name}}</td>
                                        <td>{{$payment->assigned_cohort->currency}}{{number_format($payment->amount)}}</td>
                                        <td>{{$payment->ref_id}}</td>
                                        <td>{{$payment->status}}</td>
                                      
                                        <td>{{date('Y-m-d',strtotime($payment->created_at))}}</td>
                                      </tr>

                                      <?php $no++;?>
                                      @endforeach                     
                                    
                                                </tbody>

                                            </table>
                                        </div>

                                  </div>
                                </div>



                </div> <!-- end tab-pane -->
                <!-- end about me section content -->

                <div class="tab-pane" id="timelinest">

                  
                 <h5 class="text-uppercase" style="color: #fff; font-weight: 500;"><i class="mdi mdi-briefcase me-1"></i>
                    Referral Bonus</h5>

                       <div class="card">
            <div class="card-body">

   <!--                  <div class="table-responsive">
  <table class="table table-centered table-nowrap table-hover table-stripped" id="referral_datatable">
    <thead>
                                                    <tr>
                                                      <th>#</th>
                                                        <th>User</th>
                                                      <th>%</th>
                                                      <th>Amount</th>
                                                      
                                                        <th>At</th>
                                                    </tr>
                                                </thead>
                                                <tfoot>
                                                    <th>#</th>
                                                     <th>User</th>
                                                      <th>%</th>
                                                      <th>Amount</th>
                                                      
                                                        <th>At</th>
                                                </tfoot>
                                                
                                                <tbody>
                                                  <?php $no = 1;?>
                                                  
                                    
                                                </tbody>

                                            </table>
                                        </div> -->

                                  </div>
                                </div>

                 

                </div>
                <!-- end timeline content-->

                <div class="tab-pane" id="settings">
          



                </div>
                <!-- end settings content-->

              </div> <!-- end tab-content -->
            </div> <!-- end card body -->
          </div> <!-- end card -->
        </div> <!-- end col -->
      </div>
      <!-- end row-->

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
$('#referral_datatable').DataTable();


$('#hide_avatar').click(function(){

  $('#avatars').hide();
  $('#show_avatar').show();
$('#hide_avatar').hide();

});

$('#show_avatar').click(function(){

  $('#avatars').show();
  $('#hide_avatar').show();
$('#show_avatar').hide();
});




$('body').delegate('#use_this', 'click', function(e){

    e.preventDefault();
    var icon = $(this).data('icon');

  


swal({
      title: "Are you sure?",
      text:"",
      icon: "warning",
      buttons: [
        'No, cancel it!',
        'Yes, I am sure!'
      ],
      dangerMode: true,
    }).then(function(isConfirm) {
      if (isConfirm) {

       
        $.ajax({

    headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},    
    url:"{{route('facilitator.account.changeavatar')}}",
    method:"POST",
    data:{icon:icon,_tokens:_tokens},
    success:function(data){

    //console.log(data)
    

    if (data == 'success') {
    swal({
    title: "Success!",
    text: "Activated Successfully",
    icon: "success",
    timer: 3000,
    showConfirmButton: false

  })
     $('.overlays').hide();
     window.location.reload();
    }else{
          swal({
    title: "Opps!",
    text: data,
    icon: "error",
    timer: 3000,
    showConfirmButton: false

  })
 $('.overlays').hide();
    }
    
    
       
    }

})       



      
      } else {
        swal("Cancelled", "No data was sent to database" ,"info");
      }
    })


    //}

});






	});
</script>




@endsection