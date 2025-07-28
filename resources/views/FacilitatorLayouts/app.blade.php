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





@include('FacilitatorInc.header')
@include('FacilitatorInc.sidebar')

     @yield('content')

@include('FacilitatorInc.footer')




  <!-- Vendor JS -->
  <script src="{{asset('src/js/vendors.min.js') }}"></script>
  <script src="{{asset('src/js/pages/chat-popup.js') }}"></script>
    <script src="{{asset('assets/icons/feather-icons/feather.min.js') }}"></script>  
    
  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script src="{{ asset('DataTables/datatables.js') }}" defer ></script>

  <!-- edulearn App -->
  <script src="{{asset('src/js/demo.js') }}"></script>
  <script src="{{asset('src/js/template.js') }}"></script>
  
  

</body>


</html>
