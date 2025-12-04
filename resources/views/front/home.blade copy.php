@extends('front.layouts.app')

@section('content')

<!-- Hero Banner with JobHub Design -->
<section class="section-box">
    <div class="banner-hero hero-1">
        <div class="banner-inner">
            <div class="row">
                <div class="col-lg-8">
                    <div class="block-banner">
                        <span class="text-small-primary text-small-primary--disk text-uppercase wow animate__animated animate__fadeInUp">Best jobs place</span>
                        <h1 class="heading-banner wow animate__animated animate__fadeInUp">Find Your Dream Job</h1>
                        <div class="banner-description mt-30 wow animate__animated animate__fadeInUp" data-wow-delay=".1s">Thousands of jobs available. Each month, more than 3 million job seekers turn to our website in their search for work.</div>
                        <div class="banner-btn mt-30 wow animate__animated animate__fadeInUp" data-wow-delay=".2s">
                            <a href="{{ route('jobs') }}" class="btn btn-default btn-shadow hover-up">Explore Now</a>
                        </div>
                        <div class="list-tags-banner mt-40 wow animate__animated animate__fadeInUp" data-wow-delay=".3s">
                            <strong>Popular Searches:</strong>
                            <a href="{{ route('jobs') }}?keyword=Designer">Designer</a>,
                            <a href="{{ route('jobs') }}?keyword=Developer">Developer</a>,
                            <a href="{{ route('jobs') }}?keyword=Web">Web</a>,
                            <a href="{{ route('jobs') }}?keyword=Engineer">Engineer</a>,
                            <a href="{{ route('jobs') }}?keyword=Senior">Senior</a>,
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="banner-imgs">
                        <img alt="jobhub" src="{{ asset('assetFront/imgs/banner/banner.png') }}" class="img-responsive shape-1" />
                        <span class="union-icon"><img alt="jobhub" src="{{ asset('assetFront/imgs/banner/union.svg') }}" class="img-responsive shape-3" /></span>
                        <span class="congratulation-icon"><img alt="jobhub" src="{{ asset('assetFront/imgs/banner/congratulation.svg') }}" class="img-responsive shape-2" /></span>
                        <span class="docs-icon"><img alt="jobhub" src="{{ asset('assetFront/imgs/banner/docs.svg') }}" class="img-responsive shape-2" /></span>
                        <span class="course-icon"><img alt="jobhub" src="{{ asset('assetFront/imgs/banner/course.svg') }}" class="img-responsive shape-3" /></span>
                        <span class="web-dev-icon"><img alt="jobhub" src="{{ asset('assetFront/imgs/banner/web-dev.svg') }}" class="img-responsive shape-3" /></span>
                        <span class="tick-icon"><img alt="jobhub" src="{{ asset('assetFront/imgs/banner/tick.svg') }}" class="img-responsive shape-3" /></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Search Section with JobHub Design -->
<section class="section-1 py-5">
    <div class="container">
        <form action="{{ route('jobs') }}" method="get">
            <div class="form-find mt-40 wow animate__animated animate__fadeInUp">
                <div class="row">
                    <div class="col-md-4">
                        <input type="text" class="form-input input-keysearch mr-10" name="keyword" id="keyword" placeholder="Job title, Company..." />
                    </div>
                    <div class="col-md-3">
                        <input type="text" class="form-input input-keysearch mr-10" name="location" id="location" placeholder="Location" />
                    </div>
                    <div class="col-md-3">
                        <select name="category" id="category" class="form-input mr-10 select-active">
                            <option value="">Select Category</option>
                            @if($allCategories->isNotEmpty())
                               @foreach ($allCategories as $category)
                               <option value="{{ $category->id }}">{{ $category->name }}</option>
                               @endforeach
                           @endif
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-default btn-find btn-block">Search</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<!-- Popular Categories Section -->
<section class="section-2 bg-2 py-5">
    <div class="container">
        <h2 class="text-center mb-4">Popular Categories</h2>
        <div class="row pt-3">
            @if ($categories->isNotEmpty())
                @foreach ($categories as $category)
                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                    <div class="card-category hover-up">
                        <div class="card-body text-center">
                            <div class="cat-icon mb-3">
                                <i class="fi fi-rr-briefcase text-brand" style="font-size: 32px;"></i>
                            </div>
                            <a href="{{ route('jobs').'?category='.$category->id }}" class="text-dark"><h5 class="mb-2">{{ $category->name }}</h5></a>
                            <p class="text-muted mb-0">{{ $category->jobs_count ?? 0 }} Jobs Available</p>
                        </div>
                    </div>
                </div>
                @endforeach
            @endif
        </div>
    </div>
</section>

<!-- Featured Jobs Section -->
<section class="section-3 py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">Featured Jobs</h2>
            <a href="{{ route('jobs') }}" class="btn btn-link">View All <i class="fi fi-rr-arrow-right ml-2"></i></a>
        </div>

        <div class="row">
            @if ($featuredJobs->isNotEmpty())
                @foreach ($featuredJobs as $featuredJob)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card-grid-2 hover-up">
                        <div class="card-grid-2-img">
                            <div class="job-avatar">
                                <img src="{{ asset('assetFront/imgs/theme/company-icon') }}" alt="Company Logo">
                            </div>
                            <div class="job-time">Featured</div>
                        </div>
                        <div class="card-block-info">
                            <h6><a href="{{ route('jobDetail', $featuredJob->id) }}">{{ $featuredJob->title }}</a></h6>
                            <div class="mt-2">
                                <span class="card-briefcase">{{ $featuredJob->jobType->name }}</span>
                                <span class="card-time"><i class="fi fi-rr-map-marker mr-1"></i>{{ $featuredJob->location }}</span>
                            </div>
                            <p class="font-sm color-text-paragraph mt-3">{{ Str::words(strip_tags($featuredJob->description), 15) }}</p>
                            @if (!is_null($featuredJob->salary))
                            <div class="mt-3">
                                <span class="card-briefcase"><i class="fi fi-rr-money mr-1"></i>{{ $featuredJob->salary }}</span>
                            </div>
                            @endif
                            <div class="card-2-bottom mt-4">
                                <div class="row">
                                    <div class="col-12">
                                        <a href="{{ route('jobDetail', $featuredJob->id) }}" class="btn btn-default btn-shadow hover-up w-100">Apply Now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            @else
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        No featured jobs available at the moment.
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>

<!-- Latest Jobs Section -->
<section class="section-3 bg-2 py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">Latest Jobs</h2>
            <a href="{{ route('jobs') }}" class="btn btn-link">View All <i class="fi fi-rr-arrow-right ml-2"></i></a>
        </div>

        <div class="row">
            @if ($latestJobs->isNotEmpty())
                @foreach ($latestJobs as $latestJob)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card-grid-2 hover-up">
                        <div class="card-grid-2-img">
                           <div class="job-avatar">
                            <img src="{{ asset('assetFront/imgs/theme/company-icon.avif') }}"
                                alt="Company Logo"
                                style="width: 70px; height: 70px; object-fit: contain;">
                        </div>
                            <div class="job-time">New</div>
                        </div>
                        <div class="card-block-info">
                            <h6><a href="{{ route('jobDetail', $latestJob->id) }}">{{ $latestJob->title }}</a></h6>
                            <div class="mt-2">
                                <span class="card-briefcase">{{ $latestJob->jobType->name }}</span>
                                <span class="card-time"><i class="fi fi-rr-map-marker mr-1"></i>{{ $latestJob->location }}</span>
                            </div>
                            <p class="font-sm color-text-paragraph mt-3">{{ Str::words(strip_tags($latestJob->description), 15) }}</p>
                            @if (!is_null($latestJob->salary))
                            <div class="mt-3">
                                <span class="card-briefcase"><i class="fi fi-rr-money mr-1"></i>{{ $latestJob->salary }}</span>
                            </div>
                            @endif
                            <div class="card-2-bottom mt-4">
                                <div class="row">
                                    <div class="col-12">
                                        <a href="{{ route('jobDetail', $latestJob->id) }}" class="btn btn-default btn-shadow hover-up w-100">Apply Now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            @else
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        No jobs available at the moment.
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="section-box mt-50 mb-30">
    <div class="container">
        <div class="box-count">
            <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6 mb-30">
                    <div class="counter">
                        <h1 class="heading-count">3M</h1>
                        <p class="text-count">Monthly<br>Active Job Seekers</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 mb-30">
                    <div class="counter">
                        <h1 class="heading-count">140K</h1>
                        <p class="text-count">Daily<br>Applications</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 mb-30">
                    <div class="counter">
                        <h1 class="heading-count">50K+</h1>
                        <p class="text-count">Job<br>Opportunities</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 mb-30">
                    <div class="counter">
                        <h1 class="heading-count">10K+</h1>
                        <p class="text-count">Top<br>Companies</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
{{--  <section class="section-box mt-50 mb-50">
    <div class="container">
        <div class="box-newsletter bg-brand text-center">
            <h2 class="color-white mb-20">Ready to find your dream job?</h2>
            <p class="font-lg color-white mb-30">Subscribe to our newsletter and get the latest job updates</p>
            <div class="box-form-newsletter mt-30">
                <form class="form-newsletter">
                    <input type="text" class="input-newsletter" placeholder="Enter your email here">
                    <button class="btn btn-default font-heading icon-send-letter">Subscribe</button>
                </form>
            </div>
        </div>
    </div>
</section>  --}}

@endsection

@push('styles')
<style>
    /* Custom styles for JobHub integration */
    .bg-2 {
        background-color: #f8f9fa;
    }

    .card-category {
        background: white;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        height: 100%;
    }

    .card-category:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 25px rgba(0, 0, 0, 0.1);
    }

    .cat-icon {
        display: inline-block;
        width: 60px;
        height: 60px;
        line-height: 60px;
        border-radius: 50%;
        background: rgba(37, 99, 235, 0.1);
        margin-bottom: 15px;
    }

    .card-grid-2 {
        background: white;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        height: 100%;
    }

    .card-grid-2:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 25px rgba(0, 0, 0, 0.1);
    }

    .job-avatar {
        width: 50px;
        height: 50px;
        border-radius: 8px;
        overflow: hidden;
        margin-bottom: 15px;
    }

    .job-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .job-time {
        position: absolute;
        top: 20px;
        right: 20px;
        background: #10b981;
        color: white;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
    }

    .card-briefcase {
        background: rgba(37, 99, 235, 0.1);
        color: #2563eb;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
        margin-right: 8px;
    }

    .card-time {
        color: #6b7280;
        font-size: 14px;
    }

    .box-newsletter {
        border-radius: 20px;
        padding: 60px 40px;
    }

    .counter {
        text-align: center;
    }

    .heading-count {
        font-size: 48px;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 10px;
    }

    .text-count {
        color: #6b7280;
        font-size: 16px;
        line-height: 1.4;
    }

    .btn-link {
        color: #2563eb;
        text-decoration: none;
        font-weight: 500;
        transition: color 0.3s;
    }

    .btn-link:hover {
        color: #1d4ed8;
        text-decoration: underline;
    }
</style>
@endpush
