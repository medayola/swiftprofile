<div id="LoginModal" class="modal" id="exampleModalScrollable" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header" style="background: #3d59e8;">
                <h5 class="modal-title mt-0" id="exampleModalScrollableTitle">
                    <h6 id="" style="color: #fff; font-weight: 700;"> Please Login to continue...</h6>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="close_up_login">
                    <i class="fa fa-times"></i>
                </button>
            </div>
            <div class="modal-body">


                <div class="billing-details">
                    <form>
                        <div class="form-group">
                            <label for="control-label" style="font-weight: 500; color: #000;">Email Address</label>
                            <input type="email" name="login_email" id="login_email" class="form-control"
                                placeholder="Enter Email Address">
                            <small style="color: #fff; font-weight: 500;"></small>
                        </div>

                        <div class="form-group">
                            <label for="control-label" style="font-weight: 500; color: #000;">Password</label>
                            <input type="password" name="login_password" id="login_password" class="form-control"
                                placeholder="Enter Password">
                            <small style="color: #fff; font-weight: 500;"></small>
                        </div>

                        {{ csrf_field() }}

                        <div>
                            <div class="loader"></div>
                            <button class="btn btn-primary btn-sm" type="submit" id="login_cart">
                                Sign In
                            </button>


                        </div>

                    </form>


                    <div class="text-center">
                        <p class="text-fade">Don't have an account? <a href="javascript:void(0);"
                                id="open_register_cart" class="text-primary">Sign Up</a></p>
                    </div>

                </div>
            </div>
            <!-- <div class="modal-footer" style="background: lightgray;">
<button type="button" class="btn btn-secondary" id="close_down_index" data-dismiss="modal">Close</button>
 
                </div> -->
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->