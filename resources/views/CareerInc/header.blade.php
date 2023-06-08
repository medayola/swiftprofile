<div class="desktop-nav desktop-nav-one nav-area">
    <div class="container-fluid">
        <nav class="navbar navbar-expand-md navbar-light ">
            <a class="navbar-brand" href="/">
                <img src="/main/assets/img/black-logo.png" class="logo-one" alt="Logo">
                <img src="/main/assets/img/white-logo.png" class="logo-two" alt="Logo">
            </a>
            <div class="collapse navbar-collapse mean-menu" id="navbarSupportedContent">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a href="/" class="nav-link">
                            Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/aboutus" class="nav-link">
                            About
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="javascript:void(0);" class="nav-link">
                            Services
                            <i class="ri-arrow-down-s-line"></i>
                        </a>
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
                    <li class="nav-item">
                        <a href="/packages" class="nav-link">
                            Packages

                        </a>
                    </li>

                    <li class="nav-item active">
                        <a href="/job-search" class="nav-link">
                            Job Search

                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="/contactus" class="nav-link">
                            Contact

                        </a>
                    </li>



                </ul>
                <div class="others-options d-flex align-items-center">
                    @guest
                    <div class="optional-item">
                        <a href="/login" class="default-btn two border-radius-5">Login / Register <i
                                class="ri-user-3-line"></i></a>
                    </div>
                    @else
                    <div class="optional-item">
                        <a href="/user/dashboard" class="default-btn two border-radius-5">Dashboard <i
                                class="ri-user-3-line"></i></a>
                    </div>
                    @endguest
                    <div class="optional-item">
                        <a href="/user/cart" class="default-btn border-radius-5">Cart <i
                                class="ri-shopping-cart-2-line"></i></a>
                    </div>
                </div>
            </div>
        </nav>
    </div>
</div>
<div class="side-nav-responsive">
    <div class="container-max">
        <div class="dot-menu">
            <div class="circle-inner">
                <div class="circle circle-one"></div>
                <div class="circle circle-two"></div>
                <div class="circle circle-three"></div>
            </div>
        </div>
        <div class="container">
            <div class="side-nav-inner">
                @guest
                <div class="side-nav justify-content-center align-items-center">
                    <div class="side-nav-item">
                        <a href="/login" class="default-btn two">
                            Login / Register <i class="ri-user-3-line"></i>
                        </a>
                    </div>
                    @else
                    <div class="side-nav justify-content-center align-items-center">
                        <div class="side-nav-item">
                            <a href="/user/dashboard" class="default-btn two">
                                Dashboard <i class="ri-user-3-line"></i>
                            </a>
                        </div>
                        @endguest
                        <div class="side-nav-item">
                            <a href="/user/cart" class="default-btn">
                                Shopping-cart <i class="ri-shopping-cart-2-line"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>