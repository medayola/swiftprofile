<!-- Start Navbar Area -->
<div class="navbar-area">
    <div class="evolta-responsive-nav">
        <div class="container">
            <div class="evolta-responsive-menu">
                <div class="logo">
                    <a href="/">
                        <img src="/main/assets/img/white-logo.png" alt="logo">
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="evolta-nav">
        <div class="container-fluid">
            <nav class="navbar navbar-expand-md navbar-light">
                <a class="navbar-brand" href="/">
                    <img src="/main/assets/img/white-logo.png" alt="logo">
                </a>

                <div class="collapse navbar-collapse mean-menu" id="navbarSupportedContent">
                    <ul class="navbar-nav">

                        @if($page == 'home')
                        <li class="nav-item"><a href="/" class="nav-link active">Home</a>
                        </li>
                        @else
                        <li class="nav-item"><a href="/" class="nav-link">Home</a>
                        </li>
                        @endif


                        @if($page == 'about')
                        <li class="nav-item"><a href="/aboutus" class="nav-link active">About Us</a>

                        </li>

                        @else
                        <li class="nav-item"><a href="/aboutus" class="nav-link">About Us</a>

                        </li>

                        @endif

                        @if($page == 'services')

                        <li class="nav-item"><a href="javascript::void(0);" class="nav-link active">Services <i
                                    class="fas fa-chevron-down"></i></a>
                            <ul class="dropdown-menu">
                                <li class="nav-item"><a href="/Career Consulting" class="nav-link">Career Consulting</a>
                                </li>

                                <li class="nav-item"><a href="/Interview Preparation" class="nav-link">Interview
                                        Preparation</a>
                                </li>

                                <li class="nav-item"><a href="/Break into Tech" class="nav-link">Break into Tech</a>
                                </li>
                            </ul>
                        </li>

                        @else
                        <li class="nav-item"><a href="javascript::void(0);" class="nav-link">Services <i
                                    class="fas fa-chevron-down"></i></a>
                            <ul class="dropdown-menu">
                                <li class="nav-item"><a href="/Career Consulting" class="nav-link">Career Consulting</a>
                                </li>

                                <li class="nav-item"><a href="/Interview Preparation" class="nav-link">Interview
                                        Preparation</a>
                                </li>

                                <li class="nav-item"><a href="/Break into Tech" class="nav-link">Break into Tech</a>
                                </li>
                            </ul>
                        </li>

                        @endif

                        @if($page == 'packages')
                        <li class="nav-item"><a href="/packages" class="nav-link active">Packages</a>

                        </li>

                        @else
                        <li class="nav-item"><a href="/packages" class="nav-link">Packages</a>

                        </li>

                        @endif



                        <li class="nav-item"><a href="features.html" class="nav-link">Job Search</a></li>

                        @if($page == 'contact')
                        <li class="nav-item"><a href="/contactus" class="nav-link active">Contact</a></li>
                        @else
                        <li class="nav-item"><a href="/contactus" class="nav-link">Contact</a></li>
                        @endif

                        @guest
                        <li class="nav-item"><a href="/login" class="nav-link">Sign In</a></li>
                        @else
                        <li class="nav-item"><a href="/user/dashboard" class="nav-link">Dashboard</a></li>
                        @endguest




                    </ul>

                    <div class="others-options">
                        <a href="/user/cart" class="cart-btn"><i class="flaticon-shopping-basket"></i></a>

                        <div class="option-item"><i class="search-btn flaticon-search"></i>
                            <i class="close-btn fas fa-times"></i>

                            <div class="search-overlay search-popup">
                                <div class='search-box'>
                                    <form class="search-form">
                                        <input class="search-input" name="websearch_name" id="websearch_name"
                                            placeholder="Search" type="text">

                                        <button class="search-button" type="submit" id="websearch_btn"><i
                                                class="fas fa-search"></i></button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- 
                        <a href="contact.html" class="btn btn-primary">Free Quote</a> -->
                    </div>
                </div>
            </nav>
        </div>
    </div>
</div>
<!-- End Navbar Area -->

<script type="text/javascript" src="{{asset('js/app.js')}}"></script>
<script>
$(document).ready(function() {

    $('#websearch_btn').click(function(event) {

        event.preventDefault();

        var websearch_name = $('#websearch_name').val();

        if (websearch_name == '') {
            alert('Search field cannot be empty !!!');
        } else {
            window.location.href = "/search/" + websearch_name;
        }


    });

});
</script>