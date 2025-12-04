@extends('front.layouts.app')

@section('content')

<section class="section-3 py-5 bg-2 ">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h6>Find Jobs</h6>
            </div>
        </div>

        <div class="row pt-5">
            <div class="col-md-4 col-lg-3 sidebar mb-4">
                <form action="{{ route('jobs') }}" method="get" name="searchForm" id="searchForm">
                    <div class="card border-0 shadow p-4">
                        <div class="mb-4">
                            <h6>Keywords</h6>
                            <input type="text" value="{{ Request::get('keyword') }}" name="keyword" id="keyword" placeholder="Keywords" class="form-control">
                        </div>
                        <div class="mb-4">
                            <h6>Location</h6>
                            <input type="text" value="{{ Request::get('location') }}" name="location" id="location" placeholder="Location" class="form-control">
                        </div>

                        <div class="mb-4">
                            <h6>Category</h6>
                            <select name="category" id="category" class="form-control">
                                <option value="">Select a Category</option>
                                @if ($categories->isNotEmpty())
                                    @foreach ($categories as $category)
                                        <option {{ (Request::get('category') == $category->id) ? 'selected' : ''  }} value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>

                        <div class="mb-4">
                            <h6>Job Type</h6>
                            @if ($jobTypes->isNotEmpty())
                                @foreach ($jobTypes as $jobType)
                                    <div class="form-check mb-2">
                                        <input {{ (in_array($jobType->id,$jobTypeArray) ? 'checked' : '') }} class="form-check-input " name="job_type[]" id="job-type-{{ $jobType->id }}" type="checkbox" value="{{ $jobType->id }}" >
                                        <label class="form-check-label " for="job-type-{{ $jobType->id }}">{{ $jobType->name }}</label>
                                    </div>
                                @endforeach
                            @endif
                        </div>

                        <div class="mb-4">
                            <h6>Experience</h6>
                            <select name="experience" id="experience" class="form-control">
                                <option value="">Select Experience</option>
                                <option value="1" {{ (Request::get('experience') == 1) ? 'selected' : '' }}>1 Year</option>
                                <option value="2" {{ (Request::get('experience') == 2) ? 'selected' : '' }}>2 Years</option>
                                <option value="3" {{ (Request::get('experience') == 3) ? 'selected' : '' }}>3 Years</option>
                                <option value="4" {{ (Request::get('experience') == 4) ? 'selected' : '' }}>4 Years</option>
                                <option value="5" {{ (Request::get('experience') == 5) ? 'selected' : '' }}>5 Years</option>
                                <option value="6" {{ (Request::get('experience') == 6) ? 'selected' : '' }}>6 Years</option>
                                <option value="7" {{ (Request::get('experience') == 7) ? 'selected' : '' }}>7 Years</option>
                                <option value="8" {{ (Request::get('experience') == 8) ? 'selected' : '' }}>8 Years</option>
                                <option value="9" {{ (Request::get('experience') == 9) ? 'selected' : '' }}>9 Years</option>
                                <option value="10" {{ (Request::get('experience') == 10) ? 'selected' : '' }}>10 Years</option>
                                <option value="10_plus" {{ (Request::get('experience') == '10_plus') ? 'selected' : '' }}>10+ Years</option>
                            </select>
                        </div>

                        <!-- Sort dropdown - Only one needed -->
                        <div class="mb-4">
                            <h6>Sort By</h6>
                            <select name="sort" id="sort" class="form-control">
                                <option value="1" {{ (Request::get('sort') == '1') ? 'selected' : '' }}>Latest First</option>
                                <option value="0" {{ (Request::get('sort') == '0') ? 'selected' : '' }}>Oldest First</option>
                            </select>
                        </div>

                        <button class="btn btn-warning btn-sm" type="submit">Search</button>
                        <a href="{{ route('jobs') }}" class="btn btn-secondary mt-3">Reset</a>
                    </div>
                </form>
            </div>

            <div class="col-md-8 col-lg-9 ">
                <div class="job_listing_area">
                    <div class="job_lists">
                    <div class="row">

                        @if ($jobs->isNotEmpty())
                        @foreach ($jobs as $job)
                        <div class="col-md-4">
                            <div class="card border-0 p-3 shadow mb-4">
                                <div class="card-body">
                                    <h3 class="border-0 fs-5 pb-2 mb-0">{{ $job->title }}</h3>
                                    <p>{{ Str::words( strip_tags($job->description), $words=6, '...') }}</p>
                                    <div class="bg-light p-3 border">
                                        <p class="mb-0">
                                            <span class="fw-bolder"><i class="fa fa-map-marker"></i></span>
                                            <span class="ps-1">{{ $job->location }}</span>
                                        </p>
                                        <p class="mb-0">
                                            <span class="fw-bolder"><i class="fa fa-clock-o"></i></span>
                                            <span class="ps-1">{{ $job->jobType->name }}</span>
                                        </p>

                                        @if (!is_null($job->salary))
                                            <p class="mb-0">
                                                <span class="fw-bolder"><i class="fa fa-usd"></i></span>
                                                <span class="ps-1">{{ $job->salary }}</span>
                                            </p>
                                        @endif

                                    </div>

                                    <div class="d-grid mt-3">
                                        <a href="{{ route('jobDetail', $job->id) }}" class="btn btn-warning btn-sm">Details</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                            <div class="col-md-12">
                                {{ $jobs->withQueryString()->links() }}
                            </div>
                        @else
                        <div class="col-md-12">
                            <div class="card border-0 shadow text-center py-5">
                                <div class="card-body">
                                    <div class="no-job-icon mb-4">
                                        <i class="fas fa-search fa-4x text-muted"></i>
                                    </div>
                                    <h3 class="text-muted mb-3">No Jobs Found</h3>
                                    <p class="text-muted mb-4">We couldn't find any jobs matching your search criteria.</p>

                                    <div class="d-flex justify-content-center gap-3">
                                        <a href="{{ route('jobs') }}" class="btn btn-outline-primary">
                                            <i class="fas fa-redo me-2"></i> Clear Filters
                                        </a>
                                        <a href="{{ route('jobs') }}" class="btn btn-primary">
                                            <i class="fas fa-briefcase me-2"></i> Browse All Jobs
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                    </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@section('customJs')
    <script type="text/javascript">
        // Auto-submit when sort changes
        $("#sort").change(function (e) {
            $("#searchForm").submit();
        });

        // Auto-submit when checkboxes are clicked
        $("input[name='job_type[]']").change(function() {
            $("#searchForm").submit();
        });

        // Optional: Auto-submit when other dropdowns change
        $("#category, #experience").change(function() {
            $("#searchForm").submit();
        });
    </script>
@endsection
