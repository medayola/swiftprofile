@extends('AdminLayouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
	  <div class="container-full">
		<!-- Content Header (Page header) -->	  
		<div class="content-header">
			<div class="d-flex align-items-center">
				<div class="me-auto">
					<h4 class="page-title">Categories</h4>
					<div class="d-inline-block align-items-center">
						<nav>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
								<li class="breadcrumb-item" aria-current="page">View</li>
								   @if(auth()->guard('admin')->user()->type == 'Admin')<li class="breadcrumb-item active" aria-current="page"><a href="{{route('admin.category.create')}}">Create</a></li>@endif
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
						<div class="box-header with-border bg-twitter">
						  <h4 class="box-title" style="color: #fff;">Record</h4>
						</div>
						<div class="box-body bg-twitter">
						  




<div class="table-responsive">
  <table class="table table-centered table-nowrap table-hover table-stripped" id="categories_datatable">
    <thead>
                                                    <tr style="background: #fff; color: #000;">
                                                        <th>#</th>
                                                         <th>Category Name</th>
                                                        
                                                       <th>Status</th>
                                                       <th>Action</th>
                                                        <th>Created At</th>
                                                    </tr>
                                                </thead>
                                                <tfoot style="background: #fff; color: #000;">
                                                    <th>#</th>
                                                        <th>Category Name</th>
                                                      <th>Status</th>
                                                      <th>Action</th>
                                                        <th>Created At</th>
                                                </tfoot>
                                                
                                                <tbody>
                                                  <?php $no = 1;?>
                                                  @foreach($category as $cat)

                                                  <tr style="color: #fff;">

                                                    <td>{{$no}}</td>
                                                    <td>{{$cat->category_name}}</td>
                                                    <td>@if($cat->status == 'active') <span class="badge badge-success">Active</span> @else <span class="badge badge-danger">InActive</span> @endif</td>
                                                    <td>   @if(auth()->guard('admin')->user()->type == 'Admin')@if($cat->status == 'active') <button class="btn btn-danger" id="deactivate" data-id="{{$cat->category_id}}" >Deactivate</button> @else <button class="btn btn-success" id="activate" data-id="{{$cat->category_id}}" >Activate</button> @endif <a href="edit/{{$cat->category_id}}" class="btn btn-info"><i class="fa fa-pencil"></i></a> @else - @endif</td>
                                                    <td>{{$cat->created_at}}</td>
                                                    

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
   <script src="{{ asset('vendor/unisharp/laravel-ckeditor/ckeditor.js') }}"></script>
  <script>
    CKEDITOR.replace('comment');
  
</script>
<script type="text/javascript">
	
	$(document).ready(function(){

var _tokens = $('input[name=_token]').val();

//$('#categories_datatable').DataTable();



$('body').delegate('#deactivate', 'click', function(e){

    e.preventDefault();
    var id = $(this).data('id');

  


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
    url:"{{route('admin.category.deactivate')}}",
    method:"POST",
    data:{id:id,_tokens:_tokens},
    success:function(data){

    //console.log(data)
    

    if (data == 'success') {
    swal({
    title: "Success!",
    text: "Deactivate successfully",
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













$('body').delegate('#activate', 'click', function(e){

    e.preventDefault();
    var id = $(this).data('id');

  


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
    url:"{{route('admin.category.activate')}}",
    method:"POST",
    data:{id:id,_tokens:_tokens},
    success:function(data){

    //console.log(data)
    

    if (data == 'success') {
    swal({
    title: "Success!",
    text: "Activated successfully",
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