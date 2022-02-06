<div id="TriggerModal" class="modal" id="exampleModalScrollable" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
<div class="modal-dialog modal-dialog-scrollable">
<div class="modal-content">
    <div class="modal-header" style="background: #3d59e8;">
<h5 class="modal-title mt-0" id="exampleModalScrollableTitle"><h6 id="" style="color: #fff; font-weight: 700;">Coupon of <span id="coup_per"></span></h6></h5>
<button type="button" class="close" data-dismiss="modal" aria-label="Close" id="close_up_trigger">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
 <div class="modal-body">
     


<form>
        <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">User Email Address</label>
            <input type="email" name="email" id="email" class="form-control" placeholder="Enter Email Address">
<small style="color: #fff; font-weight: 500;"></small>
</div>

        <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Coup Code</label>
            <input type="text" name="coup_code" id="coup_code" class="form-control" readonly >
<small style="color: #fff; font-weight: 500;"></small>
</div>

  
<input type="hidden" name="coup_id" id="coup_id">


    {{ csrf_field() }}

    <div>
    <div class="loader"></div>
      <button class="btn btn-success btn-sm" type="submit" id="send_coup">
              Send
              </button>
              

</div> 

    </form> 


</div>
<!-- <div class="modal-footer" style="background: lightgray;">
<button type="button" class="btn btn-secondary" id="close_down_index" data-dismiss="modal">Close</button>
 
                </div> -->
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
                                            
