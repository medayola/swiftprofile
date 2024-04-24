@extends('AdminLayouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">Dashboard</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">Overview</li>

                            </ol>
                        </nav>
                    </div>
                </div>

            </div>
        </div>


        <input type="hidden" value="{{$ng}}" id="ng_users" name="ng_users" />
        <input type="hidden" value="{{$uk}}" id="uk_users" name="uk_users" />
        <input type="hidden" value="{{$us}}" id="us_users" name="us_users" />
        <input type="hidden" value="{{$ireland}}" id="ireland_users" name="ireland_users" />
        <input type="hidden" value="{{$canada}}" id="canada_users" name="canada_users" />
        <input type="hidden" value="{{$germany}}" id="germany_users" name="germany_users" />
        <input type="hidden" value="{{$belgium}}" id="belgium_users" name="belgium_users" />
        <input type="hidden" value="{{$netherlands}}" id="netherlands_users" name="netherlands_users" />
        <input type="hidden" value="{{$overall}}" id="overall" name="overall" />
        <input type="hidden" value="{{$netherlands + $ng + $us + $uk + $ireland + $canada + $germany + $belgium}}"
            id="total_users" name="total_users" />


        <input type="hidden" value="{{$gbp}}" id="gbp" name="gbp" />
        <input type="hidden" value="{{$usd}}" id="usd" name="usd" />
        <input type="hidden" value="{{$eur}}" id="eur" name="eur" />
        <input type="hidden" value="{{$cad}}" id="cad" name="cad" />


        <!-- Main content -->
        <section class="content">

            <div class="row">
                <div class="col-md-12">
                    <canvas id="myChart" style="width:100%;max-width:90%"></canvas>
                </div>





                <div class="row" style="margin-top:50px; margin-bottom:50px;">
                    <div class="col-12">
                        <div class="box">
                            <div class="row g-0 py-2">

                                <div class="col-12 col-lg-2">
                                    <div class="box-body be-1 border-primary">
                                        <div class="flexbox mb-1">
                                            <span>
                                                <span class="icon-Tools fs-40"><span class="path1"></span><span
                                                        class="path2"></span></span><br>
                                                <a href="/admin/category/view">Categories</a>
                                            </span>
                                            <span class="text-primary fs-20"><a
                                                    href="/admin/category/view">{{number_format($category)}}</a></span>
                                        </div>
                                        <div class="progress progress-xxs mt-10 mb-0">
                                            <div class="progress-bar" role="progressbar"
                                                style="width: <?php echo $category;?>%; height: 4px;" aria-valuenow="50"
                                                aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                </div>


                                <div class="col-12 col-lg-2 hidden-down">
                                    <div class="box-body be-1 border-info">
                                        <div class="flexbox mb-1">
                                            <span>
                                                <span class="icon-Pantone fs-40"><span class="path1"></span><span
                                                        class="path2"></span></span><br>
                                                <a href="/admin/package/view">Packages</a>
                                            </span>
                                            <span class="text-info fs-20"> <a href="/admin/package/view">
                                                    {{number_format($packages)}}</a></span>
                                        </div>
                                        <div class="progress progress-xxs mt-10 mb-0">
                                            <div class="progress-bar bg-info" role="progressbar"
                                                style="width: <?php echo $packages;?>%; height: 4px;" aria-valuenow="10"
                                                aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                </div>


                                <div class="col-12 col-lg-2 d-none d-lg-block">
                                    <div class="box-body be-1 border-warning">
                                        <div class="flexbox mb-1">
                                            <span>
                                                <span class="icon-Timer fs-40"><span class="path1"></span><span
                                                        class="path2"></span><span class="path3"></span></span><br>
                                                <a href="/admin/calender/view">Cohorts</a>
                                            </span>
                                            <span class="text-warning fs-20"><a
                                                    href="/admin/calender/view">{{number_format($calendar)}}</a></span>
                                        </div>
                                        <div class="progress progress-xxs mt-10 mb-0">
                                            <div class="progress-bar bg-warning" role="progressbar"
                                                style="width: <?php echo $calendar;?>%; height: 4px;" aria-valuenow="65"
                                                aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                </div>


                                <div class="col-12 col-lg-2 d-none d-lg-block">
                                    <div class="box-body be-1 border-danger">
                                        <div class="flexbox mb-1">
                                            <span>
                                                <span class="icon-Airplay-video fs-40"><span class="path1"></span><span
                                                        class="path2"></span></span><br>
                                                <a href="javascript:void(0);">Videos</a>
                                            </span>
                                            <span class="text-danger fs-20"><a
                                                    href="javascript:void(0);">{{number_format($videos)}}</a></span>
                                        </div>
                                        <div class="progress progress-xxs mt-10 mb-0">
                                            <div class="progress-bar bg-danger" role="progressbar"
                                                style="width: <?php echo $videos;?>%; height: 4px;" aria-valuenow="40"
                                                aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                </div>


                                <div class="col-12 col-lg-2 d-none d-lg-block">
                                    <div class="box-body be-1 border-dark">
                                        <div class="flexbox mb-1">
                                            <span>
                                                <span class="icon-Ticket fs-40"><span class="path1"></span><span
                                                        class="path2"></span></span><br>
                                                <a href="javascript:void(0);">Certificates</a>
                                            </span>
                                            <span class="text-dark fs-20"><a
                                                    href="javascript:void(0);">{{number_format($cert)}}</a></span>
                                        </div>
                                        <div class="progress progress-xxs mt-10 mb-0">
                                            <div class="progress-bar bg-dark" role="progressbar"
                                                style="width: <?php echo $cert;?>%; height: 4px;" aria-valuenow="40"
                                                aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                </div>



                                <div class="col-12 col-lg-2 d-none d-lg-block">
                                    <div class="box-body">
                                        <div class="flexbox mb-1">
                                            <span>
                                                <span class="icon-Sale fs-40"><span class="path1"></span><span
                                                        class="path2"></span></span><br>
                                                <a href="/admin/packages/record">Orders</a>
                                            </span>
                                            <span class="text-success fs-20"><a
                                                    href="/admin/packages/record">{{number_format($orders)}}</a></span>
                                        </div>
                                        <div class="progress progress-xxs mt-10 mb-0">
                                            <div class="progress-bar bg-success" role="progressbar"
                                                style="width: <?php echo $orders;?>%; height: 4px;" aria-valuenow="40"
                                                aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                </div>


                            </div>
                        </div>
                    </div>
                    <!-- /.col -->

                </div>
                <!-- /.row -->





                <div class="col-md-12">
                    <canvas id="myorderChart" style="width:100%;max-width:90%"></canvas>
                </div>











                <!-- 
                Ending -->
            </div>
    </div>





    <script type="text/javascript" src="{{asset('js/app.js')}}"></script>

    <!-- <script type="text/javascript"
                src="{{asset('assets/vendor_components/apexcharts-bundle/dist/apexcharts.js')}}"></script>

            <script type="text/javascript" src="{{asset('src/js/pages/chart-widgets.js')}}"></script> -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js">
    </script>
    <script>
    $('document').ready(function() {

        function numberWithCommas(x) {
            return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        }

        var ng_users = $('#ng_users').val();
        var uk_users = $('#uk_users').val();
        var us_users = $('#us_users').val();
        var ireland_users = $('#ireland_users').val();
        var canada_users = $('#canada_users').val();
        var total_users = $('#total_users').val();
        var belgium_users = $('#belgium_users').val();
        var netherlands_users = $('#netherlands_users').val();
        var overall = $('#overall').val();
        var germany_users = $('#germany_users').val();



        const xValues = ["United Kingdom", "United State", "Nigeria", "Ireland", "Canada", "Germany",
            "Belgium", "Netherlands"
        ];
        const yValues = [uk_users, us_users, ng_users, ireland_users, canada_users, germany_users,
            germany_users, belgium_users
        ];
        const barColors = ["#00308F", "#AA0000", "#32de84", "#FFBF00", "#D80621", "#000000", "#FFCD00",
            "#003DA5"
        ];

        new Chart("myChart", {
            type: "bar",
            data: {
                labels: xValues,
                datasets: [{
                    backgroundColor: barColors,
                    data: yValues
                }]
            },
            options: {
                legend: {
                    display: false
                },
                title: {
                    display: true,
                    text: "Users Overview - " + overall + " (" + numberWithCommas(total_users) + ")"
                }
            }
        });




        ////////////////

        var gbp = $('#gbp').val();
        var usd = $('#usd').val();
        var eur = $('#eur').val();
        var cad = $('#cad').val();
        //var test = '6,000';

        const xValuesorder = ["GBP", "USD", "EUR", "CAD"];
        const yValuesorder = [gbp, usd, eur, cad];
        const barColorsorder = [
            "#00308F",
            "#AA0000",
            "#000000",
            "#D80621"
        ];

        new Chart("myorderChart", {
            type: "pie",
            data: {
                labels: xValuesorder,
                datasets: [{
                    backgroundColor: barColorsorder,
                    data: yValuesorder
                }]
            },
            options: {
                title: {
                    display: true,
                    text: "Orders/Sales Overview - " + overall
                }
            }
        });




    });
    </script>
    @endsection