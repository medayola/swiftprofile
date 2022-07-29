@extends('AdminLayouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Dashboard</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">Home</li>
								<li class="breadcrumb-item active" aria-current="page">Dashboard</li>
							</ol>
						</nav>
					</div>
				</div>
				
			</div>
		</div>

		<!-- Main content -->
		<section class="content">
		 <div class="row">
 		
			  
			<div class="col-xl-3">
				<a href="/admin/package/view" class="box bg-hover-primary-light">
					<div class="box-body">
						<span class="text-primary icon-Layout-arrange fs-40" style="color: #0828B9 !important;"><span class="path1"></span><span class="path2"></span></span>
						<div class="text-info fw-600 fs-18 mb-2 mt-5" style="color: #000 !important;">Packages</div>
						<div class="text-mute fs-13" style="color: #000 !important;">View all packages</div>
					</div>
				</a>
		    </div>

		    <div class="col-xl-3">
				<a href="/admin/category/view" class="box bg-hover-primary-light">
					<div class="box-body">
						<span class="text-primary icon-Sale1 fs-40" style="color: #0828B9 !important;"><span class="path1"></span><span class="path2"></span></span>
						<div class="fw-600 fs-18 mb-2 mt-5" style="color: #000 !important;">Categories</div>
						<div class="text-fade fs-13" style="color: #000 !important;"> <span style="color: #000 !important;">View all packages</span></div>
					</div>
				</a>
		    </div>
			  
			<div class="col-xl-3">
				<a href="/admin/ads/view" class="box bg-hover-primary-light">
					<div class="box-body">
						<span class="text-primary icon-Route fs-40" style="color: #0828B9 !important;"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></span>
						<div class="text-warning fw-600 fs-18 mb-2 mt-5" style="color: #000 !important;">Advert</div>
						<div class="text-mute fs-13" style="color: #000 !important;">View all Ads</div>
					</div>
				</a>
		    </div>

		    <div class="col-xl-3">
				<a href="/admin/task/mytask" class="box bg-hover-primary-light">
					<div class="box-body">
						<span class="text-primary icon-Scale fs-40" style="color: #0828B9 !important;"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></span>
						<div class="text-warning fw-600 fs-18 mb-2 mt-5" style="color: #000 !important;">My Task</div>
						<div class="text-mute fs-13" style="color: #000 !important;">View all your tasks</div>
					</div>
				</a>
		    </div>
 </div>














			<div class="row">
			<div class="col-12">
				<div class="box">
				  <div class="row g-0 py-2">

					<div class="col-12 col-lg-3">
					  <div class="box-body be-1 border-light">
						<div class="flexbox mb-1">
						  <span>
							  <span class="icon-User fs-40"><span class="path1"></span><span class="path2"></span></span><br>
							<a href="/admin/user">Users</a>
						  </span>
						  <span class="text-primary fs-20"><a href="/admin/user">{{number_format($users)}}</a></span>
						</div>
						<div class="progress progress-xxs mt-10 mb-0">
						  <div class="progress-bar" role="progressbar" style="width: <?php echo $users;?>%; height: 4px;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
						</div>
					  </div>
					</div>


					<div class="col-12 col-lg-3 hidden-down">
					  <div class="box-body be-1 border-light">
						<div class="flexbox mb-1">
						  <span>
							  <span class="icon-User-folder fs-40"><span class="path1"></span><span class="path2"></span></span><br>
							<a href="/admin/consultation/consulted">Consulted</a> 
						  </span>
						  <span class="text-info fs-20"> <a href="/admin/consultation/consulted"> {{number_format($consulted)}}</a></span>
						</div>
						<div class="progress progress-xxs mt-10 mb-0">
						  <div class="progress-bar bg-info" role="progressbar" style="width: <?php echo $consulted;?>%; height: 4px;" aria-valuenow="10" aria-valuemin="0" aria-valuemax="100"></div>
						</div>
					  </div>
					</div>


					<div class="col-12 col-lg-3 d-none d-lg-block">
					  <div class="box-body be-1 border-light">
						<div class="flexbox mb-1">
						  <span>
							  <span class="icon-Add-user fs-40"><span class="path1"></span><span class="path2"></span><span class="path3"></span></span><br>
							<a href="/admin/consultation/viewconsultation">Consultation</a>
						  </span>
						  <span class="text-warning fs-20"><a href="/admin/consultation/viewconsultation">{{number_format($consultation)}}</a></span>
						</div>
						<div class="progress progress-xxs mt-10 mb-0">
						  <div class="progress-bar bg-warning" role="progressbar" style="width: <?php echo $consultation;?>%; height: 4px;" aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"></div>
						</div>
					  </div>
					</div>


					<div class="col-12 col-lg-3 d-none d-lg-block">
					  <div class="box-body">
						<div class="flexbox mb-1">
						  <span>
							  <span class="icon-Book fs-40"><span class="path1"></span><span class="path2"></span></span><br>
							<a href="/admin/packages/record">Record</a> 
						  </span>
						  <span class="text-danger fs-20"><a href="/admin/packages/record">{{number_format($orders)}}</a></span>
						</div>
						<div class="progress progress-xxs mt-10 mb-0">
						  <div class="progress-bar bg-danger" role="progressbar" style="width: <?php echo $orders;?>%; height: 4px;" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100"></div>
						</div>
					  </div>
					</div>


				  </div>
				</div>
			</div>
			<!-- /.col -->

		  </div>
		  <!-- /.row -->







<div class="row">
			<div class="col-xl-3 col-12">
				@foreach($cat_one as $one)
				<div class="box box-body">
				  <h6 class="text-uppercase"><a href="/admin/brint/allpackages">{{$one->category_name}}</a></h6>
				  <div class="flexbox mt-2">
					<span class="icon-Folder1 text-success fs-40"></span>
					<span class="fs-30 text-fade"><a href="/admin/brint/allpackages">{{number_format(count($one->cat_details))}}</a></span>
				  </div>
				</div>
				@endforeach
			</div>
			<!-- /.col -->

			<div class="col-xl-3 col-12">
				@foreach($cat_two as $two)
				<div class="box box-body bg-hover-primary-light">
				  <h6 class="text-uppercase"><a href="/admin/resume/controller/index">{{$two->category_name}}</a></h6>
				  <div class="flexbox mt-2">
					<span class="fs-30"><a href="/admin/resume/controller/index">{{number_format(count($two->cat_details))}}</a></span>
					<span class="icon-Book-open fs-40 text-primary"><span class="path1"></span><span class="path2"></span></span>
				  </div>
				</div>
				@endforeach
			</div>
			<!-- /.col -->
			<div class="col-xl-3 col-12">
				@foreach($cat_three as $three)
				<div class="box box-body bg-hover-info-light">
				  <h6 class="text-uppercase"><a href="#">{{$three->category_name}}</a></h6>
				  <div class="flexbox mt-2">
					<span class="icon-Box fs-40"><span class="path1"></span><span class="path2"></span></span>
					<span class="fs-30 text-white-70"><a href="#">{{number_format(count($three->cat_details))}}</a></span>
				  </div>
				</div>
				@endforeach
			</div>
			<!-- /.col -->

			<!-- /.col -->
			<div class="col-xl-3 col-12">
				@foreach($cat_four as $four)
				<div class="box box-body bg-hover-primary-light">
				  <h6 class="text-uppercase"><a href="#">{{$four->category_name}}</a></h6>
				  <div class="flexbox mt-2">
					<span class="icon-Group-chat fs-40 text-info"><span class="path1"></span><span class="path2"></span></span>
					<span class="fs-30 text-white-70"><a href="#">{{number_format(count($four->cat_details))}}</a></span>
				  </div>
				</div>
				@endforeach
			</div>
			<!-- /.col -->
		  </div>
		  <!-- /.row -->		










<div class="row">
			<div class="col-xl-3 col-12">
				<div class="box box-body">
				  <h6>
					<span class="text-uppercase">PLACEMENT</span>
					<span class="float-end"><a class="btn btn-xs btn-primary-light" href="/admin/placement/index">View</a></span>
				  </h6>
				  <br>
				  <p class="fs-26">{{number_format($placement)}}</p>

				  <div class="progress progress-xxs mt-0 mb-10">
					<div class="progress-bar bg-danger" role="progressbar" style="width: <?php echo $placement;?>%; height: 4px;" aria-valuenow="35" aria-valuemin="0" aria-valuemax="100"></div>
				  </div>
				 
				</div>
			</div>
			<!-- /.col -->

			<div class="col-xl-3 col-12">
				<div class="box box-body">
				  <h6>
					<span class="text-uppercase">COHORTS</span>
					<span class="float-end"><a class="btn btn-xs btn-primary-light" href="/admin/cohort/controller/index">View</a></span>
				  </h6>
				  <br>
				  <p class="fs-26">{{number_format($cohort)}}</p>

				  <div class="progress progress-xxs mt-0 mb-10">
					<div class="progress-bar bg-purple" role="progressbar" style="width: <?php echo $cohort;?>%; height: 4px;" aria-valuenow="35" aria-valuemin="0" aria-valuemax="100"></div>
				  </div>
				
				</div>
			</div>
			<!-- /.col -->
			<div class="col-xl-3 col-12">
				<div class="box box-body">
				  <h6>
					<span class="text-uppercase">CERT. AND BADGES</span>
					<span class="float-end"><a class="btn btn-xs btn-primary-light" href="/admin/badge/index">View</a></span>
				  </h6>
				  <br>
				  <p class="fs-26">{{number_format($badge)}}</p>

				  <div class="progress progress-xxs mt-0 mb-10">
					<div class="progress-bar bg-info" role="progressbar" style="width: <?php echo $badge;?>%; height: 4px;" aria-valuenow="35" aria-valuemin="0" aria-valuemax="100"></div>
				  </div>
				
				</div>
			</div>
			<!-- /.col -->


					<!-- /.col -->
			<div class="col-xl-3 col-12">
				<div class="box box-body">
				  <h6>
					<span class="text-uppercase">NO ORDER USERS</span>
					<span class="float-end"><a class="btn btn-xs btn-primary-light" href="/admin/noOrderRecordUsers">View</a></span>
				  </h6>
				  <br>
				  <p class="fs-26">{{number_format($no_order_record_users)}}</p>

				  <div class="progress progress-xxs mt-0 mb-10">
					<div class="progress-bar bg-info" role="progressbar" style="width: <?php echo $no_order_record_users;?>%; height: 4px;" aria-valuenow="35" aria-valuemin="0" aria-valuemax="100"></div>
				  </div>
				
				</div>
			</div>
			<!-- /.col -->


			</div>








		</section>
		<!-- /.content -->
	  
	  </div>
  </div>
  <!-- /.content-wrapper -->



@endsection