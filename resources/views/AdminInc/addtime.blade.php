<div id="AddTimeModal" class="modal" id="exampleModalScrollable" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
<div class="modal-dialog modal-dialog-scrollable">
<div class="modal-content">
    <div class="modal-header" style="background: #3d59e8;">
<h5 class="modal-title mt-0" id="exampleModalScrollableTitle"><h6 id="" style="color: #fff; font-weight: 700;"><span id="title"></span> From: <span id="from"></span> - To: <span id="to"></span></h6></h5>
<button type="button" class="close" data-dismiss="modal" aria-label="Close" id="close_up_add_time">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
 <div class="modal-body">
     


<form>
        <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Start Time</label>
            <input type="time" name="starting_time" id="starting_time" class="form-control">
<small style="color: #fff; font-weight: 500;"></small>
</div>

        <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">End Time</label>
            <input type="time" name="ending_time" id="ending_time" class="form-control">
<small style="color: #fff; font-weight: 500;"></small>
</div>

      <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Day</label>
      <select class="form-control" id="day_abbr_name" name="day_abbr_name">
        <option value="">Select</option>
        <option value="Sun">Sun</option>
        <option value="Mon">Mon</option>
        <option value="Tue">Tue</option>
        <option value="Wed">Wed</option>
        <option value="Thurs">Thurs</option>
        <option value="Fri">Fri</option>
        <option value="Sat">Sat</option>
      </select>
<small style="color: #fff; font-weight: 500;"></small>
</div>

<input type="hidden" name="time_c_id" id="time_c_id">

    {{ csrf_field() }}

    <div>
    <div class="loader"></div>
      <button class="btn btn-success" type="submit" id="add_time_btn">
              Add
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
                                            
