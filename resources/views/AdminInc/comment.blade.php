<div id="openCommentModal" class="modal" id="exampleModalScrollable" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
<div class="modal-dialog modal-dialog-scrollable">
<div class="modal-content">
    <div class="modal-header" style="background: #3d59e8;">
<h5 class="modal-title mt-0" id="exampleModalScrollableTitle"><h6 id="" style="color: #fff; font-weight: 700;"><span id="comment_title"></span></h6></h5>
<button type="button" class="close btn btn-icon btn-info-light btn-sm " data-dismiss="modal" aria-label="Close" id="close_up_open_comment">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
 <div class="modal-body">
     


<form>
 <div class="alert" id="message" style="display: none;"></div>
 {{ csrf_field() }}

               <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">COMMENT</label>
            <textarea class="form-control" id="comment_box" readonly ></textarea>
<small style="color: #fff; font-weight: 500;"></small>
</div>



    </form> 


</div>
<!-- <div class="modal-footer" style="background: lightgray;">
<button type="button" class="btn btn-secondary" id="close_down_index" data-dismiss="modal">Close</button>
 
                </div> -->
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
                                            
