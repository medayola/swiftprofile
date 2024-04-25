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
                                <li class="breadcrumb-item" aria-current="page"><button ctype="button"
                                        class="btn btn-success btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#bs-example-modal-sm">Filter</button></li>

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



        <input type="hidden" value="{{$ng_orders}}" id="ng_orders" name="ng_orders" />
        <input type="hidden" value="{{$uk_orders}}" id="uk_orders" name="uk_orders" />
        <input type="hidden" value="{{$us_orders}}" id="us_orders" name="us_orders" />
        <input type="hidden" value="{{$ireland_orders}}" id="ireland_orders" name="ireland_orders" />
        <input type="hidden" value="{{$belgium_orders}}" id="belgium_orders" name="belgium_orders" />
        <input type="hidden" value="{{$germany_orders}}" id="germany_orders" name="germany_orders" />
        <input type="hidden" value="{{$canada_orders}}" id="canada_orders" name="canada_orders" />
        <input type="hidden" value="{{$netherlands_orders}}" id="netherlands_orders" name="netherlands_orders" />
        <input type="hidden" value="{{$orders}}" id="total_orders" name="total_orders" />


        <input type="hidden" value="{{$years}}" id="years" name="years" />
        <input type="hidden" value="{{$years_total}}" id="years_total" name="years_total" />

        <input type="hidden" value="{{$one}}" id="one" name="one" />
        <input type="hidden" value="{{$two}}" id="two" name="two" />
        <input type="hidden" value="{{$three}}" id="three" name="three" />
        <input type="hidden" value="{{$four}}" id="four" name="four" />


        <input type="hidden" value="{{$jan}}" id="jan" name="jan" />
        <input type="hidden" value="{{$feb}}" id="feb" name="feb" />
        <input type="hidden" value="{{$mar}}" id="mar" name="mar" />
        <input type="hidden" value="{{$apr}}" id="apr" name="apr" />
        <input type="hidden" value="{{$may}}" id="may" name="may" />
        <input type="hidden" value="{{$jun}}" id="jun" name="jun" />
        <input type="hidden" value="{{$jul}}" id="jul" name="jul" />
        <input type="hidden" value="{{$aug}}" id="aug" name="aug" />
        <input type="hidden" value="{{$sep}}" id="sep" name="sep" />
        <input type="hidden" value="{{$oct}}" id="oct" name="oct" />
        <input type="hidden" value="{{$nov}}" id="nov" name="nov" />
        <input type="hidden" value="{{$dec}}" id="dec" name="dec" />
        <input type="hidden" value="{{$alt_overall}}" id="alt_overall" name="alt_overall" />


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




                <div class="row">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <!-- <div class=" col-md-3">
                                </div> -->
                                <div class="col-md-5">
                                    <div id="myPlot" style="width:100%;max-width:100%"></div>

                                    <!-- <div class="col-xl-6 col-12">
                            <div class="box">
                                <div class="box-header with-border">
                                    <h4 class="box-title">Bar Chart</h4>
                                </div>
                                <div class="box-body">
                                    <div id="bar-chart" style="height: 300px;"></div>
                                </div>
                            </div>
                        </div> -->

                                    <!-- <canvas id="myChartyears" style="width:100%;max-width:90%"></canvas> -->
                                </div>
                                <div class="col-md-7">
                                    <div id="myPlotmonthly" style="width:100%;max-width:100%"></div>

                                </div>
                            </div>
                        </div>
                    </div>
                    <p></p>
                    <p></p>
                    <p></p>
                    <p></p>

                    <div class="col-md-12">
                        <canvas id="myChartorders" style="width:100%;max-width:90%"></canvas>
                    </div>

                    <div style="margin-bottom:50px;"></div>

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

            <script type="text/javascript" src="{{asset('src/js/pages/chart-widgets.js')}}"></script>
            <script type="text/javascript" src="{{asset('src/js/pages/widget-flot-charts.js')}}"></script> -->

            <!-- <script type="text/javascript" src="{{asset('assets/vendor_components/Flot/jquery.flot.js')}}"></script> -->

            <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>
            <script src="https://cdn.plot.ly/plotly-latest.min.js"></script>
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
                var test = 8;


                const xValues = ["United Kingdom", "United State", "Nigeria", "Ireland", "Canada", "Germany",
                    "Belgium", "Netherlands"
                ];
                const yValues = [uk_users, us_users, ng_users, ireland_users, canada_users, germany_users,
                    belgium_users, netherlands_users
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
                            text: "Users Overview - " + overall + " (" + numberWithCommas(total_users) +
                                ")"
                        }
                    }
                });

                ///////////////////



                var ng_orders = $('#ng_orders').val();
                var uk_orders = $('#uk_orders').val();
                var us_orders = $('#us_orders').val();
                var ireland_orders = $('#ireland_orders').val();
                var canada_orders = $('#canada_orders').val();
                var total_orders = $('#total_orders').val();
                var belgium_orders = $('#belgium_orders').val();
                var netherlands_orders = $('#netherlands_orders').val();
                var overall = $('#overall').val();
                var germany_orders = $('#germany_orders').val();



                const xordersValues = ["United Kingdom", "United State", "Nigeria", "Ireland", "Canada",
                    "Germany",
                    "Belgium", "Netherlands"
                ];
                const yordersValues = [uk_orders, us_orders, ng_orders, ireland_orders, canada_orders,
                    germany_orders,
                    germany_orders, belgium_orders
                ];
                const barordersColors = ["#00308F", "#AA0000", "#32de84", "#FFBF00", "#D80621", "#000000",
                    "#FFCD00",
                    "#003DA5"
                ];

                new Chart("myChartorders", {
                    type: "bar",
                    data: {
                        labels: xordersValues,
                        datasets: [{
                            backgroundColor: barordersColors,
                            data: yordersValues
                        }]
                    },
                    options: {
                        legend: {
                            display: false
                        },
                        title: {
                            display: true,
                            text: "Orders/Sales Overview - " + overall + " (" + numberWithCommas(
                                    total_orders) +
                                ")"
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
                            text: "Revenue Overview - " + overall
                        }
                    }
                });



                /////////////


                $('#filterBtn').click(function(event) {

                    event.preventDefault();

                    var from_date = $('#from_date').val();
                    var to_date = $('#to_date').val();

                    window.location.href = "/admin/overview?from_date=" + from_date + "&to_date=" +
                        to_date;


                });





                //////////////////////
                // let years = $('#years').val();
                // let years_total = $('#years_total').val();

                let one = $('#one').val();
                let two = $('#two').val();
                let three = $('#three').val();
                let four = $('#four').val();
                //let $years = $(years);
                //alert(years)
                // if (Array.isArray(years)) {
                //     let formattedYears = years.map(year => '"' + year + '"');
                //     console.log(formattedYears); // Output: ["2021", "2022", "2023", "2024"]
                // } else {
                //     console.error('years is not an array');
                // }

                const xArray = ["2021", "2022", "2023", "2024"];
                const yArray = [one, two, three, four];

                const data = [{
                    x: xArray,
                    y: yArray,
                    type: "bar",
                    orientation: "v",
                    marker: {
                        color: "rgba(0,0,255,0.6)"
                    }
                }];

                const layout = {
                    title: "Users Overview - Yearly (" + numberWithCommas(total_users) +
                        ")"
                };

                Plotly.newPlot("myPlot", data, layout);


                ////////////////////

                let jan = $('#jan').val();
                let feb = $('#feb').val();
                let mar = $('#mar').val();
                let apr = $('#apr').val();
                let may = $('#may').val();
                let jun = $('#jun').val();
                let jul = $('#jul').val();
                let aug = $('#aug').val();
                let sep = $('#sep').val();
                let oct = $('#oct').val();
                let nov = $('#nov').val();
                let dec = $('#dec').val();
                let alt_overall = $('#alt_overall').val();

                const xArraymonthly = [jan, feb, mar, apr, may, jun, jul, aug,
                    sep,
                    oct, nov, dec
                ];
                const yArraymnthly = ["January ", "Febuary ", "March", "April", "May", "June", "July", "August",
                    "September",
                    "October", "November", "December"
                ];

                const datamonthly = [{
                    x: xArraymonthly,
                    y: yArraymnthly,
                    type: "bar",
                    orientation: "h",
                    marker: {
                        color: "rgba(255,0,0,0.6)"
                    }
                }];

                const layoutmonthly = {
                    title: "Users Overview for Year " + alt_overall
                };

                Plotly.newPlot("myPlotmonthly", datamonthly, layoutmonthly);









            });
            </script>


            <!-- <button >Small Modal</button> -->
            <!-- Full width modal -->

            <div class="modal fade" id="bs-example-modal-sm" tabindex="-1" role="dialog"
                aria-labelledby="mySmallModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-sm">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title" id="mySmallModalLabel">Filter</h4>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form>
                                <div class="form-group">
                                    <label for="control-label" style="font-weight: 700; color: #000;">From Date</label>
                                    <input type="date" name="from_date" id="from_date" class="form-control">
                                    <small style="color: #000; font-weight: 700;"></small>
                                </div>

                                <div class="form-group">
                                    <label for="control-label" style="font-weight: 700; color: #000;">To Date</label>
                                    <input type="date" name="to_date" id="to_date" class="form-control">
                                    <small style="color: #000; font-weight: 700;"></small>
                                </div>


                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-primary-light" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary" id="filterBtn">Submit</button>
                        </div>
                    </div><!-- /.modal-content -->
                </div><!-- /.modal-dialog -->
            </div><!-- /.modal -->



            @endsection