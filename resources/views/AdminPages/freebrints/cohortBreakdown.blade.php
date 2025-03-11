@extends('AdminLayouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">Free Registration - {{$calender->batch_name}} - {{$calender->package->p_name}}</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">Record</li>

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
                          <h4 class="box-title" style="color: #fff;">Record</h4> - <a href="/admin/csv/free/brint/{{$calender->calender_id}}" class="btn btn-info btn-sm">Export Data</a>
                        </div>
                        <div class="box-body bg-twitter">
                          




<div class="table-responsive">
  <table class="table table-centered table-nowrap table-hover table-stripped" id="regs_datatable">
    <thead>
                                                    <tr style="background: #fff; color: #000;">
                                                        <th>#</th>
                                               
                                                        
                                                       <th>Student Name</th>
                                                        <th>Student Email</th>
                                                        <th>Student Phone</th>
                                                        <th>Student Location</th>                                                    
                                                           <th>Status</th>
                                                             <th>Actions</th>
                                                                  <th>Registered AT</th>
                                          
                                                    </tr>
                                                </thead>
                                                <tfoot style="background: #fff; color: #000;">
                                                    <th>#</th>
                                                        <th>Student Name</th>
                                                        <th>Student Email</th>
                                                        <th>Student Phone</th>
                                                        <th>Student Location</th>                                                    
                                                           <th>Status</th>
                                                             <th>Actions</th>
                                                                  <th>Registered AT</th>
                                                </tfoot>
                                                
                                                <tbody id="regs_list">
                                                  
                                    
                                                </tbody>

                                            </table>
                                        </div>





                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- /.content -->

        <input type="hidden" name="calender_id" id="calender_id" value="{{$calender->calender_id}}">
      
      </div>
  </div>
  <!-- /.content-wrapper -->
  <script type="text/javascript" src="{{asset('js/app.js')}}"></script>

  <script type="text/javascript">
    
$(document).ready(function(){

var _tokens = $('input[name=_token]').val();
var calender_id = $('#calender_id').val();



fetchRegs();

function fetchRegs(){


$.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{route('admin.freebrints.cohort.list')}}",
            method: "POST",
            data: {
                _tokens: _tokens,
                calender_id:calender_id
            },
            success: function(data) {

                //console.log(data);
                $('#regs_list').empty();

                if (data == '') {

                $('#regs_list').html('<center><h5>NO RECORD FOUND !!!</h5></center>');

                } else {
                    var no = 1;
                    $.each(data, function(i, value) {

                        
                        if(value.status == 'PENDING'){
                            var status = '<span class="badge badge-warning">PENDING</span>';
                            var button = '<button class="btn btn-sm btn-info" id="actionBtn" data-id="'+value.id+'" data-type="Approved" >Approve</button> || <button class="btn btn-sm btn-danger" id="actionBtn" data-id="'+value.id+'" data-type="Declined" >Decline</button>';
                        }else if(value.status == 'APPROVED'){
                            var status = '<span class="badge badge-success">APPROVED</span>';
                             var button = '';
                        }else{
                            var status = '<span class="badge badge-danger">DECLINED</span>';
                             var button = '<button class="btn btn-sm btn-info" id="actionBtn" data-id="'+value.id+'" data-type="Approved" >Approve</button>';
                        }


                        var regs_list = '<tr><td>'+no+'</td><td>'+value.user.name+'</td><td>'+value.user.email+'</td><td>'+value.user.phone_no+'</td><td>'+value.user.country_name+'</td><td>'+status+'</td><td>'+button+'</td><td>'+value.created_at+'</td></tr>';
                        $('#regs_list').append(regs_list);
                        no++;
                    });

                }
                // <td></td>
                $('#regs_datatable').DataTable();

            }



        })




}



$('body').delegate('#actionBtn','click',function(event){
    event.preventDefault();

    var id = $(this).data('id');
    var type = $(this).data('type');

    swal({
            title: "Are you sure?",
            text: "",
            icon: "warning",
            buttons: [
                'No, cancel it!',
                'Yes, I am sure!'
            ],
            dangerMode: true,
        }).then(function(isConfirm) {
            if (isConfirm) {


                $.ajax({

                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{route('admin.freebrints.cohort.action')}}",
                    method: "POST",
                    data: {
                        id: id,
                        type:type,
                        _tokens: _tokens
                    },
                    success: function(data) {

                        console.log(data)


                        if (data == 1) {
                          
                            fetchRegs();
                        } else {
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
                swal("Cancelled", "No data was sent to database", "info");
            }
        })




});





});
</script>




@endsection