@extends('FacilitatorLayouts.app')
@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <div class="container-full">
    <!-- Content Header (Page header) -->   
    <div class="content-header">
      <div class="d-flex align-items-center">
        <div class="me-auto">
          <h4 class="page-title">Videos</h4>
          <div class="d-inline-block align-items-center">
            <nav>
              <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                <li class="breadcrumb-item" aria-current="page">{{$fca->cohort->batch_name}}</li>
                <li class="breadcrumb-item" aria-current="page">{{$fca->package->p_name}}</li>
              </ol>
            </nav>
          </div>
        </div>
        
      </div>
    </div>







<!-- Main content -->
    <section class="content">
      <div class="row">






  @if(count($videos) > 0)

        @foreach($videos as $reg)
        <div class="col-xl-4 col-lg-6">
          <div class="box">
          <div class="box-header p-0">
            <div class="media-list media-list-hover">
              <a href="#" class="media media-single">
                <img class="avatar pull-left me-10" src="{{$reg->p_icon}}" alt="" />
                <div>
                  <h6 class="mb-0" style="font-size: 11px;">{{$reg->p_name}} - {{$reg->batch_name}}</h6>
                        
                </div>
              </a>
            </div>
          </div>
          <div class="box-body bg-img py-70 bar-0" style="background-image: url({{$reg->cover_image}})" data-overlay="3">
            <blockquote class="blockquote blockquote-inverse no-border no-margin">
             
                        
                      <center><a href="/facilitator/cohort/videos/watch/{{$reg->video_name}}/{{$reg->brint_video_id}}/{{$reg->order_unique_id}}" class="btn btn-primary" style="background: #0828B9; border: 1px solid #0828B9;">Watch</a></center>
                    
            </blockquote>
          </div>
          <div class="box-body">
            <h4>{{$reg->video_name}}</h4>
    
          </div>
          </div>
        </div>
        @endforeach


        @else

<!-- <center><p>You have no access to any of our videos</p></center> -->
        @endif







        


        
      </div>
    </section>
    <!-- /.content -->











    
    </div>
  </div>
  <!-- /.content-wrapper -->
  <script type="text/javascript" src="{{asset('js/app.js')}}"></script>
<script type="text/javascript">
  
  $(document).ready(function(){

    function validateEmail(email) 
    {
        var re = /\S+@\S+\.\S+/;
        return re.test(email);
    }








  });
</script>




@endsection