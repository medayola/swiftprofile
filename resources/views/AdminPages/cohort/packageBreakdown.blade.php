@extends('AdminLayouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
 <div class="container-full">
  <!-- Content Header (Page header) -->	  
  <div class="content-header">
   <div class="d-flex align-items-center">
    <div class="me-auto">
     <h4 class="page-title">Calenderss</h4>
     <div class="d-inline-block align-items-center">
      <nav>
       <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
        <li class="breadcrumb-item" aria-current="page">{{$package->p_name}}</li>

        <li class="breadcrumb-item" aria-current="page"><a href="/admin/cohort/controller/create/packageCohort/{{$package->package_id}}">Create</a></li>

        
      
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
  					<!-- 	<div class="box-header with-border bg-twitter">
  						  <h4 class="box-title" style="color: #fff;">Record</h4>
  						</div> -->
  						<div class="box-body">

                

                <div class="table-responsive">
                  <table class="table table-centered table-nowrap table-hover table-stripped" id="table_datatable">
                    <thead>
                      <tr style="background: #fff; color: #000; font-size: 11px;">
                        <th>#</th>
                        <th>Batch</th>
                 
                        <th>Start</th>
                        <th>End</th>
                        <th>Users & Access</th>
                        <th>Status</th>
                        <th>Action</th>
                        <th>Created At</th>
                      </tr>
                    </thead>
                    <tfoot>
                      <tr style="background: #fff; color: #000; font-size: 11px;">
                      <th>#</th>
                      <th>Batch</th>
                     
                      <th>Start</th>
                      <th>End</th>
                      <th>Users & Access</th>
                      <th>Status</th>
                      <th>Action</th>
                      <th>Created At</th>
                    </tr>
                    </tfoot>

                    <tbody>
                      <?php $no = 1;?>
                      @foreach($calenders as $cal)

                      <tr style="color: #000; font-size: 10px;">

                        <td>{{$no}}</td>
                        <td>{{$cal->batch_name}}</td>
             
                        <td>{{$cal->starting_date}}</td>
                        <td>{{$cal->ending_date}}</td>
                        <td><a href="/admin/cohort/controller/package/registeredusers/{{$cal->package_id}}/{{$cal->calender_id}}" class="btn btn-primary btn-sm" target="_blank">{{count($cal->group)}} view</a> @if($cal->access == 0)
                          <button class="btn btn-success btn-sm" id="access" data-id="{{$cal->calender_id}}" data-type="grant">Grant <i class="fa fa-lock"></i></button>
                          @else 
                          <button class="btn btn-danger btn-sm" id="access" data-id="{{$cal->calender_id}}" data-type="decline">Decline <i class="fa fa-lock"></i></button>
                        @endif</td>


                        <td>@if($cal->status == 'active') <span class="badge badge-success">Active</span> @elseif($cal->status == 'started') <span class="badge badge-primary">Started</span>  @elseif($cal->status == 'ended') <span class="badge badge-info">Ended</span> @else <span class="badge badge-danger">InActive</span> @endif</td>
                        <td><a href="/admin/calender/edit/{{$cal->calender_id}}" class="btn btn-warning btn-sm" target="_blank"><i class="fa fa-pencil"></i></a> <button class="btn btn-success btn-sm" id="open_form" data-id="{{$cal->calender_id}}" data-from="{{$cal->starting_date}}" data-to="{{$cal->ending_date}}" data-title="{{$cal->p_name}}"><i class="fa fa-plus"></i> Time</button> <a href="/admin/calender/viewaddedtimes/{{$cal->calender_id}}" class="btn btn-info btn-sm" target="_blank">Time <i class="fa fa-eye"></i></a> <button class="btn btn-primary btn-sm" data-id="{{$cal->calender_id}}" id="survey_form" data-name="{{$cal->batch_name}}">Survey Form</button> <a href="/admin/brint/videos/cohortbreakdown/{{$cal->package_id}}/{{$cal->calender_id}}" class="btn btn-info btn-sm btn-icon" target="_blank"> {{count($cal->videos)}} <i class="fa fa-film"></i></a></td>

                        <td>{{$cal->created_at}}</td>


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

    $('#table_datatable').DataTable();

var _tokens = $('input[name=_token]').val();

//$('#categories_datatable').DataTable();
$('body').delegate('#open_form', 'click', function(){

    var id = $(this).data('id');
    var from = $(this).data('from');
    var to = $(this).data('to');
     var title = $(this).data('title');
    $('#from').html(from);
    $('#to').html(to);
    $('#title').html(title);
    $('#time_c_id').val(id);
  
    $('#AddTimeModal').show();
    

});

$('#close_up_add_time').click(function(){

$('#AddTimeModal').hide();

});






$('#add_time_btn').click(function(event){
  event.preventDefault();


  var starting_time = $('#starting_time').val();
  var ending_time = $('#ending_time').val();
  var day_abbr_name = $('#day_abbr_name').val();
  var time_c_id = $('#time_c_id').val();

  if (starting_time == '') {
swal("Start Time!", "Field is Required", "info");

  }else if (ending_time == '') {
swal("End Time!", "Field is Required", "info");
  }else if (day_abbr_name == '') {
swal("Day Name!", "Field is Required", "info");
  }else{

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
        url:"{{route('admin.calender.addtime')}}",
        method:"POST",
        data:{day_abbr_name:day_abbr_name,starting_time:starting_time,ending_time:ending_time,time_c_id:time_c_id,_tokens:_tokens},
        success:function(data){

    //console.log(data);

    if (data == 'success') {

       $('#starting_time').val('');
  $('#ending_time').val('');
  $('#day_abbr_name').val('');

  swal("Success!", "Added Successfully", "success");



    }else{
  swal("Error!", data, "error");

    }

          }
        
         })

      
      } else {
        swal("Cancelled", "No data was sent to database" ,"info");
      }
    })

  }



});













$('body').delegate('#access', 'click', function(){

  var type = $(this).data('type');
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
        url:"{{route('admin.calender.access')}}",
        method:"POST",
        data:{type:type,id:id,_tokens:_tokens},
        success:function(data){

        //console.log(data);

    if (data == 'success') {

    swal("Success!", "Updated Successfully", "success");

    window.location.reload();
  
   }else{

    swal("Error!", data, "error");

   }


          }
        
         })

      
      } else {
        swal("Cancelled", "No data was sent to database" ,"info");
      }
    })






});







$('body').delegate('#survey_form', 'click', function(){

    var id = $(this).data('id');
    var name = $(this).data('name');

    $('#cohort_id').val(id);
    $('#cohort_name').html(name);
  
    $('#SurveyFormModal').show();
    

});

$('#close_up_survey_form').click(function(){

$('#SurveyFormModal').hide();

});




$('#generate_btn').click(function(event){

  event.preventDefault();

  var cohort_id = $('#cohort_id').val();
  var week = $('#week').val();

  if (week == '') {
swal("Week!", "Field is Required", "info");
  }else{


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

      $('#cohort_status').html("Processing............");   

 $.ajax({
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},        
        url:"{{route('admin.surveyform.generate')}}",
        method:"POST",
        data:{week:week,cohort_id:cohort_id,_tokens:_tokens},
        success:function(data){

        //console.log(data);
        
        if (data == 1) {
    swal("Success!", "Generated Successfully", "success");
    $('#week').val('');
$('#cohort_status').html("Done.");
        }else{

          swal("Opps!", data, "error");
        }
 

          }
        
         })

      
      } else {
        swal("Cancelled", "No data was sent to database" ,"info");
      }
    })


  }

});


$('#view_survey_record').click(function(){

  var cohort_id = $('#cohort_id').val();
  window.open('/admin/surveyform/view/'+cohort_id,'_blank');

});







	});
</script>

@include('AdminInc.addtime')
@include('AdminInc.survey_form')
@endsection