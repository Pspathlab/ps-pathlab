@extends('patient.layouts.app')

@section('content')

<div class="container my-5">

    <div class="row">

        <!-- MAIN CONTENT -->
        <div class="col-lg-8">

            <img src="{{ asset('storage/' . $blog->image) }}"
                 class="img-fluid rounded shadow-sm mb-4">

            <h2 class="fw-bold">{{ $blog->title }}</h2>

            <p class="text-muted mb-4">
                <i class="far fa-calendar-alt me-1"></i>
                {{ \Carbon\Carbon::parse($blog->posting_date)->format('d M, Y') }}
            </p>

            <div class="blog-content">
                {!! $blog->description !!}
            </div>

        </div>

        <!-- SIDEBAR -->
        <div class="col-lg-4">

            <div class="p-3 shadow-sm rounded mb-4 bg-white">
                <h5 class="fw-bold mb-3">Recent Posts</h5>

                @foreach($recent_posts as $post)
                    <div class="d-flex mb-3">
                        <img src="{{ asset('storage/' . $post->image) }}" 
                             class="rounded" 
                             width="80" height="60"
                             style="object-fit:cover;">
                        <div class="ms-3">
                            <a href="{{ route('blogs.show', $post->slug) }}" 
                               class="fw-semibold text-dark text-decoration-none">
                                {{ Str::limit($post->title, 40) }}
                            </a>
                            <br>
                            <small class="text-muted">
                                {{ \Carbon\Carbon::parse($post->posting_date)->format('d M Y') }}
                            </small>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>

    </div>

</div>

@endsection
