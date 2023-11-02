<div id="ManualOpenModal" class="modal" id="exampleModalScrollable" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header" style="background: #3d59e8;">
                <h5 class="modal-title mt-0" id="exampleModalScrollableTitle">
                    <h6 id="" style="color: #fff; font-weight: 700;">Manual Payment for: <span id="user"></span></h6>
                </h5>
                <button type="button" class="close btn btn-icon btn-info-light btn-sm " data-dismiss="modal"
                    aria-label="Close" id="close_up_manual_open">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">



                <form id="make_manual_payment" method="POST" enctype="multipart/form-data">
                    <div class="alert" id="message" style="display: none;"></div>
                    {{ csrf_field() }}


                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="control-label" style="font-weight: 500; color: #000;">ORDER ID</label>
                                <input type="text" name="manual_order_id" id="manual_order_id" class="form-control"
                                    readonly>
                                <small style="color: #fff; font-weight: 500;"></small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="control-label" style="font-weight: 500; color: #000;">USER-name</label>
                                <input type="text" name="user_name" id="user_name" class="form-control" readonly>
                                <small style="color: #fff; font-weight: 500;"></small>
                            </div>
                        </div>
                    </div>



                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="control-label" style="font-weight: 500; color: #000;">Total Amount</label>
                                <div class="input-group mb-3">
                                    <span class="input-group-text bg-primary"><i class="" id="t_symbol"></i></span>
                                    <input type="text" name="total_amount" id="total_amount" class="form-control"
                                        readonly>
                                </div>
                                <small style="color: #fff; font-weight: 500;"></small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="control-label" style="font-weight: 500; color: #000;">Amount Paid</label>
                                <div class="input-group mb-3">
                                    <span class="input-group-text bg-primary"><i class="" id="a_symbol"></i></span>
                                    <input type="text" name="amount_paid" id="amount_paid" class="form-control"
                                        readonly>
                                </div>
                                <small style="color: #fff; font-weight: 500;"></small>
                            </div>
                        </div>
                    </div>



                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="control-label" style="font-weight: 500; color: #000;">Coupon Amount</label>
                                <div class="input-group mb-3">
                                    <span class="input-group-text bg-primary"><i class="" id="c_symbol"></i></span>
                                    <input type="text" name="coupon_amount" id="coupon_amount" class="form-control"
                                        readonly>
                                </div>
                                <small style="color: #fff; font-weight: 500;"></small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="control-label" style="font-weight: 500; color: #000;">Balance</label>
                                <div class="input-group mb-3">
                                    <span class="input-group-text bg-primary"><i class="" id="b_symbol"></i></span>
                                    <input type="text" name="balance" id="balance" class="form-control" readonly>
                                </div>
                                <small style="color: #fff; font-weight: 500;"></small>
                            </div>
                        </div>
                    </div>




                    <hr>



                    <div class="form-group">
                        <label for="control-label" style="font-weight: 500; color: #000;">Amount</label>
                        <div class="input-group mb-3">
                            <span class="input-group-text bg-primary"><i class="" id="symbol"></i></span>
                            <input type="text" name="amount" id="amount" class="form-control"
                                placeholder="Enter Amount">
                        </div>

                    </div>

                    <hr>

                    <div class="form-group">
                        <label for="control-label" style="font-weight: 500; color: #000;">Payment Comment</label>
                        <textarea cols="" rows="" class="form-control" name="comment" id="comment"
                            placeholder="Say Something....."></textarea>
                        <small style="color: red;">Optional</small>
                    </div>


                    <input type="hidden" name="manual_user_id" id="manual_user_id">
                    <input type="hidden" name="user_symbol" id="user_symbol">


                    {{ csrf_field() }}

                    <div>
                        <div class="loader"></div>
                        <button class="btn btn-success btn-sm" type="submit">
                            Process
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