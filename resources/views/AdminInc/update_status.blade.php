<div id="StatusModal" class="modal" id="exampleModalScrollable" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
<div class="modal-dialog modal-dialog-scrollable">
<div class="modal-content">
    <div class="modal-header" style="background: #3d59e8;">
<h5 class="modal-title mt-0" id="exampleModalScrollableTitle"><h6 id="" style="color: #fff; font-weight: 700;"> Order ID: {{$order->order_unique_id}}</h6></h5>
<button type="button" class="close" data-dismiss="modal" aria-label="Close" id="close_up_status">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
 <div class="modal-body">
     


<form id="upload_testimony" method="POST" enctype="multipart/form-data">
 <div class="alert" id="message" style="display: none;"></div>
 {{ csrf_field() }}

            <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Status</label>
        <!--     <input type="text" name="name" id="name" class="form-control" placeholder="Enter Name" > -->
        <select id="status" name="status" class="form-control">
            <option value="">Select</option>
            <option value="processing">Processing</option>
            <option value="in progress">In Progress</option>
            <option value="completed">Completed</option>
        </select>
<small style="color: #fff; font-weight: 500;"></small>
</div>
<input type="hidden" name="old_status" id="old_status" value="{{$order->order_status}}">
 <input type="hidden" name="id" id="id" value="{{$order->order_id}}">
 <input type="hidden" name="user_id" id="user_id" value="{{$order->order_user_id}}">
 


            <div>
    <div class="loader"></div>
      <button class="btn btn-warning btn-sm" type="submit">
              <i class="fa fa-plus-circle fa-lg"></i> Update
              </button>
              

</div>  
          
  </div>
 
 </div>





 
       

    


      </form>





</div>
<!-- <div class="modal-footer" style="background: lightgray;">
<button type="button" class="btn btn-secondary" id="close_down_index" data-dismiss="modal">Close</button>
 
                </div> -->
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
                                            
