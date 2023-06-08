<div id="RegisterModal" class="modal modal-dialog-scrollable scrs" id="exampleModalScrollable" tabindex="-1"
    role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header" style="background: #3d59e8;">
                <h5 class="modal-title mt-0" id="exampleModalScrollableTitle">
                    <h6 id="" style="color: #fff; font-weight: 700;"> Please Register to continue...</h6>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="close_up_register">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">



                <form>
                    <div class="form-group">
                        <label for="control-label" style="font-weight: 500; color: #000;">Name</label>
                        <input type="text" name="register_name" id="register_name" class="form-control"
                            placeholder="Enter Full Name">
                        <small style="color: #fff; font-weight: 500;"></small>
                    </div>

                    <div class="form-group">
                        <label for="control-label" style="font-weight: 500; color: #000;">Email Address</label>
                        <input type="email" name="register_email" id="register_email" class="form-control"
                            placeholder="Enter Email Address">
                        <small style="color: #fff; font-weight: 500;"></small>
                    </div>

                    <div class="form-group">
                        <label for="control-label" style="font-weight: 500; color: #000;">Phone Number</label>
                        <input type="text" name="register_phone_no" id="register_phone_no" class="form-control"
                            placeholder="Enter Phone Number">
                        <small style="color: #fff; font-weight: 500;"></small>
                    </div>


                    <div class="form-group">
                        <label for="control-label" style="font-weight: 500; color: #000;">Country</label>
                        <select class="form-control" id="register_country_name" name="register_country_name">


                            <!--      <option value="">Select Your Country</option>
          <option value="GB">UK</option>
          <option value="IE">IRELAND</option>
            <option value="US">US</option>
            <option value="CA">CANADA</option>

             <option value="DE">Germany</option>
            <option value="BE">Belgium</option>
            <option value="NL ">Netherlands</option>
            <option value="EMEA Region">Other EMEA Region</option> -->

                        </select>
                        <small style="color: #fff; font-weight: 500;"></small>
                    </div>

                    <div class="form-group">
                        <label for="control-label" style="font-weight: 500; color: #000;">Referral Code</label>
                        <input type="text" name="referred_by" id="referred_by" class="form-control"
                            placeholder="Enter Referral Code">
                        <small style="color: red; font-weight: 500;">Optional</small>
                    </div>

                    <div class="form-group">
                        <label for="control-label" style="font-weight: 500; color: #000;">Password</label>
                        <input type="password" name="register_password" id="register_password" class="form-control"
                            placeholder="Enter Password">
                        <small style="color: #fff; font-weight: 500;"></small>
                    </div>


                    <div class="form-group">
                        <label for="control-label" style="font-weight: 500; color: #000;">Password Again</label>
                        <input type="password" name="register_password_again" id="register_password_again"
                            class="form-control" placeholder="Enter Password Confirmation">
                        <small style="color: #fff; font-weight: 500;"></small>
                    </div>
                    <!-- <div class="col-md-6">
                        <div class="g-recaptcha" data-sitekey="6Le0p1oeAAAAAGPNV77xWfSwywe42sRuJaas6kEv"></div>
                    </div> -->
                    {{ csrf_field() }}

                    <div>
                        <div class="loader"></div>
                        <button class="btn btn-success" type="submit" id="register_cart">
                            <i class="fa fa-lock fa-lg"></i> Sign Up
                        </button>


                    </div>

                </form>

                <div class="text-center">
                    <p class="mt-15 mb-0 text-fade">Already have an account? <a href="javascript:void(0);"
                            id="open_login_cart" class="text-primary ms-5">Sign In</a></p>
                </div>


            </div>
            <!-- <div class="modal-footer" style="background: lightgray;">
<button type="button" class="btn btn-secondary" id="close_down_index" data-dismiss="modal">Close</button>
 
                </div> -->
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->



<script type="text/javascript" src="{{asset('js/app.js')}}"></script>
<script type="text/javascript">
$(document).ready(function() {

    //alert('okay');
    var _tokens = $('input[name=_token]').val();

    getCountries();

    function getCountries() {


        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{route('main.fetchcountries')}}",
            method: "POST",
            data: {
                _tokens: _tokens
            },
            success: function(data) {

                //console.log(data);

                $('#register_country_name').empty();

                var e_option = '<option value="">Select Country</option>';
                $('#register_country_name').append(e_option);
                $.each(data, function(i, value) {

                    var register_country_name = '<option value="' + value.abbr + '">' +
                        value.country_name + '</option>';
                    $('#register_country_name').append(register_country_name);


                });



            }

        })

    }





});
</script>