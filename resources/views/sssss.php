<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8" />
    <title>Jobhub - Job Board HTML Website Template</title>
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <meta name="description" content="" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta property="og:title" content="" />
    <meta property="og:type" content="" />
    <meta property="og:url" content="" />
    <meta property="og:image" content="" />
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/imgs/theme/favicon.svg') }}" />
    <!-- Template CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/animate.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}?v=1.0" />
</head>

<body>
    <!-- Preloader Start -->
    <div id="preloader-active">
        <div class="preloader d-flex align-items-center justify-content-center">
            <div class="preloader-inner position-relative">
                <div class="text-center">
                    <img src="{{ asset('assets/imgs/theme/loading.gif') }}" alt="jobhub" />
                </div>
            </div>
        </div>
    </div>

    <!-- Laravel Auth Header -->
    @if (Route::has('login'))
        <div class="w-full bg-white dark:bg-[#161615] py-2 px-4 shadow-sm">
            <div class="container mx-auto">
                <nav class="flex items-center justify-end gap-4">
                    @auth
                        <a
                            href="{{ url('/jobs') }}"
                            class="inline-block px-5 py-1.5 text-[#1b1b18] border-[#19140035] hover:border-[#1915014a] border rounded-sm text-sm leading-normal transition-colors"
                        >
                            Dashboard
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button
                                type="submit"
                                class="inline-block px-5 py-1.5 bg-[#1b1b18] hover:bg-black text-white border border-black hover:border-black rounded-sm text-sm leading-normal transition-colors"
                            >
                                Logout
                            </button>
                        </form>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="inline-block px-5 py-1.5 text-[#1b1b18] border border-transparent hover:border-[#19140035] rounded-sm text-sm leading-normal transition-colors"
                        >
                            Log in
                        </a>

                        @if (Route::has('register'))
                            <a
                                href="{{ route('register') }}"
                                class="inline-block px-5 py-1.5 text-[#1b1b18] border-[#19140035] hover:border-[#1915014a] border rounded-sm text-sm leading-normal transition-colors">
                                Register
                            </a>
                        @endif
                    @endauth
                </nav>
            </div>
        </div>
    @endif

    <header class="header sticky-bar">
        <div class="container">
            <div class="main-header">
                <div class="header-left">
                    <div class="header-logo">
                        <a href="{{ url('/') }}" class="d-flex"><img alt="jobhub" src="{{ asset('assets/imgs/theme/jobhub-logo.svg') }}" /></a>
                    </div>
                    <div class="header-nav">
                        <nav class="nav-main-menu d-none d-xl-block">
                            <ul class="main-menu">
                                <li class="has-children" >
                                    <a class="active" href="{{ url('/') }}">Home</a>
                                    <ul class="sub-menu">
                                        <li><a href="{{ url('/') }}">Home 1</a></li>
                                        <li><a href="{{ url('/home-2') }}">Home 2</a></li>
                                        <li><a href="{{ url('/home-3') }}">Home 3</a></li>
                                    </ul>
                                </li>
                                <li class="has-children" >
                                    <a href="{{ url('/jobs') }}">Browse Jobs</a>
                                    <ul class="sub-menu">
                                        <li><a href="{{ url('/jobs') }}">Job Grid</a></li>
                                        <li><a href="{{ url('/jobs-2') }}">Job Grid 2</a></li>
                                        <li><a href="{{ url('/jobs-list') }}">Job List</a></li>
                                        <li class="hr"><span></span></li>
                                        <li><a href="{{ url('/job-single') }}">Job Single 01</a></li>
                                        <li><a href="{{ url('/job-single-2') }}">Job Single 02</a></li>
                                        <li><a href="{{ url('/job-single-3') }}">Job Single 03</a></li>
                                    </ul>
                                </li>
                                <li class="has-children" >
                                    <a href="{{ url('/employers') }}">Employers</a>
                                    <ul class="sub-menu">
                                        <li><a href="{{ url('/employers') }}">Employers Grid</a></li>
                                        <li><a href="{{ url('/employers-2') }}">Employers Grid 2</a></li>
                                        <li><a href="{{ url('/employers-list') }}">Employers List</a></li>
                                        <li class="hr"><span></span></li>
                                        <li><a href="{{ url('/employer-single') }}">Employers Single 01</a></li>
                                        <li><a href="{{ url('/employer-single-2') }}">Employers Single 02</a></li>
                                    </ul>
                                </li>
                                <li class="has-children" >
                                    <a href="{{ url('/candidates') }}">Candidates</a>
                                    <ul class="sub-menu">
                                        <li><a href="{{ url('/candidates') }}">Candidates Grid</a></li>
                                        <li><a href="{{ url('/candidates-2') }}">Candidates Grid 2</a></li>
                                        <li><a href="{{ url('/candidates-list') }}">Candidates List</a></li>
                                        <li class="hr"><span></span></li>
                                        <li><a href="{{ url('/candidate-single') }}">Candidates Single 01</a></li>
                                        <li><a href="{{ url('/candidate-single-2') }}">Candidates Single 02</a></li>
                                    </ul>
                                </li>
                                <li class="has-children" >
                                    <a href="#">Blog</a>
                                    <ul class="sub-menu">
                                        <li><a href="{{ url('/blog') }}">Blog Grid</a></li>
                                        <li><a href="{{ url('/blog-2') }}">Blog Grid Sidebar</a></li>
                                        <li><a href="{{ url('/blog-list') }}">Blog List</a></li>
                                        <li class="hr"><span></span></li>
                                        <li><a href="{{ url('/blog-single') }}">Blog Single 01</a></li>
                                        <li><a href="{{ url('/blog-single-2') }}">Blog Single 02</a></li>
                                    </ul>
                                </li>
                                <li class="has-children" >
                                    <a href="#">Pages</a>
                                    <ul class="sub-menu">
                                        <li><a href="{{ url('/about') }}">About Us</a></li>
                                        <li><a href="{{ url('/services') }}">Our Services</a></li>
                                        <li><a href="{{ url('/pricing') }}">Pricing Plan</a></li>
                                        <li><a href="{{ url('/faqs') }}">FAQs</a></li>
                                        <li><a href="{{ url('/contact') }}">Contact Us</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </nav>
                        {{--  <div class="burger-icon burger-icon-white">
                            <span class="burger-icon-top"></span>
                            <span class="burger-icon-mid"></span>
                            <span class="burger-icon-bottom"></span>
                        </div>  --}}
                    </div>
                </div>
                <div class="header-right">
                    <div class="block-signin">
                        {{--  <!-- UPDATED: Apply Now button with auth check -->
                        @auth
                            <a href="{{ url('/jobs') }}" class="text-link-bd-btom hover-up">Apply Now</a>
                        @else
                            <a href="{{ route('login') }}" class="text-link-bd-btom hover-up">Apply Now</a>
                        @endauth  --}}

                        <!-- Conditional button based on auth status -->
                        @auth
                            <a href="{{ url('/jobs') }}" class="btn btn-default btn-shadow ml-40 hover-up">
                                <i class="fi fi-rr-user mr-5"></i> Dashboard
                            </a>
                        @else
                            <a href="{{ url('/login') }}" class="btn btn-default btn-shadow ml-40 hover-up">Sign in</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Mobile header update -->
    {{--  <div class="mobile-header-active mobile-header-wrapper-style perfect-scrollbar">
        <div class="mobile-header-wrapper-inner">
            <div class="mobile-header-top">
                <div class="user-account">
                    @auth
                        <img src="{{ asset('assets/imgs/avatar/ava_1.png') }}" alt="jobhub" />
                        <div class="content">
                            <h6 class="user-name">Welcome, <span class="text-brand">{{ Auth::user()->name ?? 'User' }}</span></h6>
                            <p class="font-xs text-muted">Account Dashboard</p>
                        </div>
                    @else
                        <img src="{{ asset('assets/imgs/avatar/ava_1.png') }}" alt="jobhub" />
                        <div class="content">
                            <h6 class="user-name">Welcome Guest</h6>
                            <p class="font-xs text-muted">Sign in to access more features</p>
                        </div>
                    @endauth
                </div>
                <div class="burger-icon burger-icon-white">
                    <span class="burger-icon-top"></span>
                    <span class="burger-icon-mid"></span>
                    <span class="burger-icon-bottom"></span>
                </div>
            </div>
            <div class="mobile-header-content-area">
                <div class="perfect-scroll">
                    <div class="mobile-search mobile-header-border mb-30">
                        <form action="#">
                            <input type="text" placeholder="Search for items…" />
                            <i class="fi-rr-search"></i>
                        </form>
                    </div>
                    <div class="mobile-menu-wrap mobile-header-border">
                        <!-- mobile menu start -->
                        <nav>
                            <ul class="mobile-menu font-heading">
                                <li class="has-children">
                                    <a class="active" href="{{ url('/') }}">Home</a>
                                    <ul class="sub-menu">
                                        <li><a href="{{ url('/') }}">Home 1</a></li>
                                        <li><a href="{{ url('/home-2') }}">Home 2</a></li>
                                        <li><a href="{{ url('/home-3') }}">Home 3</a></li>
                                    </ul>
                                </li>
                                <li class="has-children">
                                    <a href="{{ url('/jobs') }}">Browse Jobs</a>
                                    <ul class="sub-menu">
                                        <li><a href="{{ url('/jobs') }}">Job Grid</a></li>
                                        <li><a href="{{ url('/jobs-2') }}">Job Grid 2</a></li>
                                        <li><a href="{{ url('/jobs-list') }}">Job List</a></li>
                                        <li class="hr"><span></span></li>
                                        <li><a href="{{ url('/job-single') }}">Job Single 01</a></li>
                                        <li><a href="{{ url('/job-single-2') }}">Job Single 02</a></li>
                                        <li><a href="{{ url('/job-single-3') }}">Job Single 03</a></li>
                                    </ul>
                                </li>
                                <li class="has-children">
                                    <a href="{{ url('/employers') }}">Employers</a>
                                    <ul class="sub-menu">
                                        <li><a href="{{ url('/employers') }}">Employers Grid</a></li>
                                        <li><a href="{{ url('/employers-2') }}">Employers Grid 2</a></li>
                                        <li><a href="{{ url('/employers-list') }}">Employers List</a></li>
                                        <li class="hr"><span></span></li>
                                        <li><a href="{{ url('/employer-single') }}">Employers Single 01</a></li>
                                        <li><a href="{{ url('/employer-single-2') }}">Employers Single 02</a></li>
                                    </ul>
                                </li>
                                <li class="has-children">
                                    <a href="{{ url('/candidates') }}">Candidates</a>
                                    <ul class="sub-menu">
                                        <li><a href="{{ url('/candidates') }}">Candidates Grid</a></li>
                                        <li><a href="{{ url('/candidates-2') }}">Candidates Grid 2</a></li>
                                        <li><a href="{{ url('/candidates-list') }}">Candidates List</a></li>
                                        <li class="hr"><span></span></li>
                                        <li><a href="{{ url('/candidate-single') }}">Candidates Single 01</a></li>
                                        <li><a href="{{ url('/candidate-single-2') }}">Candidates Single 02</a></li>
                                    </ul>
                                </li>
                                <li class="has-children">
                                    <a href="#">Blog</a>
                                    <ul class="sub-menu">
                                        <li><a href="{{ url('/blog') }}">Blog Grid</a></li>
                                        <li><a href="{{ url('/blog-2') }}">Blog Grid Sidebar</a></li>
                                        <li><a href="{{ url('/blog-list') }}">Blog List</a></li>
                                        <li class="hr"><span></span></li>
                                        <li><a href="{{ url('/blog-single') }}">Blog Single 01</a></li>
                                        <li><a href="{{ url('/blog-single-2') }}">Blog Single 02</a></li>
                                    </ul>
                                </li>
                                <li class="has-children">
                                    <a href="#">Pages</a>
                                    <ul class="sub-menu">
                                        <li><a href="{{ url('/about') }}">About Us</a></li>
                                        <li><a href="{{ url('/services') }}">Our Services</a></li>
                                        <li><a href="{{ url('/pricing') }}">Pricing Plan</a></li>
                                        <li><a href="{{ url('/faqs') }}">FAQs</a></li>
                                        <li><a href="{{ url('/contact') }}">Contact Us</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </nav>
                        <!-- mobile menu end -->
                    </div>
                    <div class="mobile-account">
                        <h6 class="mb-10">Your Account</h6>
                        <ul class="mobile-menu font-heading">
                            @auth
                                <li><a href="{{ url('/dashboard') }}"><i class="fi fi-rr-dashboard mr-10"></i> Dashboard</a></li>
                                <li><a href="{{ url('/profile') }}"><i class="fi fi-rr-user mr-10"></i> Profile</a></li>
                                <li><a href="{{ url('/preferences') }}"><i class="fi fi-rr-settings mr-10"></i> Work Preferences</a></li>
                                <li><a href="{{ url('/my-jobs') }}"><i class="fi fi-rr-briefcase mr-10"></i> My Jobs</a></li>
                                <li><a href="{{ url('/settings') }}"><i class="fi fi-rr-cog mr-10"></i> Account Settings</a></li>
                                <li class="border-t mt-10 pt-10">
                                    <form method="POST" action="{{ route('logout') }}" class="inline w-full">
                                        @csrf
                                        <button type="submit" class="text-left w-full text-red-500">
                                            <i class="fi fi-rr-sign-out-alt mr-10"></i> Sign Out
                                        </button>
                                    </form>
                                </li>
                            @else
                                <li><a href="{{ route('login') }}" class="text-green-600"><i class="fi fi-rr-sign-in-alt mr-10"></i> Log in</a></li>
                                @if (Route::has('register'))
                                    <li><a href="{{ route('register') }}" class="text-blue-600"><i class="fi fi-rr-user-add mr-10"></i> Register</a></li>
                                @endif
                                <li><a href="{{ url('/guest/jobs') }}"><i class="fi fi-rr-briefcase mr-10"></i> Browse Jobs</a></li>
                                <li><a href="{{ url('/guest/employers') }}"><i class="fi fi-rr-building mr-10"></i> Browse Employers</a></li>
                            @endauth
                        </ul>
                    </div>
                    <div class="mobile-social-icon mb-50">
                        <h6 class="mb-25">Follow Us</h6>
                        <a href="#"><img src="{{ asset('assets/imgs/theme/icons/icon-facebook.svg') }}" alt="jobhub" /></a>
                        <a href="#"><img src="{{ asset('assets/imgs/theme/icons/icon-twitter.svg') }}" alt="jobhub" /></a>
                        <a href="#"><img src="{{ asset('assets/imgs/theme/icons/icon-instagram.svg') }}" alt="jobhub" /></a>
                        <a href="#"><img src="{{ asset('assets/imgs/theme/icons/icon-pinterest.svg') }}" alt="jobhub" /></a>
                        <a href="#"><img src="{{ asset('assets/imgs/theme/icons/icon-youtube.svg') }}" alt="jobhub" /></a>
                    </div>
                    <div class="site-copyright">Copyright 2022 © JobHub. <br />Designed by AliThemes.</div>
                </div>
            </div>
        </div>
    </div>  --}}
    <!--End header-->

    <!-- Content -->
    <main class="main">
        <!-- Rest of your content remains the same -->
        <section class="section-box">
            <div class="banner-hero hero-1">
                <div class="banner-inner">
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="block-banner">
                                <span class="text-small-primary text-small-primary--disk text-uppercase wow animate__animated animate__fadeInUp">Best jobs place</span>
                                <h1 class="heading-banner wow animate__animated animate__fadeInUp">The Easiest Way to Get Your New Job</h1>
                                <div class="banner-description mt-30 wow animate__animated animate__fadeInUp" data-wow-delay=".1s">Each month, more than 3 million job seekers turn to website in their search for work, making over 140,000 applications every single day</div>
                                <div class="form-find mt-60 wow animate__animated animate__fadeInUp" data-wow-delay=".2s">
                                    <form>
                                        <input type="text" class="form-input input-keysearch mr-10" placeholder="Job title, Company... " />
                                        <select class="form-input mr-10 select-active">
                                            <option value="">Location</option>
                                            <!-- Options remain the same -->
                                        </select>
                                        <button class="btn btn-default btn-find">Find now</button>
                                    </form>
                                </div>
                                <div class="list-tags-banner mt-60 wow animate__animated animate__fadeInUp" data-wow-delay=".3s">
                                    <strong>Popular Searches:</strong>
                                    <a href="#">Designer</a>, <a href="#">Developer</a>, <a href="#">Web</a>, <a href="#">Engineer</a>, <a href="#">Senior</a>,
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="banner-imgs">
                                <img alt="jobhub" src="{{ asset('assets/imgs/banner/banner.png') }}" class="img-responsive shape-1" />
                                <span class="union-icon"><img alt="jobhub" src="{{ asset('assets/imgs/banner/union.svg') }}" class="img-responsive shape-3" /></span>
                                <span class="congratulation-icon"><img alt="jobhub" src="{{ asset('assets/imgs/banner/congratulation.svg') }}" class="img-responsive shape-2" /></span>
                                <span class="docs-icon"><img alt="jobhub" src="{{ asset('assets/imgs/banner/docs.svg') }}" class="img-responsive shape-2" /></span>
                                <span class="course-icon"><img alt="jobhub" src="{{ asset('assets/imgs/banner/course.svg') }}" class="img-responsive shape-3" /></span>
                                <span class="web-dev-icon"><img alt="jobhub" src="{{ asset('assets/imgs/banner/web-dev.svg') }}" class="img-responsive shape-3" /></span>
                                <span class="tick-icon"><img alt="jobhub" src="{{ asset('assets/imgs/banner/tick.svg') }}" class="img-responsive shape-3" /></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Rest of your template continues... -->
    </main>
    <!-- End Content -->
    <!-- Footer -->
    <footer class="footer mt-50">
        <div class="container">
            <div class="row">
                <div class="col-md-4 col-sm-12">
                    <a href="{{ url('/') }}"><img alt="jobhub" src="{{ asset('assets/imgs/theme/jobhub-logo.svg') }}" /></a>
                    <div class="mt-20 mb-20">Jobhub is the heart of the design community and the best resource to discover and connect with designers and jobs worldwide.</div>
                </div>
                <div class="col-md-2 col-xs-6">
                    <h6>Company</h6>
                    <ul class="menu-footer mt-40">
                        <li><a href="{{ url('/about') }}">About us</a></li>
                        <li><a href="{{ url('/team') }}">Our Team</a></li>
                        <li><a href="{{ url('/products') }}">Products</a></li>
                        <li><a href="{{ url('/contact') }}">Contact</a></li>
                    </ul>
                </div>
                <div class="col-md-2 col-xs-6">
                    <h6>Product</h6>
                    <ul class="menu-footer mt-40">
                        <li><a href="{{ url('/features') }}">Feature</a></li>
                        <li><a href="{{ url('/pricing') }}">Pricing</a></li>
                        <li><a href="{{ url('/credit') }}">Credit</a></li>
                        <li><a href="{{ url('/faq') }}">FAQ</a></li>
                    </ul>
                </div>
                <div class="col-md-2 col-xs-6">
                    <h6>Download</h6>
                    <ul class="menu-footer mt-40">
                        <li><a href="#">iOS</a></li>
                        <li><a href="#">Android</a></li>
                        <li><a href="#">Microsoft</a></li>
                        <li><a href="#">Desktop</a></li>
                    </ul>
                </div>
                <div class="col-md-2 col-xs-6">
                    <h6>Support</h6>
                    <ul class="menu-footer mt-40">
                        <li><a href="{{ url('/privacy') }}">Privacy</a></li>
                        <li><a href="{{ url('/help') }}">Help</a></li>
                        <li><a href="{{ url('/terms') }}">Terms</a></li>
                        <li><a href="{{ url('/faq') }}">FAQ</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom mt-50">
                <div class="row">
                    <div class="col-md-6">
                        Copyright ©2021 <a href="{{ url('/') }}"><strong>Jobhub</strong></a>. All Rights Reserved
                    </div>
                    <div class="col-md-6 text-md-end text-start">
                        <div class="footer-social">
                            <a href="#" class="icon-socials icon-facebook"></a>
                            <a href="#" class="icon-socials icon-twitter"></a>
                            <a href="#" class="icon-socials icon-instagram"></a>
                            <a href="#" class="icon-socials icon-linkedin"></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- End Footer -->
    <!-- Vendor JS-->
    <script src="{{ asset('assets/js/vendor/modernizr-3.6.0.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendor/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendor/jquery-migrate-3.3.0.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendor/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/waypoints.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/wow.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/magnific-popup.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/select2.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/isotope.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/scrollup.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/swiper-bundle.min.js') }}"></script>
    <!-- Template  JS -->
    <script src="{{ asset('assets/js/main.js') }}?v=1.0"></script>
</body>

</html>
