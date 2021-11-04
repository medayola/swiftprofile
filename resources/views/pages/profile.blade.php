@extends('layouts.app')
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
              <img src="../../../images/avatar/avatar-13.png" class="bg-light w-100 h-100 rounded-circle avatar-lg img-thumbnail" alt="profile-image">

              <h4 class="mb-0 mt-2">{{auth()->user()->name}}</h4>
              <p class="text-muted fs-14">{{auth()->user()->email}}</p>


              <p class="">wallet: £{{number_format(auth()->user()->wallet,2)}}</p>
              
              <div class="text-start mt-3">
               <!--  <p class="header-title mb-2"><strong>About Me :</strong></p> -->
              <!--   <p class="text-muted  mb-3">
                  Hi I'm Johnathn Deo,has been the industry's standard dummy text ever since the
                  1500s, when an unknown printer took a galley of type.
                </p> -->
                <p class="text-muted mb-2 "><strong class="text-dark">Full Name :</strong> <span class="ms-2">{{auth()->user()->name}}</span></p>

                <p class="text-muted mb-2 "><strong class="text-dark">Mobile :</strong><span class="ms-2">{{auth()->user()->phone_no}}</span></p>

                <p class="text-muted mb-2 "><strong class="text-dark">Email :</strong> <span class="ms-2 ">{{auth()->user()->email}}</span></p>

                <p class="text-muted mb-2 "><strong class="text-dark">Location :</strong> <span class="ms-2">{{auth()->user()->country_name}}</span></p>

                <p class="text-muted mb-1 "><strong class="text-dark">Referral Code :</strong> <span class="ms-2">{{auth()->user()->referral_link}}</span></p>
              </div>

              <ul class="social-list list-inline mt-3 mb-0">
                <li class="list-inline-item">
                  <a href="{{route('user.packages')}}" class="waves-effect waves-circle btn btn-social-icon btn-circle btn-facebook-light" title="Packages"><i class="fa fa-gear"></i></a>
                </li>
                <li class="list-inline-item">
                  <a href="{{route('user.cart')}}" class="waves-effect waves-circle btn btn-social-icon btn-circle btn-twitter-light" title="Cart"><i class="fa fa-shopping-cart"></i></a>
                </li>
                <li class="list-inline-item">
                  <a href="{{route('user.profilesettings')}}" class="waves-effect waves-circle btn btn-social-icon btn-circle btn-google-light" title="Profile Settings"><i class="fa fa-pencil"></i></a>
                </li>
                <li class="list-inline-item">
                  <a href="{{route('user.passwordreset')}}" class="waves-effect waves-circle btn btn-social-icon btn-circle btn-instagram-light" title="Reset Password"><i class="fa fa-lock"></i></a>
                </li>
              </ul>
            </div> <!-- end card-body -->
          </div> <!-- end card -->

          <!-- Messages-->
         <!--  <div class="card">
            <div class="card-body"> -->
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


             <!--  <h4 class="header-title mb-3">Contact</h4> -->

  <!--             <div>
                <div class="d-flex align-items-center mb-30">
                  <div class="me-15">
                    <img src="../../../images/avatar/avatar-1.png" class="bg-primary-light avatar avatar-lg rounded-circle" alt="">
                  </div>
                  <div class="d-flex flex-column flex-grow-1">
                    <a href="#" class="text-dark hover-primary mb-1 fs-16">Sophia</a>
                    <span class="text-mute fs-12">Project Manager</span>
                  </div>
                  <div>
                    <a href="#" class="btn btn-sm btn-primary-light">Reply</a>
                  </div>
                </div>
                <div class="d-flex align-items-center mb-30">
                  <div class="me-15">
                    <img src="../../../images/avatar/avatar-2.png" class="bg-primary-light avatar avatar-lg rounded-circle" alt="">
                  </div>
                  <div class="d-flex flex-column flex-grow-1">
                    <a href="#" class="text-dark hover-danger mb-1 fs-16">Mason</a>
                    <span class="text-mute fs-12">Art Director</span>
                  </div>
                  <div>
                    <a href="#" class="btn btn-sm btn-primary-light">Reply</a>
                  </div>
                </div>
                <div class="d-flex align-items-center mb-30">
                  <div class="me-15">
                    <img src="../../../images/avatar/avatar-3.png" class="bg-primary-light avatar avatar-lg rounded-circle" alt="">
                  </div>
                  <div class="d-flex flex-column flex-grow-1">
                    <a href="#" class="text-dark hover-success mb-1 fs-16">Emily</a>
                    <span class="text-mute fs-12">Sales Manager</span>
                  </div>
                  <div>
                    <a href="#" class="btn btn-sm btn-primary-light">Reply</a>
                  </div>
                </div>
                <div class="d-flex align-items-center mb-30">
                  <div class="me-15">
                    <img src="../../../images/avatar/avatar-4.png" class="bg-primary-light avatar avatar-lg rounded-circle" alt="">
                  </div>
                  <div class="d-flex flex-column flex-grow-1">
                    <a href="#" class="text-dark hover-info mb-1 fs-16">Daniel</a>
                    <span class="text-mute fs-12">Creative Head</span>
                  </div>
                  <div>
                    <a href="#" class="btn btn-sm btn-primary-light">Reply</a>
                  </div>
                </div>
                <div class="d-flex align-items-center">
                  <div class="me-15">
                    <img src="../../../images/avatar/avatar-5.png" class="bg-primary-light avatar avatar-lg rounded-circle" alt="">
                  </div>
                  <div class="d-flex flex-column flex-grow-1">
                    <a href="#" class="text-dark hover-warning mb-1 fs-16">Natalie</a>
                    <span class="text-mute fs-12">QA Managers</span>
                  </div>
                  <div>
                    <a href="#" class="btn btn-sm btn-primary-light">Reply</a>
                  </div>
                </div>
              </div> -->
          <!--   </div> --> <!-- end card-body-->
          <!-- </div>  --><!-- end card-->

        </div> <!-- end col-->

        <div class="col-xl-8 col-lg-7">
          <div class="card bg-twitter">
            <div class="card-body">

              <div class="card">
            <div class="card-body">

              <ul class="nav nav-pills bg-nav-pills nav-justified mb-3">
                <li class="nav-item">
                  <a href="#aboutme" data-bs-toggle="tab" aria-expanded="false" class="nav-link rounded-0 active">
                    Coupon Record
                  </a>
                </li>
                <li class="nav-item">
                  <a href="#timelinest" data-bs-toggle="tab" aria-expanded="true" class="nav-link rounded-0">
                    Referral Bonus
                  </a>
                </li>
                <li class="nav-item">
                  <a href="#settings" data-bs-toggle="tab" aria-expanded="false" class="nav-link rounded-0">
                    Coming soon...
                  </a>
                </li>
              </ul>
            </div>
          </div>



              <div class="tab-content">
                <div class="tab-pane show active" id="aboutme">

                  <h5 class="text-uppercase" style="color: #fff; font-weight: 500;"><i class="mdi mdi-briefcase me-1"></i>
                    Coupon Record</h5>

                       <div class="card">
            <div class="card-body">

                    <div class="table-responsive">
  <table class="table table-centered table-nowrap table-hover table-stripped" id="coupons_datatable">
    <thead>
                                                    <tr>
                                                      <th>#</th>
                                                        <th>Coupon ID</th>
                                                      <th>%</th>
                                                      <th>Order ID</th>
                                                      <th>Total Amount</th>
                                                      <th>Amount Paid</th>
                                                        <th>At</th>
                                                    </tr>
                                                </thead>
                                                <tfoot>
                                                    <th>#</th>
                                                      <th>Coupon ID</th>
                                                      <th>%</th>
                                                      <th>Order ID</th>
                                                      <th>Total Amount</th>
                                                      <th>Amount Paid</th>
                                                        <th>At</th>
                                                </tfoot>
                                                
                                                <tbody>
                                                  <?php $no = 1;?>
                                                  @foreach($coupon as $coup)

                                                  <tr>

                                                    <td>{{$no}}</td>
                                                    <td>{{$coup->code}}</td>
                                                   
                                                    <td>{{$coup->percentage}}</td>
                                                    <td>{{$coup->order_unique_id}}</td>
                                                    <td>£{{number_format($coup->total_amount + $coup->charges)}}</td>
                                                    <td>£{{number_format($coup->amount_paid)}}</td>
                                                    <td>{{date('Y-M-d', strtotime($coup->time_created))}}</td>
                                                    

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

                    <div class="table-responsive">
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
                                                  @foreach($referral as $ref)

                                                  <tr>

                                                    <td>{{$no}}</td>
                                                    <td>{{$ref->name}}</td>
                                                   
                                                    <td>{{$ref->percentage}}</td>
                                                    
                                                    <td>£{{number_format($ref->amount)}}</td>
                                                    <td>{{date('Y-M-d', strtotime($ref->time_created))}}</td>
                                                    

                                                  </tr>

                                                  <?php $no++;?>
                                                  @endforeach
                                    
                                                </tbody>

                                            </table>
                                        </div>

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







	});
</script>




@endsection