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

    <style>
        /* Add these basic styles to ensure components work */
        .bg-2 {
            background-color: #f8f9fa !important;
        }

        .text-brand {
            color: #2563eb !important;
        }

        .color-white {
            color: white !important;
        }

        .color-text-paragraph {
            color: #6b7280 !important;
        }

        .font-sm {
            font-size: 14px !important;
        }

        .font-lg {
            font-size: 18px !important;
        }

        .bg-brand {
            background: #2563eb !important;
        }

        .btn-default {
            background: #2563eb !important;
            color: white !important;
            border: none !important;
            padding: 12px 24px !important;
            border-radius: 8px !important;
            display: inline-block !important;
        }

        .btn-default:hover {
            background: #1d4ed8 !important;
            color: white !important;
        }

        .hover-up {
            transition: transform 0.3s ease !important;
        }

        .hover-up:hover {
            transform: translateY(-5px) !important;
        }

        .btn-shadow {
            box-shadow: 0 4px 6px rgba(37, 99, 235, 0.2) !important;
        }

        .text-small-primary {
            color: #2563eb !important;
            font-weight: 600 !important;
        }

        .text-small-primary--disk {
            background: rgba(37, 99, 235, 0.1) !important;
            padding: 4px 12px !important;
            border-radius: 20px !important;
            display: inline-block !important;
        }

        .heading-banner {
            font-size: 48px !important;
            font-weight: 700 !important;
            line-height: 1.2 !important;
        }

        .banner-description {
            font-size: 18px !important;
            color: #6b7280 !important;
        }

        /* Form styles */
        .form-input {
            width: 100% !important;
            padding: 12px 20px !important;
            border: 1px solid #e5e7eb !important;
            border-radius: 8px !important;
        }

        .mr-10 {
            margin-right: 10px !important;
        }

        .btn-find {
            width: 100% !important;
            padding: 12px !important;
        }

        /* Card styles */
        .card-grid-2 {
            background: white !important;
            border-radius: 12px !important;
            padding: 25px !important;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08) !important;
            transition: all 0.3s ease !important;
            height: 100% !important;
            position: relative !important;
        }

        .card-category {
            background: white !important;
            border-radius: 12px !important;
            padding: 25px !important;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08) !important;
            transition: all 0.3s ease !important;
            height: 100% !important;
            text-align: center !important;
        }

        .job-time {
            position: absolute !important;
            top: 20px !important;
            right: 20px !important;
            background: #10b981 !important;
            color: white !important;
            padding: 5px 12px !important;
            border-radius: 20px !important;
            font-size: 12px !important;
            font-weight: 500 !important;
        }

        .card-briefcase {
            background: rgba(37, 99, 235, 0.1) !important;
            color: #2563eb !important;
            padding: 4px 12px !important;
            border-radius: 20px !important;
            font-size: 12px !important;
            font-weight: 500 !important;
            display: inline-block !important;
            margin-right: 8px !important;
            margin-bottom: 8px !important;
        }

        .card-time {
            color: #6b7280 !important;
            font-size: 14px !important;
            display: inline-block !important;
        }

        /* Newsletter styles */
        .box-newsletter {
            border-radius: 20px !important;
            padding: 60px 40px !important;
        }

        .input-newsletter {
            padding: 12px 20px !important;
            border-radius: 8px !important;
            border: 1px solid #e5e7eb !important;
            width: 300px !important;
        }

        /* Footer styles */
        .footer {
            background: #f8f9fa !important;
            padding: 60px 0 30px !important;
        }

        .menu-footer li {
            margin-bottom: 10px !important;
        }

        .menu-footer a {
            color: #6b7280 !important;
            text-decoration: none !important;
        }

        .menu-footer a:hover {
            color: #2563eb !important;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .heading-banner {
                font-size: 32px !important;
            }

            .banner-description {
                font-size: 16px !important;
            }

            .form-find .mr-10 {
                margin-right: 0 !important;
                margin-bottom: 15px !important;
            }
        }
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
                                    <a class="active" href="{{ url('/') }}">Home</a>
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
                                        <li><a href="{{ url('/services') }}">Our Services</a></li>
                                        <li><a href="{{ url('/pricing') }}">Pricing Plan</a></li>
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
                    <a href="{{ url('/') }}"><img alt="jobhub" src="{{ asset('assetFront/imgs/theme/jobhub-  .svg') }}" /></a>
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

    <!-- Vendor JS-->
    <script src="{{ asset('assetFront/js/vendor/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('assetFront/js/vendor/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assetFront/js/plugins/wow.js') }}"></script>

    <!-- Template JS -->
    <script src="{{ asset('assetFront/js/main.js') }}?v=1.0"></script>

    <script>
        // Initialize WOW.js
        if (typeof WOW === 'function') {
            new WOW().init();
        }

        // Simple check for asset loading
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM loaded');
            console.log('CSS loaded:', document.styleSheets.length > 0);
        });
    </script>

    @stack('scripts')
</body>
</html>
