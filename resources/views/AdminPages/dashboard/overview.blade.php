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


        <!-- Main content -->
        <section class="content">

            <div class="row">
                <div class="col-md-12">
                    <canvas id="myChart" style="width:100%;max-width:90%"></canvas>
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
                    text: "Users Overview - " + overall + " (" + total_users + ")"
                }
            }
        });










    });
    </script>
    @endsection