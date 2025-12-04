<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8" />
    <title>@yield('title', 'Jobhub - Job Board HTML Website Template')</title>
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <meta name="description" content="@yield('description', '')" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta property="og:title" content="" />
    <meta property="og:type" content="" />
    <meta property="og:url" content="" />
    <meta property="og:image" content="" />

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assetFront/imgs/theme/favicon.svg') }}" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- JobHub Template CSS -->
    <link rel="stylesheet" href="{{ asset('assetFront/css/plugins/animate.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assetFront/css/main.css') }}?v=1.0" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Job Details Page Styles */
        .section-4 {
            padding: 40px 0;
            background: #f8f9fa;
        }

        .bg-2 {
            background-color: #f8f9fa !important;
        }

        .job_details_area {
            margin-top: 30px;
        }

        .job_details_header {
            padding: 30px;
            border-bottom: 1px solid #eee;
        }

        .white-bg {
            background: white !important;
        }

        .single_jobs {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .jobs_left {
            display: flex;
            align-items: center;
        }

        .jobs_conetent h4 {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 10px;
            color: #333;
        }

        .links_locat {
            display: flex;
            gap: 20px;
            margin-top: 10px;
        }

        .location p {
            margin: 0;
            color: #666;
        }

        .location i {
            margin-right: 5px;
            color: #2563eb;
        }

        .jobs_right .apply_now {
            position: relative;
        }

        .heart_mark {
            font-size: 24px;
            color: #ff4757;
            text-decoration: none;
        }

        .heart_mark:hover {
            color: #ff2e43;
        }

        .saved-job .heart_mark i {
            color: #ff4757;
        }

        .descript_wrap {
            padding: 30px;
        }

        .single_wrap {
            margin-bottom: 30px;
        }

        .single_wrap h4 {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 15px;
            color: #333;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 8px;
        }

        .single_wrap p {
            color: #555;
            line-height: 1.8;
        }

        .border-bottom {
            border-bottom: 1px solid #eee;
            margin: 20px 0;
        }

        .job_sumary {
            padding: 0;
        }

        .summery_header {
            padding: 0 30px;
            border-bottom: 1px solid #eee;
        }

        .summery_header h3 {
            font-size: 20px;
            font-weight: 600;
            color: #333;
        }

        .job_content {
            padding: 20px 30px;
        }

        .job_content ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .job_content ul li {
            padding: 10px 0;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            justify-content: space-between;
        }

        .job_content ul li:last-child {
            border-bottom: none;
        }

        .job_content ul li span {
            color: #2563eb;
            font-weight: 500;
        }

        .card {
            border: none !important;
            border-radius: 12px !important;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08) !important;
            margin-bottom: 30px;
        }

        .shadow {
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08) !important;
        }

        .border-0 {
            border: none !important;
        }

        .btn {
            padding: 10px 25px !important;
            border-radius: 8px !important;
            font-weight: 500 !important;
            transition: all 0.3s !important;
        }

        .btn-primary {
            background: #2563eb !important;
            border-color: #2563eb !important;
        }

        .btn-primary:hover {
            background: #1d4ed8 !important;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: #6c757d !important;
            border-color: #6c757d !important;
        }

        .btn-secondary:hover {
            background: #5a6268 !important;
            transform: translateY(-2px);
        }

        .btn.disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .breadcrumb {
            background: white !important;
            border-radius: 8px !important;
            padding: 15px 20px !important;
            margin-bottom: 0 !important;
        }

        .breadcrumb-item a {
            color: #2563eb !important;
            text-decoration: none;
        }

        .breadcrumb-item a:hover {
            text-decoration: underline;
        }

        .breadcrumb-item i {
            margin-right: 5px;
        }

        .table {
            width: 100%;
            margin-bottom: 0;
        }

        .table th {
            background: #f8f9fa;
            font-weight: 600;
            color: #333;
        }

        .table td, .table th {
            padding: 12px 15px;
            border-color: #eee;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .jobs_conetent h4 {
                font-size: 20px;
            }

            .single_jobs {
                flex-direction: column;
                align-items: flex-start;
            }

            .jobs_right {
                margin-top: 15px;
            }

            .links_locat {
                flex-direction: column;
                gap: 10px;
            }

            .job_details_header, .descript_wrap {
                padding: 20px;
            }
        }

        /* Add these global styles for consistency */
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            color: #333;
            line-height: 1.6;
        }

        h1, h2, h3, h4, h5, h6 {
            color: #333;
            font-weight: 600;
        }

        a {
            color: #2563eb;
            text-decoration: none;
        }

        a:hover {
            color: #1d4ed8;
        }

        .container {
            max-width: 1200px;
        }

        .pt-5 { padding-top: 3rem !important; }
        .pb-5 { padding-bottom: 3rem !important; }
        .pt-4 { padding-top: 1.5rem !important; }
        .pb-4 { padding-bottom: 1.5rem !important; }
        .pt-3 { padding-top: 1rem !important; }
        .pb-3 { padding-bottom: 1rem !important; }
        .mt-4 { margin-top: 1.5rem !important; }
        .mb-4 { margin-bottom: 1.5rem !important; }
        .mb-0 { margin-bottom: 0 !important; }
        .text-end { text-align: right !important; }
        .d-flex { display: flex !important; }
        .justify-content-between { justify-content: space-between !important; }
        .align-items-center { align-items: center !important; }
        .shadow { box-shadow: 0 2px 15px rgba(0,0,0,0.08) !important; }
        .border-0 { border: none !important; }
    </style>

    @stack('styles')
</head>

<body>
    <!-- Preloader Start -->
    <div id="preloader-active">
        <div class="preloader d-flex align-items-center justify-content-center">
            <div class="preloader-inner position-relative">
                <div class="text-center">
                    <img src="{{ asset('assetFront/imgs/theme/loading.gif') }}" alt="jobhub" />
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
                        <a href="{{ url('/jobs') }}" class="inline-block px-5 py-1.5 text-[#1b1b18] border-[#19140035] hover:border-[#1915014a] border rounded-sm text-sm leading-normal transition-colors">
                            Dashboard
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="inline-block px-5 py-1.5 bg-[#1b1b18] hover:bg-black text-white border border-black hover:border-black rounded-sm text-sm leading-normal transition-colors">
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="inline-block px-5 py-1.5 text-[#1b1b18] border border-transparent hover:border-[#19140035] rounded-sm text-sm leading-normal transition-colors">
                            Log in
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="inline-block px-5 py-1.5 text-[#1b1b18] border-[#19140035] hover:border-[#1915014a] border rounded-sm text-sm leading-normal transition-colors">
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
                        <a href="{{ url('/') }}" class="d-flex">
                            <img alt="jobhub" src="{{ asset('assetFront/imgs/theme/jobhub-logo.svg') }}" />
                        </a>
                    </div>
                    <div class="header-nav">
                        <nav class="nav-main-menu d-none d-xl-block">
                            <ul class="main-menu">
                                <li class="has-children">
                                    <a href="{{ url('/') }}">Home</a>
                                </li>
                                <li class="has-children">
                                    <a href="{{ url('/jobs') }}">Browse Jobs</a>
                                </li>
                                <li class="has-children">
                                    <a href="{{ url('/employers') }}">Employers</a>
                                </li>
                                <li class="has-children">
                                    <a href="{{ url('/candidates') }}">Candidates</a>
                                </li>
                                <li class="has-children">
                                    <a href="#">Blog</a>
                                </li>
                                <li class="has-children">
                                    <a href="#">Pages</a>
                                    <ul class="sub-menu">
                                        <li><a href="{{ url('/about') }}">About Us</a></li>
                                        <li><a href="{{ url('/contact') }}">Contact Us</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
                <div class="header-right">
                    <div class="block-signin">
                        @auth
                            <a href="{{ url('/jobs') }}" class="btn btn-default btn-shadow ml-40 hover-up">
                                <i class="fas fa-user mr-5"></i> Dashboard
                            </a>
                        @else
                            <a href="{{ url('/login') }}" class="btn btn-default btn-shadow ml-40 hover-up">Sign in</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer mt-50">
        <div class="container">
            <div class="row">
                <div class="col-md-4 col-sm-12">
                    <a href="{{ url('/') }}"><img alt="jobhub" src="{{ asset('assetFront/imgs/theme/jobhub-logo.svg') }}" /></a>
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
                            <a href="#" class="icon-socials icon-facebook"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="icon-socials icon-twitter"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="icon-socials icon-instagram"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="icon-socials icon-linkedin"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- JobHub JS -->
    <script src="{{ asset('assetFront/js/vendor/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('assetFront/js/vendor/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assetFront/js/plugins/wow.js') }}"></script>

    <!-- Template JS -->
    <script src="{{ asset('assetFront/js/main.js') }}?v=1.0"></script>

    <!-- CSRF Token for AJAX -->
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
