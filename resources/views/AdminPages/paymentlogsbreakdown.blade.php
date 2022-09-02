@extends('AdminLayouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
 <div class="container-full">
  <!-- Content Header (Page header) -->	  
  <div class="content-header">
   <div class="d-flex align-items-center">
    <div class="me-auto">
     <h4 class="page-title">Payment Log</h4>
     <div class="d-inline-block align-items-center">
      <nav>
       <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
        <li class="breadcrumb-item" aria-current="page">Breakdown</li>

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
        <div class="box-header with-border">
          <h4 class="box-title" style="color: #000;">Payment History</h4>
        </div>
        <div class="box-body">





          <div class="table-responsive">


            <table class="table table-centered table-nowrap table-hover table-stripped" id="orders_datatable">
              <thead>
                <tr style="font-size: 12px;">
                  <th>#</th>
                  <th>Name</th>
                  <th>Order ID</th>

                  <th>Amount</th>
                  <th>Payment Type</th>
                  <th>Ref</th>
                  <th>Created At</th>

                </tr>
              </thead>
              <tfoot>
                <tr style="font-size: 12px;">
                 <th>#</th>
                 <th>Name</th>
                 <th>Order ID</th>

                 <th>Amount</th>
                 <th>Payment Type</th>
                 <th>Ref</th>
                 <th>Created At</th>
               </tr>
             </tfoot>

             <tbody>
              <?php $no = 1;?>
              @foreach($logs as $log)

              <tr style="font-size: 11px;">
                <td>{{$no}}</td>
                <td><a href="/admin/account/{{$log->id}}" target="_blank">{{$log->name}}</a></td>
                <td>{{$log->tran_order_id}}</td>
                <td>{{$log->payment_symbol}}{{number_format($log->amount,1)}}</td>
                <th>{{$log->trans_payment_type}} @if($log->comment != null) 
                                                      <button class="btn btn-primary btn-sm btn-icon" id="openComment" data-comment="{{$log->comment->comment}}" data-title="{{$log->tran_order_id}}" title="Payment Comment"><i class="fa fa-comment"></i></button>
                                                      @endif</th>
                <td>{{$log->ref_id}}</td>
                <td>{{$log->time_created}}</td>



              </tr>


              <?php $no++;?>
              @endforeach

            </tbody>

          </table>
        </div>





      </div>
    </div>





    <div class="box">
      <div class="box-header with-border">
        <h4 class="box-title" style="color: #000;">Order History</h4>
      </div>
      <div class="box-body">





        <div class="table-responsive">


          <table class="table table-centered table-nowrap table-hover table-stripped" id="orders_datatables">
            <thead>
              <tr>
                <th>#</th>
                <th>Item</th>


                <th>Total</th>

              </tr>
            </thead>
            <tfoot>
              <tr>
               <th>#</th>
               <th>Item</th>


               <th>Total</th>
             </tr>
           </tfoot>

           <tbody>
             <?php $no = 1;?>
             @foreach($order_details as $select)
<td>{{$no}}</td>
             <td>
              
                  {{$select->p_name}} - {{$select->category_name}}
                </td>
                
                <td>{{$select->payment_symbol}}{{number_format($select->detail_price) }}</td>

             <tr>
              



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
  <!--   <script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/1.11.4/js/jquery.dataTables.min.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>

  <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script> -->


  <script type="text/javascript">
  	
  	$(document).ready(function(){

      $('body').delegate('#openComment','click',function(){

  var comment = $(this).data('comment');
  var title = $(this).data('title');


  $('#comment_title').html(title);
  $('#comment_box').val(comment);
  $('#openCommentModal').show();

});

$('#close_up_open_comment').click(function(){
$('#openCommentModal').hide();

});


  var _tokens = $('input[name=_token]').val();

    $('#orders_datatable').DataTable();
    $('#orders_datatables').DataTable();







});
</script>



@include('AdminInc.comment')
@endsection