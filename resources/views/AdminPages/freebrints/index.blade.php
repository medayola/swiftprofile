@extends('AdminLayouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">Free Registrations</h4>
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
                                                         <th>Course Title</th>
                                                        
                                                       <th>Total Regs</th>
                                                       <th>Approved Regs</th>
                                                         <th>Declined Regs</th>
                                                           <th>Pending Regs</th>
                                                             <th>Actions</th>
                                          
                                                    </tr>
                                                </thead>
                                                <tfoot style="background: #fff; color: #000;">
                                                    <th>#</th>
                                                        <th>Course Title</th>
                                                        
                                                       <th>Total Regs</th>
                                                       <th>Approved Regs</th>
                                                         <th>Declined Regs</th>
                                                           <th>Pending Regs</th>
                                                             <th>Actions</th>
                                                </tfoot>
                                                
                                                <tbody>
                                                  <?php $no = 1;?>
                                                  @foreach($packages as $package)

                                                  <tr style="color: #fff;">

                                                    <td>{{$no}}</td>
                                                    <td>{{$package->p_name}}</td>
                                                    
                                                    <td>{{$package->freeRegs->count()}}</td>
                                                    <td>{{$package->approvedFreeRegs->count()}}</td>
                                                    <td>{{$package->declinedFreeRegs->count()}}</td>
                                                    <td>{{$package->pendingFreeRegs->count()}}</td>
                                                    <td><a href="/admin/freebrints/package/breakdown/{{base64_encode($package->package_id)}}" target="_blank" class="btn btn-dark btn-sm"> Overview </a></td>
                                                    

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