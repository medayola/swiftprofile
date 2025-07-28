<!DOCTYPE html>
<html lang="en">


<head>
  <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="SwiftProfile">
    <meta name="author" content="Swiftprofile">
  <link rel="shortcut icon" href="{{asset('images/favicon.png') }}">
<meta name="csrf-token" content="{{ csrf_token() }}">

          <title>{{ config('app.name', 'SwiftProfile') }} | {{$title}}</title>
  
<!--   <link
  rel="stylesheet"
  href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
  integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2LcX5EZ9D1DJ8lwTzWjv1TGz8tzt4t0Jzxr+LbTytl"
  crossorigin="anonymous"
/> -->

<!-- Bootstrap CSS -->
<!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css"> -->

<!-- Optional Bootstrap Theme -->
<!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap-theme.min.css"> -->


<link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">



  <!-- Vendors Style-->
  <link rel="stylesheet" href="{{asset('src/css/vendors_css.css') }}">
    
     <link rel="stylesheet" type="text/css" href="{{ asset('DataTables/datatables.min.css') }}">

  <!-- Style-->  
  <link rel="stylesheet" href="{{asset('src/css/style.css') }}">
  <link rel="stylesheet" href="{{asset('src/css/skin_color.css') }}">  

</head>
<body class="hold-transition light-skin sidebar-mini theme-primary fixed">
  
<div class="wrapper">
  <!-- <div id="loader"></div> -->





@include('AdminInc.header')
@include('AdminInc.sidebar')

     @yield('content')

@include('AdminInc.footer')




  <!-- Vendor JS -->
  <script src="{{asset('src/js/vendors.min.js') }}"></script>
  <script src="{{asset('src/js/pages/chat-popup.js') }}"></script>
    <script src="{{asset('assets/icons/feather-icons/feather.min.js') }}"></script>  
    
  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script src="{{ asset('DataTables/datatables.js') }}" defer ></script>


<!--   <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"
        integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj"
        crossorigin="anonymous"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-+sLIOodYLS7CIrQpBjl+C7nPvqq+FbNUBDunl/OZv93DB7Ln/533i8e/mZXLi/P+"
        crossorigin="anonymous"></script> -->

        
  <!-- edulearn App -->
  <script src="{{asset('src/js/demo.js') }}"></script>
  <script src="{{asset('src/js/template.js') }}"></script>
  
  

</body>


</html>
