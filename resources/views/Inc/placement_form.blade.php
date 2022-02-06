<div id="PlacementModal" class="modal" id="exampleModalScrollable" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
<div class="modal-dialog modal-dialog-scrollable">
<div class="modal-content">
    <div class="modal-header" style="background: #3d59e8;">
<h5 class="modal-title mt-0" id="exampleModalScrollableTitle"><h6 id="" style="color: #fff; font-weight: 700;"><span id="title"></span> Placement Application Form</h6></h5>
<button type="button" class="close" data-dismiss="modal" aria-label="Close" id="close_up_placement">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
 <div class="modal-body">
     


<form>

 <div class="row">
     <div class="col-md-6">
    <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">First Name</label>
    <input type="text" name="first_name" id="first_name" class="form-control" placeholder="First Name" >
<small style="color: #fff; font-weight: 500;"></small>
</div>
     </div>
     <div class="col-md-6">
          <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Second Name</label>
    <input type="text" name="second_name" id="second_name" class="form-control" placeholder="Second Name" >
<small style="color: #fff; font-weight: 500;"></small>
</div>
     </div>
 </div>

      <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">School Name</label>
    <input type="text" name="school_name" id="school_name" class="form-control" placeholder="School Name" >
<small style="color: #fff; font-weight: 500;"></small>
</div>

  <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Course</label>
    <input type="text" name="course" id="course" class="form-control" placeholder="Course" >
<small style="color: #fff; font-weight: 500;"></small>
</div>

   


                    {{ csrf_field() }}

    <div>
    <div class="loader"></div>
      <button class="btn btn-success btn-sm" id="submit_application_form">
              Submit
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
                                            
