@extends('AdminLayouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">Free Registration - {{$package->p_name}}</h4>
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
                          <h4 class="box-title" style="color: #fff;">Record</h4>
                        </div>
                        <div class="box-body bg-twitter">
                          




<div class="table-responsive">
  <table class="table table-centered table-nowrap table-hover table-stripped" id="categories_datatable">
    <thead>
                                                    <tr style="background: #fff; color: #000;">
                                                        <th>#</th>
                                                         <th>Cohort Title</th>
                                                        
                                                       <th>Total Regs</th>
                                                       <th>Approved Regs</th>
                                                         <th>Declined Regs</th>
                                                           <th>Pending Regs</th>
                                                             <th>Actions</th>
                                          
                                                    </tr>
                                                </thead>
                                                <tfoot style="background: #fff; color: #000;">
                                                    <th>#</th>
                                                        <th>Cohort Title</th>
                                                        
                                                       <th>Total Regs</th>
                                                       <th>Approved Regs</th>
                                                         <th>Declined Regs</th>
                                                           <th>Pending Regs</th>
                                                             <th>Actions</th>
                                                </tfoot>
                                                
                                                <tbody>
                                                  <?php $no = 1;?>
                                                  @foreach($calenders as $calender)

                                                  <tr style="color: #fff;">

                                                    <td>{{$no}}</td>
                                                    <td>{{$calender->batch_name}}</td>
                                                    
                                                    <td>{{$calender->freeRegs->count()}}</td>
                                                    <td>{{$calender->approvedFreeRegs->count()}}</td>
                                                    <td>{{$calender->declinedFreeRegs->count()}}</td>
                                                    <td>{{$calender->pendingFreeRegs->count()}}</td>
                                                    <td><a href="/admin/freebrints/cohort/breakdown/{{base64_encode($calender->calender_id)}}" target="_blank" class="btn btn-dark btn-sm"> Overview </a></td>
                                                    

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
 




@endsection