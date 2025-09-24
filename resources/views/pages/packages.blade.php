@extends('layouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">Packages</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">All</li>

                            </ol>
                        </nav>
                    </div>
                </div>

            </div>
        </div>


        <input type="hidden" name="code" id="code" value="{{$code}}">
        <input type="hidden" name="rate" id="rate" value="{{$rate}}">
        <input type="hidden" name="symbol" id="symbol" value="{{$symbol}}">




        <!-- Main content -->
        <section class="content">
            <div class="row">
                <!--         <div class="col-xl-12 col-lg-12 col-12">
          <div class="box">
            <div class="box-body">


              <div class="row">
  <div class="col-md-8">
                <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Filter with package name</label>
            <input type="text" name="p_name" id="p_name" class="form-control" placeholder="Enter Package Name" >
<small style="color: #fff; font-weight: 500;"></small>
</div>
  </div>
  <div class="col-md-4">
                <div class="form-group">
     <label for="control-label" style="font-weight: 500; color: #000;">Filter with category</label>
         <select name="p_cat_id" id="p_cat_id" class="form-control">
       <option value="">All Packages</option>
       @foreach($category as $cat)
       <option value="{{$cat->category_id}}">{{$cat->category_name}}</option>
       @endforeach
     </select>
<small style="color: #fff; font-weight: 500;"></small>
</div>
  </div>
</div>


            </div>
          </div>
        </div> -->
                <div class="col-xl-12 col-lg-12 col-12">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="control-label" style="font-weight: 500; color: #000;">Filter with package
                                    name</label>
                                <input type="text" name="p_name" id="p_name" class="form-control"
                                    placeholder="Enter Package Name"
                                    style="border-style: solid; border-color: lightgray;">
                                <small style="color: #fff; font-weight: 500;"></small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="control-label" style="font-weight: 500; color: #000;">Filter with
                                    category</label>
                                <select name="p_cat_id" id="p_cat_id" class="form-control"
                                    style="border-style: solid; border-color: lightgray;">
                                    <option value="">All Packages</option>
                                    @foreach($category as $cat)
                                    <option value="{{$cat->category_id}}">{{$cat->category_name}}</option>
                                    @endforeach
                                </select>
                                <small style="color: #fff; font-weight: 500;"></small>
                            </div>
                        </div>
                    </div>
                    <div class="row" id="package_body">

                        <!--  <div class="col-xl-4 col-md-6 col-12">
              <div class="box">
                <div class="box-body">
                  <div class="overlay position-relative">
                    
                    <center><img src="../../../images/product_images/202110ThuPackage202110Thuicon1533760665.png" alt="" class="" style="width: 70px;"></center>
                    <div class="overlay-layer">
                      <a href="#" class="btn btn-sm btn-primary me-2">Quick View</a>
                      <a href="#" class="btn btn-sm btn-primary-light">Purchase</a>
                    </div>
                  </div>
                  <div class="mt-30 pro-dec text-center">
                    <h5 class="fw-500"><a href="#">Product Name</a></h5>
                    <p>Lorem Ipsum Dummy Text</p>
                    <div class="reting">
                      <ul class="list-inline text-center">
                        <li class="px-0"><i class="text-warning fa fa-star"></i></li>
                        <li class="px-0"><i class="text-warning fa fa-star"></i></li>
                        <li class="px-0"><i class="text-warning fa fa-star"></i></li>
                        <li class="px-0"><i class="text-warning fa fa-star-o"></i></li>
                        <li class="px-0"><i class="text-warning fa fa-star-o"></i></li>
                      </ul>
                    </div>
                    <div class="price-dle d-flex justify-content-center align-items-center">
                      <p class="fs-16 mb-0 text-fade me-10"><del>$199</del></p>
                      <p class="fs-16 mb-0 fw-600">$149</p>
                    </div>
                  </div>
                </div>
              </div>          
            </div> -->


                    </div>
                </div>
            </div>
        </section>
        <!-- /.content -->




















    </div>
</div>
<!-- /.content-wrapper -->
<script type="text/javascript" src="{{asset('js/app.js')}}"></script>
<script type="text/javascript">
$(document).ready(function() {

    function addCommas(nStr) {

        nStr += '';
        x = nStr.split('.');
        x1 = x[0];
        x2 = x.length > 1 ? '.' + x[1] : '';
        var rgx = /(\d+)(\d{3})/;
        while (rgx.test(x1)) {
            x1 = x1.replace(rgx, '$1' + ',' + '$2');
        }
        return x1 + x2;
    }

    function validateEmail(email) {
        var re = /\S+@\S+\.\S+/;
        return re.test(email);
    }


    var code = $('#code').val();
    var rate = $('#rate').val();
    var symbol = $('#symbol').val();

    locationChanger();

    var _tokens = $('input[name=_token]').val();

    fetchPackages();

    function fetchPackages(p_name = "", p_cat_id = "") {

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{route('user.fetchpackages')}}",
            method: "POST",
            data: {
                p_name: p_name,
                p_cat_id: p_cat_id,
                _tokens: _tokens
            },
            success: function(data) {

                //console.log(data);

                $('#package_body').empty();
                if (data == '') {

                } else {

                    $.each(data, function(i, value) {




                        


                        if(value.p_price == 0){

                            if (value.p_cat_id == 1) {

                            if (value.usercart == '') {

                            var cart =
                                '<a href="package/' + value.p_name +
                                '#Free" class="btn btn-sm btn-info me-2 text-white" >Free</a>';
                            var cart_status = 0;
                        } else {

                            var cart =
                                '<a href="package/' + value.p_name +
                                '#Free" class="btn btn-sm btn-info me-2 text-white" >Free</a>';
                            var cart_status = 1;
                        }



                        }else{


                            if (value.usercart == '') {

                                 if (value.p_cat_id == 1) {
                                    var cart =
                                '<a href="package/' + value.p_name +
                                '#Enroll" class="btn btn-sm btn-info me-2 text-white" >Enroll</a>';
                                 }else{

                                    var cart =
                                '<a href="javascript:void(0);" class="btn btn-sm btn-success text-white" id="add_to_cart" data-id="' +
                                value.package_id +
                                '">Add <i class="fa fa-shopping-cart"></i></a> ';

                                 }
                            
                            var cart_status = 0;
                        } else {

                             if (value.p_cat_id == 1) {
                                    var cart =
                                '<a href="package/' + value.p_name +
                                '#Enroll" class="btn btn-sm btn-info me-2 text-white" >Enroll</a>';
                                 }else{

                                    var cart =
                                '<a href="javascript:void(0);" class="btn btn-sm btn-danger text-white" id="remove_from_cart" data-id="' +
                                value.package_id +
                                '">Remove <i class="fa fa-shopping-cart"></i></a> ';
                                 }

                            
                            var cart_status = 1;
                        }

                        }

                        }else{

                            if (value.usercart == '') {

                                if (value.p_cat_id == 1) {
                                    var cart =
                                '<a href="package/' + value.p_name +
                                '#Enroll" class="btn btn-sm btn-info me-2 text-white" >Enroll</a>';
                                 }else{
                                    var cart =
                                '<a href="javascript:void(0);" class="btn btn-sm btn-success text-white" id="add_to_cart" data-id="' +
                                value.package_id +
                                '">Add <i class="fa fa-shopping-cart"></i></a> ';
                                 }

                            
                            var cart_status = 0;
                        } else {

                            if (value.p_cat_id == 1) {
                                    var cart =
                                '<a href="package/' + value.p_name +
                                '#Enroll" class="btn btn-sm btn-info me-2 text-white" >Enroll</a>';
                                 }else{
                                    var cart =
                                '<a href="javascript:void(0);" class="btn btn-sm btn-danger text-white" id="remove_from_cart" data-id="' +
                                value.package_id +
                                '">Remove <i class="fa fa-shopping-cart"></i></a>';
                                 }

                            
                            var cart_status = 1;
                        }

                        }


                        var price_1 = rate * value.p_price;
                        var price = Math.ceil(price_1);

                        if (value.p_old_price == '') {
                            older = '';
                        } else {
                            var old_price_1 = rate * value.p_old_price;
                            var old_price = Math.ceil(old_price_1);
                            older = '<p class="fs-16 mb-0 text-fade me-10"><del>' + symbol +
                                '' + addCommas(old_price) + '</del></p>';

                        }

                        if (value.p_cat_id == 1) {
                            var view = '<a href="package/' + value.p_name +
                                '" class="btn btn-sm btn-primary me-2 text-white">View details</a>';
                        } else {
                            var view =
                                '<a href="javascript:void(0);" class="btn btn-sm btn-primary me-2" id="view_package" data-text="' +
                                value.p_desc + '" data-title="' + value.p_name +
                                ' text-white">View details</a>';
                        }



                        var package_body =
                            '<div class="col-xl-3 col-md-6 col-12"><div class="box"><div class="box-body"><div class="overlay position-relative"><center><img src="' +
                            value.p_icon +
                            '" alt="" class="" style="width: 70px;"></center></div><div class="mt-30 pro-dec text-center"><h5 class="fw-500"><a href="#">' +
                            value.p_name + '</a></h5><p>' + value.category_name +
                            '</p><div class="price-dle d-flex justify-content-center align-items-center">' +
                            older + '<p class="fs-16 mb-0 fw-600">' + symbol + '' +
                            addCommas(price) + '</p></div> <div class="pt-btn">' + cart +
                            ' ' + view + '</div> </div></div></div></div>';
                        $('#package_body').append(package_body);


                    });


                }




            }

        })

    }












    $("#p_cat_id").keyup(function() {
        var p_cat_id = $(this).val();
        var p_name = $('#p_name').val();

        fetchPackages(p_name, p_cat_id);

    });



    $("#p_cat_id").bind("change keyup", function(event) {
        var p_cat_id = $(this).val();

        var p_name = $('#p_name').val();

        fetchPackages(p_name, p_cat_id);

    });




    $("#p_name").keyup(function() {
        var p_name = $(this).val();

        var p_cat_id = $('#p_cat_id').val();

        fetchPackages(p_name, p_cat_id);

    });



    $("#p_name").bind("change keyup", function(event) {
        var p_name = $(this).val();

        var p_cat_id = $('#p_cat_id').val();

        fetchPackages(p_name, p_cat_id);

    });





    $('body').delegate('#view_package', 'click', function() {

        var title = $(this).data('title');
        var text = $(this).data('text');

        $('#title_name').html(title);
        $('#text_name').html(text);

        $('#IndexModal').show();


    });


    $('#close_up_index').click(function() {

        $('#IndexModal').hide();

    });









    $('body').delegate('#add_to_cart', 'click', function() {

        var p_name = $('#p_name').val();
        var p_cat_id = $('#p_cat_id').val();

        var id = $(this).data('id');

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{route('user.addTocart')}}",
            method: "POST",
            data: {
                id: id,
                _tokens: _tokens
            },
            success: function(data) {

                //console.log(data);

                if (data == 1) {
                    swal("Success!", "Added Successfully", "success");

                    fetchPackages(p_name, p_cat_id);
                    locationChanger();

                    Calculate();
                } else {
                    locationChanger();

                    Calculate();
                    fetchPackages(p_name, p_cat_id);
                    swal("Error!", data, "error");

                }

            }

        })


    });





    $('body').delegate('#remove_from_cart', 'click', function(event) {

        event.preventDefault();

        var id = $(this).data('id');
        var p_name = $('#p_name').val();
        var p_cat_id = $('#p_cat_id').val();


        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{route('user.removeFromcart')}}",
            method: "POST",
            data: {
                id: id,
                _tokens: _tokens
            },
            success: function(data) {

                //console.log(data);

                if (data == 1) {
                    swal("Success!", "Removed Successfully", "success");

                    fetchPackages(p_name, p_cat_id);
                    Calculate();
                } else {
                    Calculate();
                    fetchPackages(p_name, p_cat_id);
                    swal("Opps!", data, "error");

                }

            }

        })



    });









    Calculate();

    function Calculate() {


        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{route('user.Calculate')}}",
            method: "POST",
            data: {
                _tokens: _tokens
            },
            success: function(data) {

                //console.log(data);

                $('#total_amount_in_cart').empty();
                $('#total_in_cart').empty();

                $('#total_amount_in_cart').html(data.symbol + '' + data.total_amount);
                $('#total_in_cart').html(data.total_num);

            }

        })

    }





    function locationChanger() {

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{route('main.locationChanger')}}",
            method: "POST",
            data: {
                _tokens: _tokens
            },
            success: function(data) {

                //console.log(data);

            }

        })

    }







});
</script>



@include('MainInc.testify')
@endsection