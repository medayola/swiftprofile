<div id="BrintModal" class="modal" id="exampleModalScrollable" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
<div class="modal-dialog modal-dialog-scrollable">
<div class="modal-content">
    <div class="modal-header" style="background: #3d59e8;">
<h5 class="modal-title mt-0" id="exampleModalScrollableTitle"><h6 id="" style="color: #fff; font-weight: 700;"><span id="title"></span> - Setup</h6></h5>
<button type="button" class="close" data-dismiss="modal" aria-label="Close" id="close_up_brint">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
 <div class="modal-body">
     


<form>
        <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Batch</label>
            <select id="calender_id" name="calender_id" class="form-control">
              
            </select>
<small style="color: #fff; font-weight: 500;"></small>
</div>

        <div class="form-group" style="display: none;">
     <label for="control-label" style="font-weight: 500; color: #000;">Time</label>
     <select id="time_id" name="time_id" class="form-control">
       <!-- <option value="">Select</option> -->
     </select>
<small style="color: #fff; font-weight: 500;"></small>
</div>
<input type="hidden" name="category_id" id="category_id">
<!-- <input type="" name="package_id" id="package_id"> -->
<input type="hidden" name="order_id" id="order_id">
<input type="hidden" name="user_id" id="user_id">

                    {{ csrf_field() }}

                                <div>
    <div class="loader"></div>
      <button class="btn btn-success btn-sm" id="submit_setup">
              Setup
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
                                            
