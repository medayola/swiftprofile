<div id="SurveyFormModal" class="modal" id="exampleModalScrollable" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
<div class="modal-dialog modal-dialog-scrollable">
<div class="modal-content">
    <div class="modal-header" style="background: #3d59e8;">
<h5 class="modal-title mt-0" id="exampleModalScrollableTitle"><h6 id="" style="color: #fff; font-weight: 700;"> <span id="cohort_name"></span></h6></h5>
<button type="button" class="close" data-dismiss="modal" aria-label="Close" id="close_up_survey_form">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
 <div class="modal-body">
     


<form>
        <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Week</label>
            <input type="text" name="week" id="week" class="form-control" placeholder="Enter Week (E.g Week 1)">
<small style="color: green; font-weight: 700;" id="cohort_status"></small>
</div>


  
<input type="hidden" name="cohort_id" id="cohort_id">


    {{ csrf_field() }}

    <div>
    <div class="loader"></div>
      <button class="btn btn-success btn-sm" type="submit" id="generate_btn">
              Generate
              </button> <a href="javascript:void(0);" class="btn btn-primary btn-sm" id="view_survey_record">View Record</a>
              

</div> 

    </form> 


</div>
<!-- <div class="modal-footer" style="background: lightgray;">
<button type="button" class="btn btn-secondary" id="close_down_index" data-dismiss="modal">Close</button>
 
                </div> -->
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
                                            
