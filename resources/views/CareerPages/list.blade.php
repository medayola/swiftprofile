@extends('CareerLayout.app')
@section('content')

<div class="inner-banner">
    <div class="container">
        <div class="inner-title text-center">
            <h3>Career at Swiftprofile</h3>
            <ul>
                <li>
                    <a href="/">Home</a>
                </li>
                <li>Job Listing</li>
            </ul>
        </div>
    </div>
</div>




<div class="job-listing-area pt-100 pb-70">
    <div class="container">
        <div class="job-listing-top">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <div class="job-listing-form">
                        <form id="findJobsForm" method="POST" enctype="multipart/form-data">
                            <div class="row align-items-center">
                                <div class="col-lg-3 col-md-4">
                                    <div class="form-group">
                                        <input class="form-control" type="text" id="job_title" name="job_title"
                                            placeholder="Keywords / Job Title">
                                        <i class="ri-search-line"></i>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4">
                                    <div class="form-group">
                                        <input class="form-control" type="text" id="location" name="location"
                                            placeholder="City or Country">
                                        <i class="ri-map-pin-line"></i>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4">
                                    <div class="form-group select-group">
                                        <select class="form-select form-control" id="job_cat_id" name="job_cat_id">
                                            <option value="" data-display='Choose A Category'>Choose A Category</option>
                                            @foreach($categories as $cat)
                                            <option value="{{$cat->job_category_id}}">{{$cat->category_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-12">
                                    <button type="submit" class="submit-btn border-radius-5">
                                        Find Jobs
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <!-- <div class="col-lg-4">
                <div class="job-listing-side-bar">
                    <div class="job-listing-side-bar-content">
                        <h3>Create Job Alert</h3>
                        <p>Create a job alert now and never miss any job update.</p>
                        <img src="/careers/assets/images/alarm.png" alt="Images">
                        <form>
                            <div class="row align-items-center">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <input class="form-control" type="text" placeholder="Keywords / Job Title">
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12">
                                    <button type="submit" class="default-btn border-radius-5">
                                        Create Job Alert <i class="ri-briefcase-2-line"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="job-listing-widget">
                        <ul class="accordion-widget">
                            <li class="accordion-widget-item">
                                <a class="accordion-widget-title" href="javascript:void(0)">
                                    <i class="ri-arrow-down-s-line"></i>
                                    Type of Employment
                                </a>
                                <ul class="accordion-widget-content show">
                                    <li>
                                        <input id="check-f" type="checkbox" name="check">
                                        <label for="check-f">Full Time Jobs <span class="fl">10</span></label>
                                    </li>
                                    <li>
                                        <input id="check-a" type="checkbox" name="check">
                                        <label for="check-a">Part Time Jobs <span class="fl">34</span> </label>
                                    </li>
                                    <li>
                                        <input id="check-b" type="checkbox" name="check">
                                        <label for="check-b">Remote Jobs <span class="fl">14</span></label>
                                    </li>
                                    <li>
                                        <input id="check-c" type="checkbox" name="check">
                                        <label for="check-c">Internship <span class="fl">56</span> </label>
                                    </li>
                                    <li>
                                        <input id="check-d" type="checkbox" name="check">
                                        <label for="check-d">Contract <span class="fl">22</span></label>
                                    </li>
                                    <li>
                                        <input id="check-e" type="checkbox" name="check">
                                        <label for="check-e">Training Jobs <span class="fl">17</span></label>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                    <div class="job-listing-widget">
                        <ul class="accordion-widget">
                            <li class="accordion-widget-item">
                                <a class="accordion-widget-title" href="javascript:void(0)">
                                    <i class="ri-arrow-down-s-line"></i>
                                    Seniority Level
                                </a>
                                <ul class="accordion-widget-content show">
                                    <li>
                                        <input id="check-1" type="checkbox" name="check">
                                        <label for="check-1">Student Level <span class="fl">10</span></label>
                                    </li>
                                    <li>
                                        <input id="check-2" type="checkbox" name="check">
                                        <label for="check-2">Entry Level <span class="fl">34</span> </label>
                                    </li>
                                    <li>
                                        <input id="check-3" type="checkbox" name="check">
                                        <label for="check-3">Mid Level <span class="fl">14</span></label>
                                    </li>
                                    <li>
                                        <input id="check-4" type="checkbox" name="check">
                                        <label for="check-4">Senior level <span class="fl">56</span> </label>
                                    </li>
                                    <li>
                                        <input id="check-5" type="checkbox" name="check">
                                        <label for="check-5">Directors <span class="fl">22</span></label>
                                    </li>
                                    <li>
                                        <input id="check-6" type="checkbox" name="check">
                                        <label for="check-6">Vp <span class="fl">17</span></label>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                    <div class="job-listing-widget">
                        <ul class="accordion-widget">
                            <li class="accordion-widget-item">
                                <a class="accordion-widget-title" href="javascript:void(0)">
                                    <i class="ri-arrow-down-s-line"></i>
                                    Salary Range
                                </a>
                                <ul class="accordion-widget-content show">
                                    <li>
                                        <input id="check-7" type="checkbox" name="check">
                                        <label for="check-7">$1200 - $1400 <span class="fl">10</span></label>
                                    </li>
                                    <li>
                                        <input id="check-8" type="checkbox" name="check">
                                        <label for="check-8">$400 - $600 <span class="fl">34</span> </label>
                                    </li>
                                    <li>
                                        <input id="check-9" type="checkbox" name="check">
                                        <label for="check-9">$1000 - $1200 <span class="fl">14</span></label>
                                    </li>
                                    <li>
                                        <input id="check-10" type="checkbox" name="check">
                                        <label for="check-10">$800 - $1000 <span class="fl">56</span> </label>
                                    </li>
                                    <li>
                                        <input id="check-11" type="checkbox" name="check">
                                        <label for="check-11">$600 - $800 <span class="fl">22</span></label>
                                    </li>
                                    <li>
                                        <input id="check-12" type="checkbox" name="check">
                                        <label for="check-12">$200 - $400 <span class="fl">17</span></label>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                    <div class="job-listing-side-bar-content">
                        <h3>Candidate Gender</h3>
                        <form>
                            <div class="row align-items-center">
                                <div class="col-lg-12">
                                    <div class="form-group select-group">
                                        <select class="form-control form-select">
                                            <option data-display='Gender'>Gender</option>
                                            <option value="1"> Male</option>
                                            <option value="2">Female</option>
                                            <option value="3">Other</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div> -->
            <div class="col-lg-12">
                <div class="job-listing-topper">
                    <div class="row align-items-center">
                        <!-- <div class="col-lg-6">
                            <div class="job-listing-title">
                                <h3>Showing 1 – 6 of 145 results</h3>
                            </div>
                        </div> -->
                        <!-- <div class="col-lg-6">
                            <div class="job-listing-category">
                                <div class="row">
                                    <div class="col-lg-6 col-6">
                                        <div class="form-group select-group">
                                            <select class="form-select form-control">
                                                <option data-display='Sort By (Default)'>Sort By (Default)</option>
                                                <option value="1"> Top Rate</option>
                                                <option value="2">Mid Rate</option>
                                                <option value="3">Low Rated</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-6">
                                        <div class="form-group select-group">
                                            <select class="form-select form-control">
                                                <option data-display='06 Per Pages'>06 Per Pages</option>
                                                <option value="1"> 03 Per Pages</option>
                                                <option value="2">06 Per Pages</option>
                                                <option value="3">09 Per Pages</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> -->
                    </div>
                </div>
                <div class="row pt-45" id="lists">


                    <!-- <div class="col-lg-12 col-md-12 text-center">
                        <div class="pagination-area">
                            <a href="job-listing.html" class="prev page-numbers">
                                <i class="ri-arrow-left-s-line"></i>
                            </a>
                            <span class="page-numbers current" aria-current="page">1</span>
                            <a href="job-listing.html" class="page-numbers">2</a>
                            <a href="job-listing.html" class="page-numbers">3</a>
                            <a href="job-listing.html" class="next page-numbers">
                                <i class="ri-arrow-right-s-line"></i>
                            </a>
                        </div>
                    </div> -->
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript" src="{{asset('js/app.js')}}"></script>
<script>
$(document).ready(function() {

    var _tokens = $('input[name=_token]').val();

    FectchJobs();

    function FectchJobs(job_title = "", location = "", job_cat_id = "") {

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{route('main.jobSearchList')}}",
            method: "POST",
            data: {
                job_title: job_title,
                location: location,
                job_cat_id: job_cat_id,
                _tokens: _tokens
            },
            success: function(data) {

                //console.log(data);

                $('#lists').empty();

                if (data == "") {

                } else {

                    $.each(data, function(i, value) {

                        if (value.salary == "") {
                            var salary = "";
                        } else {
                            var salary = value.salary;
                        }

                        if (value.job_type == "") {
                            var job_type = "";
                        } else {
                            var job_type = '<li class="time">' + value.job_type + '</li>';;
                        }

                        if (value.Exp == "") {
                            var Exp = "";
                        } else {
                            var Exp = '<li class="freelance">Exp: ' + value.Exp + '</li>';;
                        }

                        if (value.due_date == "") {
                            var due_date = "";
                        } else {
                            var today = new Date();
                            var dd = String(today.getDate()).padStart(2, '0');
                            var mm = String(today.getMonth() + 1).padStart(2,
                                '0'); //January is 0!
                            var yyyy = today.getFullYear();

                            today = mm + '/' + dd + '/' + yyyy;
                            //alert(today)
                            if (today > value.due_date) {
                                var due_date = "";
                            } else {
                                var due_date = '<li class="urgent">Due: ' + time_ago(value
                                        .due_date) +
                                    '</li>';
                            }

                        }





                        var lists =
                            '  <div class="col-lg-6"><div class="recent-job-card box-shadow"><div class="content"><div class="recent-job-img"><a href="/job-details/' +
                            value.job_title + '/' + value.job_post_id + '"><img src="' +
                            value.com.logo +
                            '" alt="Images" style="width:80px; border-radius:50px;"></a></div><h3><a href="/job-details/' +
                            value.job_title + '/' + value.job_post_id + '">' +
                            value.job_title +
                            '</a></h3><ul class="job-list1"><li><i class="ri-briefcase-line"></i> ' +
                            value.cat.category_name +
                            ' </li><li><i class="ri-time-line"></i> ' + time_ago(value
                                .created_at) +
                            '</li></ul><span><i class="ri-map-pin-line"></i> ' +
                            value.location +
                            ' </span></div><div class="job-sub-content"><ul class="job-list2">' +
                            job_type +
                            '' + Exp +
                            '' + due_date + '</ul><div class="price">' +
                            salary + '</b></div></div></div></div>';


                        ////
                        $('#lists').append(lists);
                    });

                    ////
                }
                ////
            }
            ///
        })

    }


    $('#findJobsForm').on('submit', function(event) {

        event.preventDefault();
        var job_cat_id = $('#job_cat_id').val();
        var location = $('#location').val();
        var job_title = $('#job_title').val();

        FectchJobs(job_title, location, job_cat_id);

    })








    function time_ago(time) {

        switch (typeof time) {
            case 'number':
                break;
            case 'string':
                time = +new Date(time);
                break;
            case 'object':
                if (time.constructor === Date) time = time.getTime();
                break;
            default:
                time = +new Date();
        }
        var time_formats = [
            [60, 'seconds', 1], // 60
            [120, '1 minute ago', '1 minute from now'], // 60*2
            [3600, 'minutes', 60], // 60*60, 60
            [7200, '1 hour ago', '1 hour from now'], // 60*60*2
            [86400, 'hours', 3600], // 60*60*24, 60*60
            [172800, 'Yesterday', 'Tomorrow'], // 60*60*24*2
            [604800, 'days', 86400], // 60*60*24*7, 60*60*24
            [1209600, 'Last week', 'Next week'], // 60*60*24*7*4*2
            [2419200, 'weeks', 604800], // 60*60*24*7*4, 60*60*24*7
            [4838400, 'Last month', 'Next month'], // 60*60*24*7*4*2
            [29030400, 'months', 2419200], // 60*60*24*7*4*12, 60*60*24*7*4
            [58060800, 'Last year', 'Next year'], // 60*60*24*7*4*12*2
            [2903040000, 'years', 29030400], // 60*60*24*7*4*12*100, 60*60*24*7*4*12
            [5806080000, 'Last century', 'Next century'], // 60*60*24*7*4*12*100*2
            [58060800000, 'centuries', 2903040000] // 60*60*24*7*4*12*100*20, 60*60*24*7*4*12*100
        ];
        var seconds = (+new Date() - time) / 1000,
            token = 'ago',
            list_choice = 1;

        if (seconds == 0) {
            return 'Just now'
        }
        if (seconds < 0) {
            seconds = Math.abs(seconds);
            token = 'from now';
            list_choice = 2;
        }
        var i = 0,
            format;
        while (format = time_formats[i++])
            if (seconds < format[0]) {
                if (typeof format[2] == 'string')
                    return format[list_choice];
                else
                    return Math.floor(seconds / format[2]) + ' ' + format[1] + ' ' + token;
            }
        return time;
    }

    var aDay = 24 * 60 * 60 * 1000;
    console.log(time_ago(new Date(Date.now() - aDay)));
    console.log(time_ago(new Date(Date.now() - aDay * 2)));



})
</script>



@endsection