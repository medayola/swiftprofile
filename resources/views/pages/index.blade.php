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
 		
			  
			<div class="col-xl-4">
				<a href="/user/packages" class="box bg-hover-primary-light">
					<div class="box-body">
						<span class="text-primary icon-Layout-arrange fs-40" style="color: #0828B9 !important;"><span class="path1"></span><span class="path2"></span></span>
						<div class="text-info fw-600 fs-18 mb-2 mt-5" style="color: #000 !important;">Packages</div>
						<div class="text-mute fs-13" style="color: #000 !important;">View all packages</div>
					</div>
				</a>
		    </div>

		    <div class="col-xl-4">
				<a href="/user/cart" class="box bg-hover-primary-light">
					<div class="box-body">
						<span class="text-primary icon-Cart1 fs-40" style="color: #0828B9 !important;"><span class="path1"></span><span class="path2"></span></span>
						<div class="fw-600 fs-18 mb-2 mt-5" style="color: #000 !important;">Cart</div>
						<div class="text-fade fs-13" style="color: #000 !important;"> item(s): <span id="total_in_cart" style="color: #0828B9;">0</span> Total: <span id="total_amount_in_cart" style="font-size: 14px; color: #0828B9;">0.00</span></div>
					</div>
				</a>
		    </div>
			  
			<div class="col-xl-4">
				<a href="/user/checkout" class="box bg-hover-primary-light">
					<div class="box-body">
						<span class="text-primary icon-Wallet fs-40" style="color: #0828B9 !important;"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></span>
						<div class="text-warning fw-600 fs-18 mb-2 mt-5" style="color: #000 !important;">Checkout</div>
						<div class="text-mute fs-13" style="color: #000 !important;">Pay with paypal 100%</div>
					</div>
				</a>
		    </div>
 </div>









			
			<!-- <div class="row">
				<div class="col-12">
						  <div class="col-12">
				<div class="box card-inverse bg-img" style="background-image: url(../../../images/gallery/full/slide-2.jpg); padding-top: 275px">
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
			</div> -->






			<div class="row">
			<div class="col-12">
				<div class="box">
				  <div class="row g-0 py-2">

					<div class="col-12 col-lg-3">
					  <div class="box-body be-1 border-light">
						<div class="flexbox mb-1">
						  <span>
							  <span class="icon-Selected-file fs-40"><span class="path1"></span><span class="path2"></span></span><br>
							Orders
						  </span>
						  <span class="text-primary fs-20">01</span>
						</div>
						<div class="progress progress-xxs mt-10 mb-0">
						  <div class="progress-bar" role="progressbar" style="width: 35%; height: 4px;" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"></div>
						</div>
					  </div>
					</div>


					<div class="col-12 col-lg-3 hidden-down">
					  <div class="box-body be-1 border-light">
						<div class="flexbox mb-1">
						  <span>
							  <span class="icon-User fs-40"><span class="path1"></span><span class="path2"></span></span><br>
							Referrals
						  </span>
						  <span class="text-info fs-20">01</span>
						</div>
						<div class="progress progress-xxs mt-10 mb-0">
						  <div class="progress-bar bg-info" role="progressbar" style="width: 55%; height: 4px;" aria-valuenow="10" aria-valuemin="0" aria-valuemax="100"></div>
						</div>
					  </div>
					</div>


					<div class="col-12 col-lg-3 d-none d-lg-block">
					  <div class="box-body be-1 border-light">
						<div class="flexbox mb-1">
						  <span>
							  <span class="icon-Info-circle fs-40"><span class="path1"></span><span class="path2"></span><span class="path3"></span></span><br>
							Available Coupon
						  </span>
						  <span class="text-warning fs-20">01</span>
						</div>
						<div class="progress progress-xxs mt-10 mb-0">
						  <div class="progress-bar bg-warning" role="progressbar" style="width: 65%; height: 4px;" aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"></div>
						</div>
					  </div>
					</div>


					<div class="col-12 col-lg-3 d-none d-lg-block">
					  <div class="box-body">
						<div class="flexbox mb-1">
						  <span>
							  <span class="icon-Wallet fs-40"><span class="path1"></span><span class="path2"></span></span><br>
							Referrals Bonus
						  </span>
						  <span class="text-danger fs-20">{{$symbol}}2,00</span>
						</div>
						<div class="progress progress-xxs mt-10 mb-0">
						  <div class="progress-bar bg-danger" role="progressbar" style="width: 40%; height: 4px;" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100"></div>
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
			  <div class="col-lg-4 col-12">
			  	<div class="box bg-img" style="background-image: url(/images/abstract-1.svg);background-position: right top; background-size: 30% auto;">
					<div class="box-body">
						<a href="#" class="box-title fw-600 hover-primary fs-18">Post-Graduate Placement</a>
						<div class="fw-bold text-primary mt-20 mb-10"><a href="#" class="btn btn-info btn-sm">Apply</a></div>
						<p class="text-fade">
							Gain technical skills through your placement year, and be job ready for UK&I Tech sector.
						</p>
					</div>
				</div>
			  </div>
			  <div class="col-lg-4 col-12">
			  	<div class="box bg-img" style="background-image: url(/images/abstract-2.svg);background-position: right top; background-size: 30% auto;">
					<div class="box-body">
						<a href="#" class="box-title fw-600 hover-primary fs-18">Anuncio</a>
						<div class="fw-bold text-primary mt-20 mb-10">16 Jan 2019</div>
						<p class="text-fade">
							There is no one who loves pain<br> itself, who seeks after...
						</p>
					</div>
				</div>
			  </div>
			  <div class="col-lg-4 col-12">
			  	<div class="box bg-img" style="background-image: url(/images/abstract-3.svg);background-position: right top; background-size: 30% auto;">
					<div class="box-body">
						<a href="#" class="box-title fw-600 hover-primary fs-18">New Release</a>
						<div class="fw-bold text-primary mt-20 mb-10">HTML</div>
						<p class="text-fade">
							There is no one who loves pain<br> itself, who seeks after...
						</p>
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


     function addCommas(nStr){

    nStr +='';
    x = nStr.split('.');
    x1 = x[0];
    x2 = x.length > 1 ? '.' + x[1] : '';
    var rgx = /(\d+)(\d{3})/;
    while(rgx.test(x1)){
      x1 = x1.replace(rgx, '$1' + ',' + '$2');
    }
    return x1 + x2;
  }


var _tokens = $('input[name=_token]').val();

Calculate();
function Calculate(){


   $.ajax({
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},        
        url:"{{route('user.Calculate')}}",
        method:"POST",
        data:{_tokens:_tokens},
        success:function(data){

    //console.log(data);

    $('#total_amount_in_cart').empty();
    $('#total_in_cart').empty();

    $('#total_amount_in_cart').html(data.symbol+''+addCommas(data.total_amount));
    $('#total_in_cart').html(data.total_num);

          }
        
         })

}













	});
</script>


@endsection