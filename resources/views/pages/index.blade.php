@extends('layouts.app')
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





@if (Session::has('success'))
                        <div class="alert alert-success text-center">
                            <a href="#" class="close" data-dismiss="alert" aria-label="close">×</a>
                            <p>{{ Session::get('success') }}</p>
                        </div>
                    @endif

 @if(auth()->user()->account_status == 'inactive')

 <div class="alert alert-danger">Your account is still inactive, a verification mail has been sent to you.... Kindly check and verify.</div>

 @else

 @endif



			
			<div class="row">
				<div class="col-12">
						  <div class="col-12">
				<div class="box card-inverse bg-img" style="background-image: url(../../../images/gallery/full/2.jpg); padding-top: 275px">
				  <div class="flexbox align-items-center px-20" data-overlay="4">
					<div class="flexbox align-items-center me-auto">
					  <a href="#">
					  	@if(auth()->user()->icon == '')
					  	<img class="avatar avatar-xl avatar-bordered" src="../../../images/avatar/noimage.jpg" alt="">
					  	@else
					  	<img class="avatar avatar-xl avatar-bordered" src="../../../images/avatar/{{auth()->user()->icon}}" alt="">
					  	@endif
						
					  </a>
					  <div class="ps-10 d-none d-md-block">
						<h5 class="mb-0"><a class="hover-primary text-white" href="#">{{auth()->user()->name}}</a></h5>
						<span>@if(auth()->user()->wallet == '') {{$symbol}}0.00 @else {{$symbol}}{{number_format(auth()->user()->wallet,2)}} @endif {{auth()->user()->country_name}}</span>
					  </div>
					</div>

					<ul class="flexbox flex-justified text-center py-20">
					  <li class="px-10">
						<span class="opacity-60">Referred</span><br>
						<span class="fs-20">{{$referred}}</span>
					  </li>
					  <li class="px-10">
						<span class="opacity-60">Orders</span><br>
						<span class="fs-20">{{$orders}}</span>
					  </li>
					  <li class="ps-10">
						<span class="opacity-60">Coupon</span><br>
						<span class="fs-20">{{$coupon}}</span>
					  </li>
					</ul>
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



@endsection