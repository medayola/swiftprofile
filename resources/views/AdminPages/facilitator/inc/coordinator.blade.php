<div id="AssignModal" class="modal" id="exampleModalScrollable" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
<div class="modal-dialog modal-dialog-scrollable">
<div class="modal-content">
    <div class="modal-header" style="background: #3d59e8;">
<h5 class="modal-title mt-0" id="exampleModalScrollableTitle"><h6 id="" style="color: #fff; font-weight: 700;">Add a Coordinator </h6></h5>
<button type="button" class="close" data-dismiss="modal" aria-label="Close" id="close_up_assign">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
 <div class="modal-body">
     


<form>
    <div class="alert" id="message" style="display: none;"></div>
    
        <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Admin</label>
            <select id="admin_id" name="admin_id" class="form-control">
                <option value="">Select</option>
                @foreach($admins as $admin)
                <option value="{{$admin->id}}">{{$admin->name}} - {{$admin->type}}</option>
                @endforeach
            </select>
<small style="color: #fff; font-weight: 500;"></small>
</div>

        <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Role</label>
     
            <select class="form-control" name="role" id="role" >
                <option value="">Select</option>
                <option value="Coordinator">Coordinator</option>
                <option value="Asst. Coordinator">Asst. Coordinator</option>
            </select>
<small style="color: #fff; font-weight: 500;"></small>
</div>



                    {{ csrf_field() }}

                                <div>
    <div class="loader"></div>
      <button class="btn btn-success btn-sm" id="assign_btn">
              Assign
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
                                            
