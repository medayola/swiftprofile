<!doctype html>
<html lang="zxx">


<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="SwiftProfile">
    <meta name="keywords" content="SwiftProfile">
    <meta name="apple-mobile-web-app-capable" content="yes">

    <title>{{ config('app.name', 'SwiftProfile') }} | Ultimate platform to build strong profile for #Tech jobs in the
        UK, Ireland and Germany.</title>
    <!-- Favicon -->
    <link rel="shortcut icon" href="{{asset('images/favicon.png') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Plugin CSS -->
    <link href="{{asset('static/plugin/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{asset('static/plugin/font-awesome/css/all.min.css') }}" rel="stylesheet">
    <link href="{{asset('static/plugin/et-line/style.css') }}" rel="stylesheet">
    <link href="{{asset('static/plugin/themify-icons/themify-icons.css') }}" rel="stylesheet">
    <link href="{{asset('static/plugin/owl-carousel/css/owl.carousel.min.css') }}" rel="stylesheet">
    <link href="{{asset('static/plugin/magnific/magnific-popup.css') }}" rel="stylesheet">
    <style type="text/css">
    .checked {
        color: orange;
    }
    </style>
    <!-- End -->
    <!-- JavaScript Bundle with Popper -->
    <!-- CSS only -->

    <!-- Theme css -->
    <link href="{{asset('static/style/master.css') }}" rel="stylesheet">
    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-214461273-1">
    </script>
    <script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
        dataLayer.push(arguments);
    }
    gtag('js', new Date());

    gtag('config', 'UA-214461273-1');
    </script>

    <style type="text/css">
    .scrs {
        height: 400px;
        overflow-y: auto;
    }

    @media (min-height: 500px) {
        .scrs {
            height: 600px;
        }
    }

    @media (min-height: 600px) {
        .scrs {
            height: 600px;
        }
    }


    .button {
        position: fixed;
        top: 300px;
        width: 100px;
        margin-left: 80%;
    }



    .card.date {
        margin: 0px;
        width: 60px;
        text-align: center;
    }

    .card.date .month {
        padding: 2px 0px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .card.date .day {
        padding: 3px 0px;
        font-weight: 700;
        font-size: 1.5em;
    }
    </style>
    <!-- End -->

</head>

<!-- ========== Body Starts ========== -->
<!-- Body Start -->

<body data-spy="scroll" data-target="#navbar" data-offset="98">

    <!-- Loading -->
    <div id="loading">
        <div class="load-circle"><span class="one"></span></div>
    </div>
    <!-- / -->




    @include('MainInc.header')
    @yield('content')
    @include('MainInc.footer')


    <!-- Jquery -->
    <script src="{{asset('static/js/jquery-3.2.1.min.js') }}"></script>
    <script src="{{asset('static/js/jquery-migrate-3.0.0.min.js') }}"></script>
    <!-- End -->
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <!-- Plugin JS -->
    <script src="{{asset('static/plugin/appear/jquery.appear.js') }}"></script>
    <!--appear-->
    <script src="{{asset('static/plugin/bootstrap/js/popper.min.js') }}"></script>
    <!--popper-->
    <script src="{{asset('static/plugin/bootstrap/js/bootstrap.js') }}"></script>
    <!--bootstrap
   End -->
    <!-- Custom -->
    <script src="{{asset('static/js/jquery.parallax-scroll.js') }}"></script>
    <script src="{{asset('static/js/custom.js') }}"></script>
    <!-- End -->

</body>

</html>