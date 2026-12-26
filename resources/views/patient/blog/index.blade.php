@extends('patient.layouts.app')

@section('content')

<div class="container my-5">

    <div class="row">

        <!-- LEFT SECTION - BLOG LIST -->
        <div class="col-lg-8">

            <h2 class="fw-bold mb-4">Tips & Articles</h2>

            <!-- Search Box -->
            <form action="{{ route('blogs.index') }}" method="GET" class="mb-4">
                <div class="input-group">
                    <input type="text" name="search" value="{{ $search }}" 
                           class="form-control rounded-start"
                           placeholder="Search blogs...">
                    <button class="btn btn-primary rounded-end">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </form>

            <div class="row g-4">

                @forelse ($blogs as $blog)
                    <div class="col-md-6">
                        <div class="card shadow-sm h-100 border-0">

                            <a href="{{ route('blogs.show', $blog->slug) }}">
                                <img src="{{ asset('storage/' . $blog->image) }}" 
                                     class="card-img-top"
                                     alt="{{ $blog->title }}"
                                     style="height:200px;object-fit:cover;">
                            </a>

                            <div class="card-body">
                                <small class="text-muted d-block mb-2">
                                    <i class="far fa-calendar-alt me-1"></i>
                                    {{ \Carbon\Carbon::parse($blog->posting_date)->format('d M, Y') }}
                                </small>

                                <h5 class="card-title fw-bold">
                                    <a href="{{ route('blogs.show', $blog->slug) }}" 
                                       class="text-dark text-decoration-none">
                                        {{ $blog->title }}
                                    </a>
                                </h5>

                                <p class="text-muted" style="font-size:14px;">
                                    {{ Str::limit(strip_tags($blog->description), 90) }}
                                </p>

                                <a href="{{ route('blogs.show', $blog->slug) }}" 
                                   class="btn btn-outline-primary btn-sm">
                                    Read More →
                                </a>
                            </div>
                        </div>
                    </div>
                @empty

                    <p class="text-muted">No blogs found.</p>

                @endforelse

            </div>

            <div class="mt-4">
                {{ $blogs->links('pagination::bootstrap-5') }}
            </div>

        </div>

    </div>

</div>

@endsection
