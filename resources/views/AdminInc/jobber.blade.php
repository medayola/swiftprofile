<div id="JobberModal" class="modal" id="exampleModalScrollable" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header" style="background: #3d59e8;">
                <h5 class="modal-title mt-0" id="exampleModalScrollableTitle">
                    <h6 id="" style="color: #fff; font-weight: 700;"><span id="jobber_title"></span> - Job Setup</h6>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="close_up_jobber">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">



                <form>
                    <div class="form-group">
                        <label for="control-label" style="font-weight: 500; color: #000;">Comment</label>
                        <textarea cols="" rows="" class="form-control" id="jobber_comment" name="jobber_comment"
                            placeholder="Say Something......"></textarea>
                        <small style="color: #000; font-weight: 500;">optional</small>
                    </div>


                    <input type="hidden" name="jobber_cohort_id" id="jobber_cohort_id">
                    <input type="hidden" name="jobber_package_id" id="jobber_package_id">
                    <input type="hidden" name="jobber_order_id" id="jobber_order_id">
                    <input type="hidden" name="jobber_user_id" id="jobber_user_id">

                    {{ csrf_field() }}

                    <div>
                        <div class="loader"></div>
                        <button class="btn btn-success btn-sm" id="submit_jobber">
                            Trigger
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