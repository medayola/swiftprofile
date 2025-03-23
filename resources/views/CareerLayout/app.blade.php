<!doctype html>
<html lang="zxx">


<head>

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="/careers/assets/css/bootstrap.min.css">

    <link rel="stylesheet" href="/careers/assets/css/animate.min.css">

    <link rel="stylesheet" href="/careers/assets/fonts/remixicon.css">

    <link rel="stylesheet" href="/careers/assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="/careers/assets/css/owl.theme.default.min.css">

    <link rel="stylesheet" href="/careers/assets/css/metismenu.min.css">

    <link rel="stylesheet" href="/careers/assets/css/simplebar.min.css">

    <link rel="stylesheet" href="/careers/assets/css/dropzone.min.css">

    <link rel="stylesheet" href="/careers/assets/css/magnific-popup.css">

    <link rel="stylesheet" href="/careers/assets/css/odometer.min.css">

    <link rel="stylesheet" href="/careers/assets/css/meanmenu.min.css">

    <link rel="stylesheet" href="/careers/assets/css/style.css">

    <link rel="stylesheet" href="/careers/assets/css/responsive.css">

    <link rel="stylesheet" href="/careers/assets/css/theme-dark.css">


    <title>{{$title}}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{asset('images/favicon.png') }}">

</head>

<body>

    <div class="preloader">
        <div class="d-table">
            <div class="d-table-cell">
                <div class="spinner"></div>
            </div>
        </div>
    </div>

    <div class="navbar-area">
        <div class="mobile-responsive-nav">
            <div class="container-fluid">
                <div class="mobile-responsive-menu">
                    <div class="logo">
                        <a href="index.html">
                            <img src="/main/assets/img/black-logo.png" class="logo-one" alt="Logo">
                            <img src="/main/assets/img/white-logo.png" class="logo-two" alt="Logo">
                        </a>
                    </div>
                </div>
            </div>
        </div>

        @include('CareerInc.header')

        @yield('content')

        @include('CareerInc.footer')


        <script src="/careers/assets/js/jquery.min.js"></script>

        <script src="/careers/assets/js/bootstrap.bundle.min.js"></script>

        <script src="/careers/assets/js/jquery.magnific-popup.min.js"></script>

        <script src="/careers/assets/js/odometer.min.js"></script>

        <script src="/careers/assets/js/jquery.appear.min.js"></script>

        <script src="/careers/assets/js/meanmenu.min.js"></script>

        <script src="/careers/assets/js/metismenu.min.js"></script>

        <script src="/careers/assets/js/simplebar.min.js"></script>

        <script src="/careers/assets/js/dropzone.min.js"></script>

        <script src="/careers/assets/js/sticky-sidebar.min.js"></script>

        <script src="/careers/assets/js/tweenMax.min.js"></script>

        <script src="/careers/assets/js/owl.carousel.min.js"></script>

        <script src="/careers/assets/js/wow.min.js"></script>

        <script src="/careers/assets/js/jquery.ajaxchimp.min.js"></script>

        <script src="/careers/assets/js/form-validator.min.js"></script>

        <script src="/careers/assets/js/contact-form-script.js"></script>

        <script src="/careers/assets/js/custom.js"></script>
</body>


</html>