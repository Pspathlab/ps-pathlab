@extends('patient.layouts.app')

@section('style')
<style>
    /* --- Reset & Root Variables --- */
   
        /* --- Reset & Variables --- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        :root {
            --primary: #005691;
            --primary-dark: #002d51;
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --bg-light: #f8fafc;
            --bg-white: #ffffff;
            --footer-bg: #0b1320;
            --accent-blue: #e2f1ff;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.04);
            --shadow-md: 0 10px 30px rgba(0, 0, 0, 0.06);
            --shadow-hover: 0 20px 40px rgba(0, 0, 0, 0.12);
        }

        body {
            font-family: 'Inter', sans-serif;
            color: var(--text-dark);
            background-color: var(--bg-light);
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* --- Category Buttons --- */
        .category-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            justify-content: center;
            margin-bottom: 40px;
        }
        .category-btn {
            display: inline-block;
            padding: 10px 24px;
            border-radius: 30px;
            background-color: var(--bg-white);
            border: 1px solid #e2e8f0;
            color: var(--primary-dark);
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
        }
        .category-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
        }
        .category-btn.active {
            background-color: var(--primary);
            color: var(--bg-white);
            border-color: var(--primary);
        }

        /* --- Hero Banner Section --- */
        .blog-hero {
            background-color: var(--primary);
            color: var(--bg-white);
            text-align: center;
            padding: 80px 0;
        }
        .blog-hero h1 {
            font-size: 2.75rem;
            font-weight: 700;
            margin-bottom: 16px;
        }
        .blog-hero p {
            font-size: 1.1rem;
            max-width: 700px;
            margin: 0 auto 32px;
            color: rgba(255, 255, 255, 0.9);
        }
        .search-container {
            position: relative;
            max-width: 480px;
            margin: 0 auto;
        }
        .search-container i {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.7);
            font-size: 1.1rem;
        }
        .search-input {
            width: 100%;
            padding: 14px 18px 14px 50px;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 30px;
            color: var(--bg-white);
            font-family: inherit;
            font-size: 1rem;
            outline: none;
            transition: var(--transition);
        }
        .search-input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }
        .search-input:focus {
            background: rgba(255, 255, 255, 0.25);
            border-color: rgba(255, 255, 255, 0.6);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        /* --- Main Content Layout --- */
        .blog-container {
            padding: 60px 0 80px;
        }

        /* --- Featured Post Card --- */
        .featured-card {
            background: var(--bg-white);
            border-radius: 20px;
            box-shadow: var(--shadow-sm);
            padding: 40px;
            display: flex;
            align-items: center;
            gap: 40px;
            margin-bottom: 40px;
            transition: var(--transition);
            border: 1px solid #edf2f7;
        }
        .featured-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-hover);
        }
        .featured-info {
            flex: 1;
        }
        .badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 16px;
        }
        .badge.featured { background: #e0f2fe; color: #0369a1; }
        .badge.trending { background: #fef3c7; color: #d97706; }
        .badge.diagnostics { background: #f3e8ff; color: #7e22ce; }
        .badge.health-tips { background: #dcfce7; color: #15803d; }
        .badge.wellness { background: #ffe4e6; color: #be123c; }
        .badge.disease { background: #fee2e2; color: #b91c1c; }

        .featured-info h2 {
            font-size: 1.85rem;
            color: var(--primary-dark);
            margin-bottom: 12px;
            font-weight: 700;
            line-height: 1.3;
        }
        .featured-info p {
            color: var(--text-muted);
            font-size: 1.05rem;
            margin-bottom: 24px;
        }
        
        /* Global Reusable Meta Block styling */
        .meta-info {
            display: flex;
            gap: 20px;
            color: var(--text-muted);
            font-size: 0.88rem;
            margin-bottom: 24px;
            border-bottom: 1px solid #f1f5f9;
            padding-bottom: 16px;
        }
        .meta-info span {
            display: flex;
            align-items: center;
            gap: 6px;
        }
        
        .btn-read {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background-color: var(--primary);
            color: var(--bg-white);
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            transition: var(--transition);
        }
        .btn-read:hover {
            background-color: var(--primary-dark);
        }
        
        .featured-card .card-visual {
            width: 300px;
            height: 200px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3.5rem;
            flex-shrink: 0;
            background-size: cover;
            background-position: center;
            overflow: hidden;
            background-color: #e0f2fe;
            color: #0284c7;
        }
        .visual-blue { background-color: #e0f2fe; color: #0284c7; }
        .visual-amber { background-color: #fef3c7; color: #d97706; }
        .visual-purple { background-color: #f3e8ff; color: #8b5cf6; }
        .visual-green { background-color: #dcfce7; color: #22c55e; }
        .visual-rose { background-color: #ffe4e6; color: #f43f5e; }
        .visual-red { background-color: #fee2e2; color: #ef4444; }

        /* --- Category Filter Buttons Section --- */
        .category-filters {
            display: flex;
            gap: 12px;
            margin-bottom: 40px;
            overflow-x: auto;
            padding-bottom: 8px;
            scrollbar-width: none; /* Firefox */
        }
        .category-filters::-webkit-scrollbar {
            display: none; /* Safari and Chrome */
        }
        .filter-btn {
            background-color: var(--bg-white);
            color: #334155;
            border: 1px solid #e2e8f0;
            padding: 10px 24px;
            border-radius: 30px;
            font-family: inherit;
            font-size: 0.95rem;
            font-weight: 500;
            cursor: pointer;
            white-space: nowrap;
            transition: var(--transition);
        }
        .filter-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
            background-color: #fafafa;
        }
        .filter-btn.active {
            background-color: var(--primary);
            color: var(--bg-white);
            border-color: var(--primary);
            box-shadow: 0 4px 12px rgba(0, 86, 145, 0.2);
        }

        /* --- Blog Posts Grid Layout --- */
        .blog-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }
        .blog-card {
            background: var(--bg-white);
            border-radius: 20px;
            box-shadow: var(--shadow-sm);
            border: 1px solid #edf2f7;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            transition: var(--transition);
        }
        .blog-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-hover);
            border-color: rgba(0, 86, 145, 0.2);
        }
        .blog-card .card-visual {
            width: 100%;
            height: 200px;
            border-radius: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
        }
        .blog-card-body {
            padding: 28px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }
        .tag-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 14px;
        }
        .tag-row .badge {
            margin-bottom: 0;
        }
        .blog-card h3 {
            font-size: 1.25rem;
            color: var(--primary-dark);
            margin-bottom: 12px;
            font-weight: 700;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .blog-card p {
            color: var(--text-muted);
            font-size: 0.95rem;
            margin-bottom: 20px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            flex: 1;
        }

        .blog-card .meta-info {
            margin-bottom: 16px;
            padding-bottom: 14px;
            gap: 14px;
            font-size: 0.82rem;
            border-bottom: 1px solid #f1f5f9;
        }
        
        .card-footer-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            margin-top: auto;
            transition: var(--transition);
        }
        .color-amber { color: #d97706; }
        .color-purple { color: #7e22ce; }
        .color-green { color: #15803d; }
        .color-rose { color: #be123c; }
        .color-red { color: #b91c1c; }

        .card-footer-link i {
            transition: var(--transition);
        }
        .card-footer-link:hover i {
            transform: translateX(4px);
        }

        /* --- Footer Section --- */
        footer {
            background-color: var(--footer-bg);
            color: #94a3b8;
            padding: 60px 0 20px;
            font-size: 0.9rem;
        }
        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1.5fr;
            gap: 40px;
            margin-bottom: 40px;
        }
        .footer-col h3 {
            color: var(--bg-white);
            font-size: 1.1rem;
            margin-bottom: 20px;
            font-weight: 600;
        }
        .footer-col.brand h2 {
            color: var(--bg-white);
            margin-bottom: 16px;
            font-size: 1.5rem;
        }
        .footer-col.brand p {
            margin-bottom: 20px;
            line-height: 1.5;
        }
        .social-icons {
            display: flex;
            gap: 12px;
        }
        .social-icons a {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.05);
            color: #94a3b8;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: var(--transition);
        }
        .social-icons a:hover {
            background-color: var(--primary);
            color: var(--bg-white);
        }
        .footer-links {
            list-style: none;
        }
        .footer-links li {
            margin-bottom: 12px;
        }
        .footer-links a {
            color: #94a3b8;
            text-decoration: none;
            transition: var(--transition);
        }
        .footer-links a:hover {
            color: var(--bg-white);
            padding-left: 4px;
        }
        .contact-info {
            list-style: none;
        }
        .contact-info li {
            display: flex;
            gap: 12px;
            margin-bottom: 16px;
            align-items: flex-start;
        }
        .contact-info i {
            color: var(--primary);
            margin-top: 4px;
        }
        .contact-info span em {
            font-style: normal;
            display: block;
            font-size: 0.8rem;
            color: #64748b;
        }
        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            padding-top: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
        }
        .footer-legal-links a {
            color: #64748b;
            text-decoration: none;
            margin-left: 20px;
            transition: var(--transition);
        }
        .footer-legal-links a:hover {
            color: #94a3b8;
        }

        /* --- Responsive Breakpoints --- */
        @media (max-width: 992px) {
            .blog-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .footer-grid {
                grid-template-columns: 1fr 1fr;
                gap: 30px;
            }
        }

        @media (max-width: 768px) {
            .blog-hero h1 { font-size: 2.2rem; }
            .featured-card {
                flex-direction: column;
                padding: 24px;
                gap: 24px;
            }
            .featured-card .card-visual {
                width: 100%;
                height: 200px;
            }
            .blog-grid {
                grid-template-columns: 1fr;
            }
            .footer-grid {
                grid-template-columns: 1fr;
            }
            .footer-bottom {
                flex-direction: column;
                text-align: center;
            }
            .footer-legal-links a {
                margin: 0 10px;
            }
        }
    </style>

@endsection

@section('content')
<section class="blog-hero">
        <div class="container">
            <h1>Health & Wellness Blog</h1>
            <p>Expert insights on diagnostics, nutrition, and everyday wellness — written by our in-house doctors.</p>
            <form action="{{ route('blog-index') }}" method="GET" class="search-container">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" name="search" value="{{ request('search') }}" class="search-input" placeholder="Search articles...">
                @if(request('category') && request('category') !== 'All')
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
            </form>
        </div>
    </section>

    <section class="container blog-container mt-4">
        @if(isset($featuredBlog) && $featuredBlog)
            @php
                $wordCount = str_word_count(strip_tags($featuredBlog->description));
                $readTime = max(1, ceil($wordCount / 200));
                $badgeCategory = $featuredBlog->category ?: 'Featured';
                $badgeSlug = match(strtolower($badgeCategory)) {
                    'health tips' => 'health-tips',
                    'diagnostics' => 'diagnostics',
                    'nutrition' => 'wellness',
                    'disease awareness' => 'disease',
                    'wellness' => 'wellness',
                    default => 'featured'
                };
            @endphp
            <article class="featured-card">
                <div class="featured-info">
                    <span class="badge {{ $badgeSlug }}">{{ $badgeCategory }}</span>
                    <h2>
                        <a href="{{ route('blogs.show', $featuredBlog->slug) }}" class="text-decoration-none" style="color: var(--primary-dark);">
                            {{ $featuredBlog->title }}
                        </a>
                    </h2>
                    <div class="meta-info">
                        <span><i class="fa-regular fa-user"></i> {{ $featuredBlog->category ? $featuredBlog->category . ' Expert' : 'PS PathLab Team' }}</span>
                        <span><i class="fa-regular fa-clock"></i> {{ $readTime }} min read</span>
                        <span><i class="fa-regular fa-calendar"></i> {{ \Carbon\Carbon::parse($featuredBlog->posting_date ?? $featuredBlog->created_at)->format('F d, Y') }}</span>
                    </div>
                    <p>{{ Str::limit(strip_tags($featuredBlog->description), 180) }}</p>
                    <a href="{{ route('blogs.show', $featuredBlog->slug) }}" class="btn-read">Read Article <i class="fa-solid fa-chevron-right"></i></a>
                </div>
                <a href="{{ route('blogs.show', $featuredBlog->slug) }}" class="card-visual visual-blue" style="text-decoration: none; @if($featuredBlog->image) background-image: url('{{ asset('storage/' . $featuredBlog->image) }}'); background-size: cover; background-position: center; @endif">
                    @if(!$featuredBlog->image)
                        <i class="fa-solid fa-tag"></i>
                    @endif
                </a>
            </article>
        @endif

        <div class="category-filters">
            @php
                $categories = ['Health Tips', 'Diagnostics', 'Nutrition', 'Disease Awareness', 'Wellness'];
                $currentCat = request()->get('category', 'All');
            @endphp
            
            <a href="{{ route('blog-index', array_filter(['category' => 'All', 'search' => request('search')])) }}" class="category-btn {{ $currentCat == 'All' ? 'active' : '' }}">All</a>
            @foreach($categories as $cat)
                <a href="{{ route('blog-index', array_filter(['category' => $cat, 'search' => request('search')])) }}" class="category-btn {{ $currentCat == $cat ? 'active' : '' }}">{{ $cat }}</a>
            @endforeach
        </div>

        <div class="blog-grid">
            @forelse($blogs as $blog)
                <article class="blog-card">
                    <div class="card-visual" style="background-image: url('{{ $blog->image ? asset('storage/' . $blog->image) : asset('frontend/images/default-blog.jpg') }}'); background-color: #e2f1ff; background-size: cover; background-position: center;">
                        @if(!$blog->image)
                            <i class="fa-solid fa-file-medical text-primary"></i>
                        @endif
                    </div>
                    <div class="blog-card-body">
                        <h3><a href="{{ route('blogs.show', $blog->slug) }}" class="text-decoration-none" style="color: var(--primary-dark);">{{ Str::limit($blog->title, 60) }}</a></h3>
                        <p>{!! Str::limit(strip_tags($blog->description), 100) !!}</p>
                        <div class="meta-info">
                            <span><i class="fa-regular fa-calendar"></i> {{ \Carbon\Carbon::parse($blog->posting_date)->format('M d, Y') }}</span>
                        </div>
                        <a href="{{ route('blogs.show', $blog->slug) }}" class="card-footer-link" style="color: var(--primary);">Read More <i class="fa-solid fa-chevron-right"></i></a>
                    </div>
                </article>
            @empty
                <div class="col-12 text-center text-muted">
                    <p>No health articles found at the moment. Please check back later!</p>
                </div>
            @endforelse
        </div>

        @if($blogs->hasPages())
            <div class="d-flex justify-content-center mt-5">
                {{ $blogs->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </section>
@endsection