@extends('CareerLayout.app')
@section('content')

<div class="inner-banner">
    <div class="container">
        <div class="inner-title text-center">
            <h3>{{$title}}</h3>
            <ul>
                <li>
                    <a href="/">Home</a>
                </li>
                <li>Job Detials</li>
            </ul>
        </div>
    </div>
</div>



<input type="hidden" id="job_id" name="job_id" value="{{$job->job_post_id}}" />
<input type="hidden" id="cat_id" name="cat_id" value="{{$job->job_cat_id}}" />
<input type="hidden" id="com_id" name="com_id" value="{{$company->job_company_id}}" />
<input type="hidden" id="job_link" name="job_link" value="{{$job->job_link}}" />

<div class="job-details-area pt-100 pb-70">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="find-jobs-card d-flex align-items-center box-shadow">
                    <div class="find-jobs-img">
                        <a href="javascript:void(0);">
                            <img src="{{$company->logo}}" alt="Images">
                        </a>
                    </div>
                    <div class="content">
                        <ul class="content-list">
                            @if($job->job_type != "")
                            <li class="time">{{$job->job_type}}</li>
                            @endif
                            @if($job->Exp != "")
                            <li class="freelance">Exp: {{$job->Exp}}</li>
                            @endif

                            @if($job->due_date != "")
                            @if(date('Y-m-d') < $job->due_date)
                                <li class="internship">Due: {{date('d M, Y', strtotime($job->due_date))}}</li>
                                @endif
                                @endif
                        </ul>
                        <h3>{{$job->job_title}}</h3>
                        <ul class="content-list2">
                            <li class="list-one"> {{$company->company_name}}</li>
                            <li class="list-two"><i class="ri-time-line"></i> Posted
                                {{$job->created_at->diffForHumans()}}
                            </li>
                        </ul>
                        <ul class="content-list3">
                            <li><i class="ri-briefcase-line"></i> Category : <b>{{$job->cat->category_name}}</b></li>
                            <li><i class="ri-map-pin-line"></i> Location : <b>{{$job->location}}</b></li>
                            @if($job->salary != "")
                            <li><i class="ri-currency-line"></i>Salary : <b>{{$job->salary}}</b></li>
                            @endif


                        </ul>
                    </div>
                    <div class="find-jobs-btn">
                        <a href="javascript:void(0);" class="default-btn border-radius-5" id="applyBtn">Apply Now<i
                                class="ri-send-plane-2-line"></i></a>
                    </div>
                    <!-- <button class="bookmark-btn"><i class="ri-bookmark-line"></i></button> -->
                </div>
            </div>
            <div class="col-lg-4">
                <div class="job-details-widget-side pr-20">
                    <div class="job-details-widget">
                        <h3 class="title">Job Overview</h3>
                        <div class="bar"></div>
                        <ul class="job-details-category">
                            <li>Published On: <span>{{date('d M, Y', strtotime($job->created_at))}}</span></li>
                            @if($job->vacancy != "")
                            <li>Vacancy: <span>{{$job->vacancy}}</span></li>
                            @endif
                            <li>Job Type: <span>{{$job->job_type}}</span></li>
                            @if($job->Exp != "")
                            <li>Experience: <span>{{$job->Exp}}</span></li>
                            @endif
                            <li>Job Location: <span>{{$job->location}}</span></li>
                            <li>Category: <span>{{$job->cat->category_name}}</span></li>
                            @if($job->gender != "")
                            <li>Gender: <span>{{$job->gender}}</span></li>
                            @endif
                            @if($job->due_date != "")
                            <li>Application Due: <span>{{date('d M, Y', strtotime($job->due_date))}}</span></li>
                            @endif
                        </ul>
                        <div class="job-details-social">
                            <span>Share Post:</span>
                            <ul class="social-icon">
                                <li>
                                    <a href="{{$shareLink['facebook']}}" target="_blank">
                                        <i class="ri-facebook-fill"></i>
                                    </a>
                                </li>

                                <li>
                                    <a href="{{$shareLink['whatsapp']}}" target="_blank">
                                        <i class="ri-whatsapp-fill"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{$shareLink['telegram']}}" target="_blank">
                                        <i class="ri-telegram-fill"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{$shareLink['twitter']}}" target="_blank">
                                        <i class="ri-twitter-fill"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{$shareLink['linkedin']}}" target="_blank">
                                        <i class="ri-linkedin-fill"></i>
                                    </a>
                                </li>

                            </ul>
                        </div>
                    </div>

                    <div class="job-details-widget">
                        <h3 class="title">Break Into Tech</h3>
                        <div class="bar"></div>
                        <ul class="job-details-widget-tag">
                            @foreach($packages as $pacakge)
                            <li><a href="/package/{{$pacakge->p_name}}">{{$pacakge->p_name}}</a></li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="job-details-widget">
                        <h3 class="title">Company Overview</h3>
                        <div class="bar"></div>
                        <ul class="job-details-category">
                            <li>Category: <span>{{$company->cat->category_name}}</span></li>
                            <li>Location: <span>{{$company->location}}</span></li>
                            @if($company->phone_no != "")
                            <li>Phone Number: <span>+44 7655 897987</span></li>
                            @endif

                            @if($company->email != "")
                            <li>Email: <span>{{$company->email}}</span>
                            </li>
                            @endif
                        </ul>

                        @if($company->facebook != "" || $company->instagram != "" || $company->linkedin != "" ||
                        $company->twitter != "")
                        <div class="job-details-social">
                            <span>Socials:</span>
                            <ul class="social-icon">
                                @if($company->facebook != "")
                                <li>
                                    <a href="{{$company->facebook}}" target="_blank">
                                        <i class="ri-facebook-fill"></i>
                                    </a>
                                </li>
                                @endif

                                @if($company->instagram != "")
                                <li>
                                    <a href="{{$company->instagram}}" target="_blank">
                                        <i class="ri-instagram-fill"></i>
                                    </a>
                                </li>
                                @endif

                                @if($company->twitter != "")
                                <li>
                                    <a href="{{$company->twitter}}" target="_blank">
                                        <i class="ri-twitter-fill"></i>
                                    </a>
                                </li>
                                @endif

                                @if($company->linkedin != "")
                                <li>
                                    <a href="{{$company->linkedin}}" target="_blank">
                                        <i class="ri-linkedin-fill"></i>
                                    </a>
                                </li>
                                @endif


                            </ul>
                        </div>

                        @endif

                        @if($company->website_url != "")
                        <div class="job-details-web-btn">
                            <a href="{{$company->website_url}}">{{$company->website_url}}</a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="job-details-content">
                    <div class="content mb-30">
                        {!! $job->details !!}
                    </div>


                    <div class="article-social-icon">
                        <ul class="social-icon">
                            <li class="title">Share Post</li>

                            <li>
                                <a href="{{$shareLink['facebook']}}" target="_blank">
                                    <i class="ri-facebook-fill"></i>
                                </a>
                            </li>

                            <li>
                                <a href="{{$shareLink['whatsapp']}}" target="_blank">
                                    <i class="ri-whatsapp-fill"></i>
                                </a>
                            </li>
                            <li>
                                <a href="{{$shareLink['telegram']}}" target="_blank">
                                    <i class="ri-telegram-fill"></i>
                                </a>
                            </li>
                            <li>
                                <a href="{{$shareLink['twitter']}}" target="_blank">
                                    <i class="ri-twitter-fill"></i>
                                </a>
                            </li>
                            <li>
                                <a href="{{$shareLink['linkedin']}}" target="_blank">
                                    <i class="ri-linkedin-fill"></i>
                                </a>
                            </li>

                        </ul>
                    </div>



                    <h3>Related Jobs</h3>
                    <div class="bar"></div>
                    @foreach($related_jobs as $related)
                    @if($related->job_post_id != $job->job_post_id)
                    <div class="col-lg-12">
                        <div class="recent-job-card box-shadow">
                            <div class="content">
                                <div class="recent-job-img">
                                    <a href="/job-details/{{$related->job_title}}/{{$related->job_post_id}}">
                                        <img src="{{$related->com->logo}}" alt="Images"
                                            style="width:80px; border-radius:50px;">
                                    </a>
                                </div>
                                <a href="/job-details/{{$related->job_title}}/{{$related->job_post_id}}">
                                    <h3>{{$related->job_title}}</h3>
                                </a>
                                <ul class="job-list1">
                                    <li><i class="ri-briefcase-line"></i> {{$related->cat->category_name}}</li>
                                    <li><i class="ri-time-line"></i> {{$related->created_at->diffForHumans()}}</li>
                                </ul>
                                <span><i class="ri-map-pin-line"></i> {{$related->location}}</span>
                            </div>
                            <div class="job-sub-content">
                                <ul class="job-list2">
                                    @if($related->job_type != "")
                                    <li class="time">{{$related->job_type}}</li>
                                    @endif
                                    @if($related->Exp != "")
                                    <li class="freelance">Exp: {{$related->Exp}}</li>
                                    @endif

                                    @if($related->due_date != "")
                                    @if(date('Y-m-d') < $related->due_date)
                                        <li class="internship">Due: {{date('d M, Y', strtotime($related->due_date))}}
                                        </li>
                                        @endif
                                        @endif
                                </ul>
                                @if($related->salary != "")
                                <div class="price">Salary : <b>{{$related->salary}}</div>
                                @endif

                            </div>

                        </div>
                    </div>
                    @endif
                    @endforeach

                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript" src="{{asset('js/app.js')}}"></script>
<script>
$(document).ready(function() {
    var _tokens = $('input[name=_token]').val();

    $('#applyBtn').click(function(event) {

        event.preventDefault();
        var cat_id = $('#cat_id').val();
        var com_id = $('#com_id').val();
        var job_id = $('#job_id').val();
        var job_link = $('#job_link').val();

        if (confirm("Are you sure ?")) {

            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{route('main.jobApply')}}",
                method: "POST",
                data: {
                    cat_id: cat_id,
                    com_id: com_id,
                    job_id: job_id,
                    _tokens: _tokens
                },
                success: function(data) {

                    //console.log(data);
                    if (data == 1) {
                        window.location.href = job_link;
                    } else {
                        alert(data);
                    }

                }

            })

        }


    });




});
</script>





@endsection