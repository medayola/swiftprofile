@extends('layouts.app')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">{{$reg->package->p_name}}</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">Interview Prep</li>

                            </ol>
                        </nav>
                    </div>
                </div>

            </div>
        </div>


        <input type="hidden" name="brint_id" id="brint_id" value="{{$reg->brint_reg_id}}" />
        <input type="hidden" name="package_id" id="package_id" value="{{$reg->b_p_id}}" />
        <input type="hidden" name="prep_id" id="prep_id" value="{{$reg->package->interviewprep->id}}" />
        <input type="hidden" name="route" id="route" value="{{ request()->getRequestUri() }}" />

        <div class="container row">
            <div class="col-md-8"></div>
            <div class="col-md-4">
                <section class="container my-4 p-1 border rounded">
                    <!-- <form class="row g-3 align-items-end ms-auto" method="GET">
         
                <div class="col-md-4">
                    <label class="form-label">Tags</label>
                    <select class="form-select" name="tag">
                        <option value="">Select a tag...</option>
                        @foreach($tags as $tag)
                        <option value="{{ $tag->name }}" {{ request()->query('tag') == $tag->name ? 'selected' : '' }}>
                            {{ $tag->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

        
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Search</button>
                </div>
            </form> -->


                    <form class="row g-3 align-items-end ms-auto" method="GET" action="{{ url()->current() }}">
                        <!-- Preserve pagination values -->
                        <input type="hidden" name="page" value="{{ request('page', 1) }}">
                        <input type="hidden" name="question_page" value="{{ request('question_page', 1) }}">

                        <!-- Tags Dropdown -->
                        <div class="col-md-8">
                            <label class="form-label text-danger">Tags</label>
                            <select class="form-select" name="tag" onchange="this.form.submit()">
                                <option value="">Select a tag</option>
                                @foreach($tags as $tag)
                                <option value="{{ $tag->name }}" {{ request()->query('tag') == $tag->name ? 'selected' : '' }}>
                                    {{ $tag->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Search Button -->
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">Search</button>
                        </div>
                    </form>

                </section>
            </div>
        </div>





        <section class="content">

            <!-- Display Sections -->
            <?php $sec_no = ($sections->currentPage() - 1) * $sections->perPage() + 1 ?>
            @foreach ($sections as $section)
            <div class="box">
                <div class="box-header with-border bg-twitter">
                    <h4 class="box-title" style="color: #fff;">
                        <b>S{{$sec_no}}: {{$section->section_name}}</b>
                    </h4>
                </div>
                <div class="box-body">
                    <?php $q_no = ($section->questions->currentPage() - 1) * $section->questions->perPage() + 1 ?>
                    @foreach($section->questions as $question)
                    <div>
                        <h5>Q{{$q_no}}: {{$question->question}}</h5>
                    </div>

                    <!-- TEXT and VIDEO Answers Tabs -->
                    <div class="card-body">
                        <ul class="nav nav-pills nav-justified mb-3" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a class="nav-link active" data-bs-toggle="tab" href="#text-answers-{{$question->id}}" role="tab">
                                    TEXT
                                </a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" data-bs-toggle="tab" href="#video-answers-{{$question->id}}" role="tab">
                                    VIDEO
                                </a>
                            </li>
                        </ul>

                        <div class="tab-content text-muted">
                            <!-- TEXT Answers -->
                            <div class="tab-pane active show" id="text-answers-{{$question->id}}" role="tabpanel">
                                @php
                                $mainPrinted = false;
                                $altPrinted = false;
                                $main_no = 1;
                                $alt_no = 1;
                                @endphp

                                @foreach($question->text_answers as $answer)
                                @if(strtoupper($answer->type) === 'MAIN')
                                @if(!$mainPrinted)
                                <p class="text-center text-danger"><i>--------------Main Answers----------------</i></p>
                                @php $mainPrinted = true; @endphp
                                @endif
                                <p><span style="font-weight: bold;">{{$main_no}}.</span> {!! $answer->answer !!}</p>
                                @php $main_no++; @endphp
                                @else
                                @if(!$altPrinted)
                                <p class="text-center text-danger"><i>--------------ALT Answers----------------</i></p>
                                @php $altPrinted = true; @endphp
                                @endif
                                <p><span style="font-weight: bold;">{{$alt_no}}.</span> {!! $answer->answer !!}</p>
                                @php $alt_no++; @endphp
                                @endif
                                @endforeach
                            </div>



                            <!-- VIDEO Answers -->
                            <div class="tab-pane" id="video-answers-{{$question->id}}" role="tabpanel">
                                @php
                                $mainPrinted = false;
                                $altPrinted = false;
                                $main_no = 1;
                                $alt_no = 1;
                                @endphp

                                @foreach($question->video_answers as $answer)
                                @if(strtoupper($answer->type) === 'MAIN')
                                @if(!$mainPrinted)
                                <p class="text-center text-danger"><i>--------------Main Answers----------------</i></p>
                                @php $mainPrinted = true; @endphp
                                @endif
                                <div class="row">
                                    <div class="col-md-6">
                                        <p><span style="font-weight: bold;">{{$main_no}}.</span></p>
                                        <div class="embed-responsive embed-responsive-21by9">
                                            <video width="100%" height="100%" class="" poster="/images/interviewprepimage1.jpg" controls controlsList="nodownload">
                                                <source src="{{$answer->answer}}" type="video/mp4">
                                                <source src="{{$answer->answer}}" type="video/ogg">
                                                Your browser does not support the video tag.
                                            </video>
                                        </div>
                                    </div>
                                </div>
                                @php $main_no++; @endphp
                                @else
                                @if(!$altPrinted)
                                <p class="text-center text-danger"><i>--------------ALT Answers----------------</i></p>
                                @php $altPrinted = true; @endphp
                                @endif
                                <div class="row">
                                    <div class="col-md-6">
                                        <p><span style="font-weight: bold;">{{$alt_no}}.</span></p>
                                        <div class="embed-responsive embed-responsive-21by9">
                                            <video width="100%" height="100%" class="" poster="/images/interviewprepimage1.jpg" controls controlsList="nodownload">
                                                <source src="{{$answer->answer}}" type="video/mp4">
                                                <source src="{{$answer->answer}}" type="video/ogg">
                                                Your browser does not support the video tag.
                                            </video>
                                        </div>
                                    </div>
                                </div>
                                @php $alt_no++; @endphp
                                @endif
                                @endforeach
                            </div>

                        </div>
                    </div>

                    <?php $q_no++ ?>
                    @endforeach

                    <!-- Pagination for Questions -->
                    <div class="d-flex justify-content-end">
                        <!-- <p class="text-danger"><i>Questions</i></p> -->
                        <!-- {{ $section->questions->appends(['page' => $sections->currentPage()])->links() }} -->
                        {{ $section->questions->appends(['page' => request('page', 1), 'tag' => request('tag')])->links() }}
                    </div>
                </div>
            </div>
            <?php $sec_no++; ?>
            @endforeach

            <!-- Pagination for Sections -->
            <div class="d-flex flex-column align-items-end">
                <p class="text-danger"><i>Sections</i></p>
                <!-- {{ $sections->appends(['question_page' => request('question_page', 1)])->links() }} -->
                {{ $sections->appends([
    'question_page' => request('question_page', 1), 
    'tag' => request('tag')
])->links() }}
            </div>

            <!-- /.content -->



        </section>








    </div>
</div>
<!-- /.content-wrapper -->
<script type="text/javascript" src="{{asset('js/app.js')}}"></script>






<script type="text/javascript">
    $(document).ready(function() {



        var _tokens = $('input[name=_token]').val();

        savePrep();

        function savePrep() {

            var brint_id = $('#brint_id').val();
            var package_id = $('#package_id').val();
            var prep_id = $('#prep_id').val();
            var route = $('#route').val();


            $.ajax({

                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{route('user.interviewprep.save')}}",
                method: "POST",
                data: {
                    brint_id: brint_id,
                    package_id: package_id,
                    prep_id: prep_id,
                    route: route,
                    _tokens: _tokens
                },
                success: function(data) {

                    //console.log(data)


                }
            })

        }





    });
</script>

@endsection