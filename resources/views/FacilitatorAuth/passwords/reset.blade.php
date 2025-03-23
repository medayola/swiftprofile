<!DOCTYPE html>
<html lang="en">


<head>
  <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
   <link rel="icon" href="{{asset('images/favicon.png') }}">
    <title>SwiftProfile - {{ __('Reset Password') }} </title>
      <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Vendors Style-->
    <link rel="stylesheet" href="{{asset('src/css/vendors_css.css') }}">
      
    <!-- Style-->  
    <link rel="stylesheet" href="{{asset('src/css/style.css') }}">
    <link rel="stylesheet" href="{{asset('src/css/skin_color.css') }}">    

</head>
    
<body class="hold-transition theme-primary bg-img" style="background-image: url(../../../images/auth-bg/bg-15.png)">
    
    <div class="container h-p100">
        <div class="row align-items-center justify-content-md-center h-p100">   
            
            <div class="col-12">
                <div class="row justify-content-center g-0">
                    <div class="col-lg-5 col-md-5 col-12">
                        <div class="bg-white rounded10 shadow-lg">
                            <div class="content-top-agile p-20 pb-0">
                                <h2 class="text-primary fw-600">{{ __('Reset Password') }}</h2>
                                                       
                            </div>
                            <div class="p-40">
                                <form method="POST" action="{{ route('facilitator.password.request') }}" aria-label="{{ __('Reset Password') }}">

                      
 @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
                        @csrf

                        <input type="hidden" name="token" value="{{ $token }}">

                                    <div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
                                      <label for="email" class="col-form-label text-md-right">{{ __('E-Mail Address') }}</label>
                                        <div class="input-group mb-3">
                                            <span class="input-group-text bg-transparent"><i class="text-fade ti-user"></i></span>
                                            <input type="email" class="form-control ps-15 bg-transparent" placeholder="Email Address" id="email" name="email" value="{{ old('email') }}" >
                                               
                       
                                        </div>

                                         @if ($errors->has('email'))
                                    <div class="alert alert-danger" role="alert">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </div>
                                @endif
                                       
                                    </div>
                                    <div class="form-group{{ $errors->has('password') ? ' has-error' : '' }}">

                                       <label for="password" class="col-md-4 col-form-label text-md-right">{{ __('Password') }}</label>
                                        <div class="input-group mb-3">
                                            <span class="input-group-text  bg-transparent"><i class="text-fade ti-lock"></i></span>
                                            <input type="password" class="form-control ps-15 bg-transparent" placeholder="Password" id="password" name="password">
                                   
                                       
                                    </div>
                                               @if ($errors->has('password'))
                                    <div class="alert alert-danger" role="alert">
                                        <strong>{{ $errors->first('password') }}</strong>
                                    </div>
                                @endif 
                                  </div>

                                     <div class="form-group">

                                       <label for="password" class="col-md-4 col-form-label text-md-right">{{ __('Confirm Password') }}</label>
                                        <div class="input-group mb-3">
                                            <span class="input-group-text  bg-transparent"><i class="text-fade ti-lock"></i></span>
                                            <input type="password" class="form-control ps-15 bg-transparent" placeholder="{{ __('Confirm Password') }}" id="password-confirm" name="password_confirmation" required >
                                   
                                       
                                    </div>
                                  
                                  </div>
                                      <div class="row">
                                        
                                        <div class="col-12 text-center">
                                          <button type="submit" class="btn btn-primary w-p100 mt-10">{{ __('Reset Password') }}</button>
                                        </div>
                                        <!-- /.col -->
                                      </div>
                                </form> 
                                <div class="text-center">
                              <p class="mt-15 mb-0 text-fade">Back to login page? <a href="/facilitator/login" class="text-primary ms-5">Login</a></p>
                                </div>
                                
                            <!--     <div class="text-center">
                                  <p class="mt-20 text-fade">- Sign With -</p>
                                  <p class="gap-items-2 mb-0">
                                      <a class="waves-effect waves-circle btn btn-social-icon btn-circle btn-facebook-light" href="#"><i class="fa fa-facebook"></i></a>
                                      <a class="waves-effect waves-circle btn btn-social-icon btn-circle btn-twitter-light" href="#"><i class="fa fa-twitter"></i></a>
                                      <a class="waves-effect waves-circle btn btn-social-icon btn-circle btn-instagram-light" href="#"><i class="fa fa-instagram"></i></a>
                                    </p>    
                                </div> -->
                            </div>                      
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Vendor JS -->
    <script src="{{asset('src/js/vendors.min.js') }}"></script>
    <script src="{{asset('src/js/pages/chat-popup.js') }}"></script>
    <script src="{{asset('assets/icons/feather-icons/feather.min.js') }}"></script>  

</body>


</html>
