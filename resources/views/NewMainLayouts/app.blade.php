<!doctype html>
<html lang="zxx">


<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Links of CSS files -->
    <link rel="stylesheet" href="/main/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="/main/assets/css/animate.min.css">
    <link rel="stylesheet" href="/main/assets/css/fontawesome.min.css">
    <link rel="stylesheet" href="/main/assets/css/boxicons.min.css">
    <link rel="stylesheet" href="/main/assets/css/flaticon.css">
    <link rel="stylesheet" href="/main/assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="/main/assets/css/owl.theme.default.min.css">
    <link rel="stylesheet" href="/main/assets/css/magnific-popup.min.css">
    <link rel="stylesheet" href="/main/assets/css/nice-select.css">
    <link rel="stylesheet" href="/main/assets/css/meanmenu.css">
    <link rel="stylesheet" href="/main/assets/css/progresscircle.min.css">
    <link rel="stylesheet" href="/main/assets/css/odometer.min.css">
    <link rel="stylesheet" href="/main/assets/css/style.css">
    <link rel="stylesheet" href="/main/assets/css/responsive.css">
    <link rel="stylesheet" href="/main/assets/css/dark-style.css">

    <!-- Calendly link widget begin -->
    <link href="https://assets.calendly.com/assets/external/widget.css" rel="stylesheet">

    <title>{{ config('app.name', 'SwiftProfile') }} | Ultimate platform to build strong profile for #Tech jobs in the
        UK, Ireland and Germany.</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{asset('images/favicon.png') }}">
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

<body>

    <!-- Dark/Light Toggle -->
    <div class=" dark-version">
        <label id="switch" class="switch">
            <input type="checkbox" onchange="toggleTheme()" id="slider">
            <span class="slider round"></span>
        </label>
    </div>


    <!-- Start Preloader Area -->
    <div class="preloader">
        <div class="spinner"></div>
    </div>
    <!-- End Preloader Area -->

    @include('MainInc.header')

    @yield('content')

    @include('MainInc.footer')




    <div class="go-top"><i class="fas fa-arrow-up"></i><i class="fas fa-arrow-up"></i></div>

    <!-- Links of JS files -->
    <script data-cfasync="false" src="/main/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
    <script src="/main/assets/js/jquery.min.js"></script>
    <script src="/main/assets/js/bootstrap.bundle.min.js"></script>
    <script src="/main/assets/js/owl.carousel.min.js"></script>
    <script src="/main/assets/js/jquery.magnific-popup.min.js"></script>
    <script src="/main/assets/js/jquery.nice-select.min.js"></script>
    <script src="/main/assets/js/jquery.meanmenu.js"></script>
    <script src="/main/assets/js/progresscircle.min.js"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <!-- Plugin JS -->
    <script src="/main/assets/js/wow.min.js"></script>
    <script src="/main/assets/js/jquery.appear.min.js"></script>
    <script src="/main/assets/js/odometer.min.js"></script>
    <script src="/main/assets/js/jquery.ajaxchimp.min.js"></script>
    <script src="/main/assets/js/form-validator.min.js"></script>
    <script src="/main/assets/js/contact-form-script.js"></script>

    <script src="https://assets.calendly.com/assets/external/widget.js" type="text/javascript" async></script>
    <script src="/main/assets/js/main.js"></script>
</body>


</html>