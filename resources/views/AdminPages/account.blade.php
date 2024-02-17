@extends('AdminLayouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">User</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">Details</li>

                            </ol>
                        </nav>
                    </div>
                </div>

            </div>
        </div>












        <!-- Main content -->
        <section class="content">
            <div class="row">
                <div class="col-xl-4 col-lg-5">
                    <div class="card text-center">
                        <div class="card-body">
                            <img src="{{$user->icon}}"
                                class="bg-light w-100 h-100 rounded-circle avatar-lg img-thumbnail" alt="profile-image">

                            <h4 class="mb-0 mt-2">{{$user->name}}</h4>
                            <p class="text-muted fs-14">{{$user->email}}</p>


                            <p class="">wallet: {{$symbol}}{{number_format($user->wallet,2)}}</p>

                            <div class="text-start mt-3">
                                <!--  <p class="header-title mb-2"><strong>About Me :</strong></p> -->
                                <!--   <p class="text-muted  mb-3">
                  Hi I'm Johnathn Deo,has been the industry's standard dummy text ever since the
                  1500s, when an unknown printer took a galley of type.
                </p> -->
                                <p class="text-muted mb-2 "><strong class="text-dark">Full Name :</strong> <span
                                        class="ms-2">{{$user->name}}</span></p>

                                <p class="text-muted mb-2 "><strong class="text-dark">Mobile :</strong><span
                                        class="ms-2">{{$user->phone_no}}</span></p>

                                <p class="text-muted mb-2 "><strong class="text-dark">Email :</strong> <span
                                        class="ms-2 ">{{$user->email}}</span></p>

                                <p class="text-muted mb-2 "><strong class="text-dark">Location :</strong> <span
                                        class="ms-2">{{$user->country_name}}</span></p>

                                <p class="text-muted mb-1 "><strong class="text-dark">Referral Code :</strong> <span
                                        class="ms-2">{{$user->referral_link}}</span></p>
                            </div>


                        </div> <!-- end card-body -->
                    </div> <!-- end card -->

                    <!-- Messages-->
                    <div class="card">
                        <div class="card-body bg-twitter">
                            <!--       <div class="dropdown float-end">
                <a href="#" class="dropdown-toggle no-caret" data-bs-toggle="dropdown" aria-expanded="false">
                  <i class="mdi mdi-dots-vertical"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-end"> -->
                            <!-- item-->
                            <!--  <a href="javascript:void(0);" class="dropdown-item">Settings</a> -->
                            <!-- item-->
                            <!--  <a href="javascript:void(0);" class="dropdown-item">Action</a>
                </div>
              </div> -->


                            <h4 class="header-title mb-3 text-center" style="color: #fff;">Account Settings</h4>

                            <div>

                                <form id="upload_testimony" method="POST" enctype="multipart/form-data">
                                    <div class="alert" id="message" style="display: none;"></div>
                                    {{ csrf_field() }}


                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="control-label"
                                                    style="font-weight: 700; color: #fff;">Name</label>
                                                <input type="text" name="name" id="name" class="form-control"
                                                    value="{{$user->name}}">
                                                <small style="color: #fff; font-weight: 700;"></small>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="control-label"
                                                    style="font-weight: 700; color: #fff;">Email</label>
                                                <input type="email" name="email" id="email" class="form-control"
                                                    value="{{$user->email}}">
                                                <small style="color: #fff; font-weight: 700;"></small>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="control-label" style="font-weight: 700; color: #fff;">Phone
                                                    Number</label>
                                                <input type="number" name="phone_no" id="phone_no" class="form-control"
                                                    value="{{$user->phone_no}}">
                                                <small style="color: #fff; font-weight: 700;"></small>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="control-label"
                                                    style="font-weight: 700; color: #fff;">Country</label>
                                                <select class="form-control" id="country_name" name="country_name">

                                                    <!--          <option value="">Select Your Country</option>
                                                 <option value="UK">UK</option>
                                                  <option value="IRELAND">IRELAND</option>
                                                   <option value="US">US</option>
                                                    <option value="CANADA">CANADA</option> -->

                                                </select>
                                                <small style="color: #fff; font-weight: 700;"></small>
                                            </div>
                                        </div>
                                    </div>
                                    <input type="hidden" name="my_country" id="my_country"
                                        value="{{$user->country_name}}">
                                    <input type="hidden" name="user_id" id="user_id" value="{{$user->id}}">

                                    <div class="form-group">
                                        <label for="control-label"
                                            style="font-weight: 700; color: #fff;">Password</label>
                                        <input type="password" name="password" id="password" class="form-control"
                                            placeholder="Enter Password">
                                        <small style="color: #fff; font-weight: 700;">Optional</small>
                                    </div>




                                    @if(auth()->guard('admin')->user()->type == 'Admin')

                                    <div>
                                        <div class="loader"></div>
                                        <button class="btn btn-warning" type="submit">
                                            <i class="fa fa-pencil fa-lg"></i> Update
                                        </button>


                                    </div>

                                    @else - @endif











                                </form>


                            </div>
                        </div> <!-- end card-body-->
                    </div>

                </div>

                <div class="col-xl-8 col-lg-7">
                    <div class="card bg-twitter">
                        <div class="card-body">

                            <div class="card">
                                <div class="card-body">

                                    <ul class="nav nav-pills bg-nav-pills nav-justified mb-3">
                                        <li class="nav-item">
                                            <a href="#aboutme" data-bs-toggle="tab" aria-expanded="false"
                                                class="nav-link rounded-0 active">
                                                Coupon Record
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="#timelinest" data-bs-toggle="tab" aria-expanded="true"
                                                class="nav-link rounded-0">
                                                Referral Bonus
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="#settings" data-bs-toggle="tab" aria-expanded="false"
                                                class="nav-link rounded-0">
                                                Orders
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>



                            <div class="tab-content">
                                <div class="tab-pane show active" id="aboutme">

                                    <h5 class="text-uppercase" style="color: #fff; font-weight: 500;"><i
                                            class="mdi mdi-briefcase me-1"></i>
                                        Coupon Record</h5>

                                    <div class="card">
                                        <div class="card-body">

                                            <div class="table-responsive">
                                                <table
                                                    class="table table-centered table-nowrap table-hover table-stripped"
                                                    id="coupons_datatable">
                                                    <thead>
                                                        <tr style="font-size: 11px;">
                                                            <th>#</th>
                                                            <th>Coupon ID</th>
                                                            <th>%</th>
                                                            <th>Order ID</th>
                                                            <th>Total Amount</th>
                                                            <th>Amount Paid</th>
                                                            <th>At</th>
                                                        </tr>
                                                    </thead>
                                                    <tfoot>
                                                        <tr style="font-size: 11px;">
                                                            <th>#</th>
                                                            <th>Coupon ID</th>
                                                            <th>%</th>
                                                            <th>Order ID</th>
                                                            <th>Total Amount</th>
                                                            <th>Amount Paid</th>
                                                            <th>At</th>
                                                        </tr>
                                                    </tfoot>

                                                    <tbody>
                                                        <?php $no = 1;?>
                                                        @foreach($coupon as $coup)

                                                        <tr style="font-size: 10px;">

                                                            <td>{{$no}}</td>
                                                            <td>{{$coup->code}}</td>

                                                            <td>{{$coup->percentage}}</td>
                                                            <td>{{$coup->order_unique_id}}</td>
                                                            <td> @if(auth()->guard('admin')->user()->type ==
                                                                'Admin'){{$symbol}}{{number_format($coup->total_amount)}}
                                                                @else - @endif</td>
                                                            <td> @if(auth()->guard('admin')->user()->type ==
                                                                'Admin'){{$symbol}}{{number_format($coup->amount_paid)}}
                                                                @else - @endif</td>
                                                            <td>{{date('Y-M-d', strtotime($coup->time_created))}}</td>


                                                        </tr>

                                                        <?php $no++;?>
                                                        @endforeach

                                                    </tbody>

                                                </table>
                                            </div>

                                        </div>
                                    </div>



                                </div>
                                <!-- end tab-pane
                end about me section content -->

                                <div class="tab-pane" id="timelinest">


                                    <h5 class="text-uppercase" style="color: #fff; font-weight: 500;"><i
                                            class="mdi mdi-briefcase me-1"></i>
                                        Referral Bonus</h5>

                                    <div class="card">
                                        <div class="card-body">

                                            <div class="table-responsive">
                                                <table
                                                    class="table table-centered table-nowrap table-hover table-stripped"
                                                    id="referral_datatable">
                                                    <thead>
                                                        <tr style="font-size: 11px;">
                                                            <th>#</th>
                                                            <th>User</th>
                                                            <th>%</th>
                                                            <th>Amount</th>

                                                            <th>At</th>
                                                        </tr>
                                                    </thead>
                                                    <tfoot>
                                                        <tr style="font-size: 11px;">
                                                            <th>#</th>
                                                            <th>User</th>
                                                            <th>%</th>
                                                            <th>Amount</th>

                                                            <th>At</th>
                                                        </tr>
                                                    </tfoot>

                                                    <tbody>
                                                        <?php $no = 1;?>
                                                        @foreach($referral as $ref)

                                                        <tr style="font-size: 11px;">

                                                            <td>{{$no}}</td>
                                                            <td>{{$ref->name}}</td>

                                                            <td>{{$ref->percentage}}</td>

                                                            <td> @if(auth()->guard('admin')->user()->type ==
                                                                'Admin'){{$symbol}}{{number_format($ref->amount)}} @else
                                                                - @endif</td>
                                                            <td>{{date('Y-M-d', strtotime($ref->time_created))}}</td>


                                                        </tr>

                                                        <?php $no++;?>
                                                        @endforeach

                                                    </tbody>

                                                </table>
                                            </div>

                                        </div>
                                    </div>



                                </div>
                                <!-- end timeline content-->

                                <div class="tab-pane" id="settings">


                                    <div class="box">

                                        <div class="box-body">





                                            <div class="table-responsive">
                                                <table
                                                    class="table table-centered table-nowrap table-hover table-stripped"
                                                    id="orders_datatable">
                                                    <thead>
                                                        <tr style="font-size: 11px;">
                                                            <th>#</th>

                                                            <th>Order ID</th>

                                                            <th>Total <i class="fa fa-money"
                                                                    style="color: blue; font-weight: 700;"></i></th>
                                                            <th><i class="fa fa-money"
                                                                    style="color: blue; font-weight: 700;"></i> Paid
                                                            </th>
                                                            <th><i class="fa fa-shopping-cart"
                                                                    style="color: blue; font-weight: 700;"></i></th>
                                                            <th>Status</th>
                                                            <th>Payment</th>
                                                            <th>Action</th>
                                                            <th>Date</th>
                                                        </tr>
                                                    </thead>
                                                    <tfoot>
                                                        <tr style="font-size: 11px;">
                                                            <th>#</th>

                                                            <th>Order ID</th>

                                                            <th>Total <i class="fa fa-money"
                                                                    style="color: blue; font-weight: 700;"></i></th>
                                                            <th><i class="fa fa-money"
                                                                    style="color: blue; font-weight: 700;"></i> Paid
                                                            </th>
                                                            <th><i class="fa fa-shopping-cart"
                                                                    style="color: blue; font-weight: 700;"></i></th>
                                                            <th>Status</th>
                                                            <th>Payment</th>
                                                            <th>Action</th>
                                                            <th>Date</th>
                                                        </tr>
                                                    </tfoot>
                                                    <tbody>
                                                        <?php $no = 1;?>
                                                        @foreach($orders as $order)

                                                        <tr style="font-size: 10px;">
                                                            <td>{{$no}}</td>
                                                            <td>{{$order->order_unique_id}} - <span
                                                                    class="badge badge-success">{{$order->order_payment_type}}</span>
                                                            </td>
                                                            <td> @if(auth()->guard('admin')->user()->type ==
                                                                'Admin'){{$symbol}}{{number_format($order->total_amount - $order->coupon_amount)}}
                                                                @else - @endif</td>
                                                            <td> @if(auth()->guard('admin')->user()->type ==
                                                                'Admin'){{$symbol}}{{number_format($order->amount_paid)}}
                                                                @else - @endif</td>
                                                            <td> @if(auth()->guard('admin')->user()->type ==
                                                                'Admin'){{$order->selected}} @else - @endif</td>
                                                            <td>
                                                                @if($order->order_status == 'processing')
                                                                <span class="badge badge-info">Processing</span>

                                                                @elseif($order->order_status == 'in progress')

                                                                <span class="badge badge-primary">In Progress</span>
                                                                @else
                                                                <span class="badge badge-success">Completed</span>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                @if(auth()->guard('admin')->user()->type == 'Admin')
                                                                @if($order->payment_status == 'half')
                                                                <span class="badge badge-info">Part</span>

                                                                @elseif($order->payment_status == 'first payment')
                                                                <span class="badge badge-info">First Payment</span>
                                                                @elseif($order->payment_status == 'second payment')
                                                                <span class="badge badge-info">Second Payment</span>
                                                                @elseif($order->payment_status == 'manual')
                                                                <span class="badge badge-info">Manual</span>
                                                                @elseif($order->payment_status == 'placement')
                                                                <span class="badge badge-info">Placement</span>

                                                                @else

                                                                <span class="badge badge-primary">Full Payment</span>
                                                                @endif @else - @endif
                                                            </td>
                                                            <td> @if(auth()->guard('admin')->user()->type == 'Admin')<a
                                                                    href="invoice/{{$order->order_unique_id}}"
                                                                    class="btn btn-success btn-sm btn-icon"
                                                                    title="Invoice Button" target="_blank"><i
                                                                        class="fa fa-book"></i></a> <a
                                                                    href="/admin/paymentlog/log/breakdown/{{$order->order_unique_id}}"
                                                                    class="btn btn-info btn-sm btn-icon"
                                                                    title="Payment Log Button" target="_blank"><i
                                                                        class="fa fa-money"></i></a> <a
                                                                    href="start/{{$order->order_unique_id}}"
                                                                    class="btn btn-primary btn-sm btn-icon"
                                                                    target="_blank" title="Start Button"><i
                                                                        class="fa fa-gear"></i></a>@else - @endif</td>
                                                            <td>{{date('Y-m-d',strtotime($order->created_at))}}</td>

                                                        </tr>


                                                        <?php $no++;?>
                                                        @endforeach

                                                    </tbody>

                                                </table>
                                            </div>





                                        </div>
                                    </div>

                                </div>
                                <!-- end settings content-->

                            </div> <!-- end tab-content -->
                        </div> <!-- end card body -->
                    </div> <!-- end card -->
                </div> <!-- end col -->
            </div>
            <!-- end row-->

        </section>
        <!-- /.content -->



















    </div>
</div>
<!-- /.content-wrapper -->
<script type="text/javascript" src="{{asset('js/app.js')}}"></script>
<script type="text/javascript">
$(document).ready(function() {

    function validateEmail(email) {
        var re = /\S+@\S+\.\S+/;
        return re.test(email);
    }


    var _tokens = $('input[name=_token]').val();

    $('#coupons_datatable').DataTable();
    $('#referral_datatable').DataTable();
    $('#orders_datatable').DataTable();

    var my_country = $('#my_country').val();

    $('#country_name').val(my_country);

    $('#upload_testimony').on('submit', function(event) {



        event.preventDefault();



        var name = $('#name').val();
        var email = $('#email').val();
        var phone_no = $('#phone_no').val();
        var country_name = $('#country_name').val();




        if (name == '') {

            $('#message').css('display', 'block');
            $('#message').html('Name Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else if (email == '') {

            $('#message').css('display', 'block');
            $('#message').html('Email Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else if (validateEmail(email) == false) {

            $('#message').css('display', 'block');
            $('#message').html('Invalid Email Address');
            $('#message').addClass('alert-danger');

        } else if (phone_no == '') {

            $('#message').css('display', 'block');
            $('#message').html('Phone Number Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else if (country_name == '') {

            $('#message').css('display', 'block');
            $('#message').html('Country Name Field Must not be empty');
            $('#message').addClass('alert-danger');


        } else {


            if (confirm("Are you sure?")) {

                $('#message').css('display', 'block');
                $('#message').html('processing.........');
                $('#message').addClass('alert-success');

                $('#loader').show();
                $.ajax({
                    url: "{{ route('admin.user.updateaccount') }}",
                    method: "POST",
                    data: new FormData(this),
                    dataType: 'JSON',
                    contentType: false,
                    cache: false,
                    processData: false,
                    success: function(data) {

                        console.log(data);


                        if (data == 'success') {

                            $('#loader').hide();
                            $('#message').hide();

                            swal("Success!", "Updated Successfully", "success");




                        } else {

                            $('#loader').hide();
                            $('#message').hide();

                            swal("Error!", data, "error");

                        }







                    }


                });

            }




        }


    });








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

                $('#country_name').empty();

                var e_option = '<option value="">Select Country</option>';
                $('#country_name').append(e_option);
                $.each(data, function(i, value) {

                    var country_name = '<option value="' + value.abbr + '">' + value
                        .country_name + '</option>';
                    $('#country_name').append(country_name);


                });

                $('#country_name').val(my_country);

            }

        })

    }







});
</script>




@endsection