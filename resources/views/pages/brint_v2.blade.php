@extends('layouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Brint</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">v2</li>
					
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





<ul class="nav nav-pills bg-nav-pills nav-justified mb-3">
  <li class="nav-item">
    <a href="#home1" data-bs-toggle="tab" aria-expanded="false" class="nav-link rounded-0 active">
      <i class="mdi mdi-home-variant d-md-none d-block"></i>
      <span class="d-none d-md-block">Setup & Info</span>
    </a>
  </li>
  <li class="nav-item">
    <a href="#profile1" data-bs-toggle="tab" aria-expanded="true" class="nav-link rounded-0">
      <i class="mdi mdi-account-circle d-md-none d-block"></i>
      <span class="d-none d-md-block">Documents</span>
    </a>
  </li>
  <li class="nav-item">
    <a href="#settings1" data-bs-toggle="tab" aria-expanded="false" class="nav-link rounded-0">
      <i class="mdi mdi-settings-outline d-md-none d-block"></i>
      <span class="d-none d-md-block">Vidoes</span>
    </a>
  </li>

  <li class="nav-item">
    <a href="#chat1" data-bs-toggle="tab" aria-expanded="false" class="nav-link rounded-0">
      <i class="mdi mdi-chat-outline d-md-none d-block"></i>
      <span class="d-none d-md-block">Chat</span>
    </a>
  </li>
</ul>

<div class="tab-content px-20">
  <div class="tab-pane  show active" id="home1">
    <p>...</p>
  </div>
  <div class="tab-pane" id="profile1">
    <p>...</p>
  </div>
  <div class="tab-pane" id="settings1">
    <p>...</p>
  </div>
  <div class="tab-pane" id="chat1">
    <p>...</p>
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

$('#orders_datatable').DataTable();







	});
</script>



@include('Inc.brint')
@endsection