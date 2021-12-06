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
								<li class="breadcrumb-item" aria-current="page">{{$package->p_name}}</li>
					
							</ol>
						</nav>
					</div>
				</div>
				
			</div>
		</div>


<input type="hidden" name="code" id="code" value="{{$code}}">
<input type="hidden" name="rate" id="rate" value="{{$rate}}">
<input type="hidden" name="symbol" id="symbol" value="{{$symbol}}">




    <!-- Main content -->
    <section class="content">
      <div class="row">
          <div class="col-md-8">
            @if($overview->file_type == 'image')
              <img src="{{asset('images/product_images/'.$overview->file_name)}}">
            @else

            @endif


        <nav>
  <div class="nav nav-tabs" id="nav-tab" role="tablist">
    <button class="nav-link active" id="nav-home-tab" data-bs-toggle="tab" data-bs-target="#nav-home" type="button" role="tab" aria-controls="nav-home" aria-selected="true">Course Overview</button>
    <button class="nav-link" id="nav-profile-tab" data-bs-toggle="tab" data-bs-target="#nav-profile" type="button" role="tab" aria-controls="nav-profile" aria-selected="false">Format</button>
    <button class="nav-link" id="nav-contact-tab" data-bs-toggle="tab" data-bs-target="#nav-contact" type="button" role="tab" aria-controls="nav-contact" aria-selected="false">Course Outline</button>

    <button class="nav-link" id="nav-payment-tab" data-bs-toggle="tab" data-bs-target="#nav-payment" type="button" role="tab" aria-controls="nav-payment" aria-selected="false">Fees & Payments</button>
    <button class="nav-link" id="nav-outcome-tab" data-bs-toggle="tab" data-bs-target="#nav-outcome" type="button" role="tab" aria-controls="nav-outcome" aria-selected="false">Learning Outcomes</button>


  </div>
</nav>
<div class="tab-content" id="nav-tabContent">
  <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">{!! $overview->course_overview !!}</div>
  <div class="tab-pane fade" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab">{!! $overview->format !!}</div>
  <div class="tab-pane fade" id="nav-contact" role="tabpanel" aria-labelledby="nav-contact-tab">{!! $overview->course_outline !!}</div>


  <div class="tab-pane fade" id="nav-payment" role="tabpanel" aria-labelledby="nav-payment-tab">{!! $overview->fee_and_payment !!}</div>
  <div class="tab-pane fade" id="nav-outcome" role="tabpanel" aria-labelledby="nav-outcome-tab">{!! $overview->learning_outcome !!}</div>


</div>    






          </div>
          <div class="col-md-4">
            <div>
              <h5>Title</h5>
              <p>{{$package->p_name}}</p>
            </div>
            <div>
              <h5>Location (Online)</h5>
            </div>
            <div>
              <h5>Duration</h5>
              <p>(12 weeks online classes), 100 hours of external knowledge sharing, uncapped collaborative hours with program manager during the course.</p>
            </div>


@if(count($calenders) > 0)
<div style="margin: 0px!important;">
<h6>UPCOMING TRAININGS</h6>
<hr style="border-top: 2px solid red;" />
<h5><b>UPCOMING EVENTS</b></h5>
</div>
  <ul class="list-unstyled">

    @foreach($calenders as $cal)
  <li class="media">
     <div class="card border-primary text-center date">
      <div class="card-heading month">
          <span class="card-title strong">
               {{strtoupper(date('M',strtotime($cal->starting_date)))}}
           </span>
            </div>
            <div class="card-body day text-danger">
              {{strtoupper(date('d',strtotime($cal->starting_date)))}}
            </div>
        </div>
    <div class="media-body">
      <h5 class="mt-0 mb-1">{{$cal->p_name}}</h5>
      <i class="fa fa-hourglass-start"></i> Start Date: {{date('d M, Y',strtotime($cal->starting_date))}} <br/>
        <p><b>Classes:</b></p>
            @foreach($cal->times as $time)
  
       <tr>
         <td><i class="fa fa-clock"></i> {{$time->day_name}}, {{date('h:i A',strtotime($time->starting_time))}} - {{date('h:i A',strtotime($time->ending_time))}}<br/></td>
       </tr>
        @endforeach
    </div>
  </li>
  @endforeach
 
</ul>
@else

@endif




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

    function validateEmail(email) 
    {
        var re = /\S+@\S+\.\S+/;
        return re.test(email);
    }


    var code = $('#code').val();
    var rate = $('#rate').val();
    var symbol = $('#symbol').val();


var _tokens = $('input[name=_token]').val();











	});
</script>



@include('MainInc.testify')
@endsection