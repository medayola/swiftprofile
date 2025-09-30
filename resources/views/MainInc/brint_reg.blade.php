<div id="BrintRegModal" class="modal" id="exampleModalScrollable" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header" style="background: #3d59e8;">
                <h5 class="modal-title mt-0" id="exampleModalScrollableTitle">
                    <h6 id="" style="color: #fff; font-weight: 700;"> Registration </h6>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="close_up_brint_reg">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">


                <div class="billing-details">
               <!--      <form role="form" id="payment-form" method="POST" action="{!! URL::to('user/registerbrint') !!}">
                        {{ csrf_field() }}
                        <div class="form-group">
                            <label for="control-label" style="font-weight: 500; color: #000;">Date</label>
                            <select id="calender_id" name="calender_id" class="form-control" required>
                                <option value="">Select</option>
                                @foreach($calenders as $cals)
                                <option value="{{$cals->calender_id}}">{{$cals->batch_name}}</option>
                                @endforeach
                            </select>
                            <small style="color: #fff; font-weight: 500;"></small>
                        </div>

                        <div class="form-group" style="display: none;">
                            <label for="control-label" style="font-weight: 500; color: #000;">Time</label>
                            <select id="time_id" name="time_id" class="form-control">
                                <option value="1">Select</option>

                            </select>
                            <small style="color: #fff; font-weight: 500;"></small>
                        </div>

                        <input type="hidden" name="package_id" id="package_id" value="{{$package->package_id}}">


                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="control-label" style="font-weight: 500; color: #000;">Coupon
                                        Code</label>
                                    <input type="text" name="coupon_code" id="coupon_code" class="form-control"
                                        placeholder="Enter Coupon Code">
                                    <small style="color: red; font-weight: 500;">Optional.</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="color: #000;">Payment Options</label>
                                    <select class="form-control" id="payment_status" name="payment_status" required>
                                        <option value="full">Full Payment</option>
                                        <option value="half">Part Payment(50%)</option>
                                        <option value="first payment">3-times Payment</option>
                                    </select>
                                </div>
                            </div>
                        </div>



                        <div>
                            <button class="btn btn-success btn-md " type="submit">Pay Now</button>
                        </div> -->

                        <h5>For payment, kindly email us directly or click on the provided email link <a href="javascript:void(0);" class="text-primary" id="paymentEmailBtn">payments@swiftprofile.com</a></h5>

                    </form>
                </div>


            </div>


        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->