@extends('FacilitatorLayouts.app')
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
				<a href="{{route('facilitator.packages')}}" class="box bg-hover-primary-light">
					<div class="box-body">
						<span class="text-primary icon-Layout-arrange fs-40" style="color: #0828B9 !important;"><span class="path1"></span><span class="path2"></span></span>
						<div class="text-info fw-600 fs-18 mb-2 mt-5" style="color: #000 !important;">Cohorts</div>
						<div class="text-mute fs-13" style="color: #000 !important;">View all assigned cohorts</div>
					</div>
				</a>
		    </div>

		    <div class="col-xl-3">
				<a href="{{route('facilitator.cohort.video.categories')}}" class="box bg-hover-primary-light">
					<div class="box-body">
						<span class="text-primary icon-Sale fs-40" style="color: #0828B9 !important;"><span class="path1"></span><span class="path2"></span></span>
						<div class="fw-600 fs-18 mb-2 mt-5" style="color: #000 !important;">Videos</div>
						<div class="text-fade fs-13" style="color: #000 !important;"> <span style="color: #000 !important;">View all assigned cohort videos</span></div>
					</div>
				</a>
		    </div>
			  
			<div class="col-xl-3">
				<a href="{{route('facilitator.cohort.transactions')}}" class="box bg-hover-primary-light">
					<div class="box-body">
						<span class="text-primary icon-Wallet fs-40" style="color: #0828B9 !important;"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></span>
						<div class="text-warning fw-600 fs-18 mb-2 mt-5" style="color: #000 !important;">Transaction History</div>
						<div class="text-mute fs-13" style="color: #000 !important;">cohort payment history</div>
					</div>
				</a>
		    </div>

		    <div class="col-xl-3">
				<a href="{{route('facilitator.account.profile')}}" class="box bg-hover-primary-light">
					<div class="box-body">
						<span class="text-primary icon-User fs-40" style="color: #0828B9 !important;"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></span>
						<div class="text-warning fw-600 fs-18 mb-2 mt-5" style="color: #000 !important;">My Profile</div>
						<div class="text-mute fs-13" style="color: #000 !important;">Access your profile from here !</div>
					</div>
				</a>
		    </div>
 </div>






		</section>
		<!-- /.content -->
	  
	  </div>
  </div>
  <!-- /.content-wrapper -->



@endsection