<x-frontend-layout title="Blog" :breadcrumbs="$breadcrumbs" :seotags="$seotags">

    {{-- Breadcrumb --}}
    <div class="bg-light py-3 border-bottom">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Blog</li>
                </ol>
            </nav>
        </div>
    </div>

    <section class="py-5">
        <div class="container">
            <div class="row g-4">

                {{-- Blog Posts --}}
                <div class="col-lg-8">

                    @if(isset($blog) && $blog->count())
                        <div class="row g-4">
                            @foreach($blog as $post)
                            <div class="col-sm-6">
                                <div class="card border-0 shadow-sm h-100 rounded-3 overflow-hidden">
                                    <a href="{{ route('blog.show', $post->slug) }}">
                                        @if($post->image_path)
                                            <img src="{{ asset($post->image_path) }}" alt="{{ $post->title }}"
                                                class="card-img-top" style="height:200px;object-fit:cover;">
                                        @else
                                            <div class="bg-light d-flex align-items-center justify-content-center" style="height:200px;">
                                                <i class="fas fa-newspaper fa-3x text-muted"></i>
                                            </div>
                                        @endif
                                    </a>
                                    <div class="card-body">
                                        <div class="d-flex align-items-center gap-3 mb-2 text-muted small">
                                            @if($post->category)
                                                <span><i class="fas fa-folder me-1"></i>{{ $post->category->name }}</span>
                                            @endif
                                            <span><i class="fas fa-clock me-1"></i>{{ $post->published_date ? $post->published_date->format('d M Y') : $post->created_at->format('d M Y') }}</span>
                                        </div>
                                        <h6 class="fw-bold mb-2">
                                            <a href="{{ route('blog.show', $post->slug) }}" class="text-dark text-decoration-none">
                                                {{ $post->title }}
                                            </a>
                                        </h6>
                                        @if($post->sub_title)
                                            <p class="text-muted small mb-3">{{ Str::limit($post->sub_title, 100) }}</p>
                                        @endif
                                        <a href="{{ route('blog.show', $post->slug) }}" class="btn btn-sm btn-outline-primary">
                                            Read More <i class="fas fa-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        {{-- Pagination --}}
                        <div class="mt-4">
                            {{ $blog->links() }}
                        </div>

                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-newspaper fa-4x text-muted mb-3"></i>
                            <h5 class="text-muted">No blog posts yet</h5>
                            <p class="text-muted">Check back soon for articles and updates.</p>
                        </div>
                    @endif

                </div>

                {{-- Sidebar --}}
                <div class="col-lg-4">

                    {{-- Search --}}
                    <div class="card border-0 shadow-sm rounded-3 mb-4">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3">Search Posts</h6>
                            <form action="{{ route('blog') }}" method="GET">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="search"
                                        placeholder="Search..." value="{{ request('search') }}">
                                    <button class="btn btn-primary" type="submit">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    {{-- Categories --}}
                    @if(isset($blog_categories) && $blog_categories->count())
                    <div class="card border-0 shadow-sm rounded-3 mb-4">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3">Categories</h6>
                            <ul class="list-unstyled mb-0">
                                @foreach($blog_categories as $cat)
                                <li class="border-bottom py-2">
                                    <a href="{{ route('blog', ['category' => $cat->slug]) }}"
                                        class="text-dark text-decoration-none d-flex justify-content-between align-items-center">
                                        <span>{{ $cat->name }}</span>
                                        <i class="fas fa-chevron-right text-muted small"></i>
                                    </a>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    @endif

                    {{-- Recent Posts --}}
                    @if(isset($latest_posts) && $latest_posts->count())
                    <div class="card border-0 shadow-sm rounded-3 mb-4">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3">Recent Posts</h6>
                            @foreach($latest_posts as $recent)
                            <div class="d-flex gap-3 mb-3 pb-3 border-bottom">
                                @if($recent->image_path)
                                    <img src="{{ asset($recent->image_path) }}" alt="{{ $recent->title }}"
                                        class="rounded" width="60" height="60" style="object-fit:cover;flex-shrink:0;">
                                @else
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                        style="width:60px;height:60px;flex-shrink:0;">
                                        <i class="fas fa-newspaper text-muted"></i>
                                    </div>
                                @endif
                                <div>
                                    <a href="{{ route('blog.show', $recent->slug) }}"
                                        class="text-dark text-decoration-none fw-semibold small d-block mb-1">
                                        {{ Str::limit($recent->title, 55) }}
                                    </a>
                                    <small class="text-muted">
                                        <i class="fas fa-clock me-1"></i>
                                        {{ $recent->published_date ? $recent->published_date->format('d M Y') : $recent->created_at->format('d M Y') }}
                                    </small>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    {{-- Tags --}}
                    @if(isset($blog_tags) && $blog_tags->count())
                    <div class="card border-0 shadow-sm rounded-3">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3">Tags</h6>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($blog_tags as $tag)
                                    <a href="{{ route('blog', ['tag' => $tag->slug]) }}"
                                        class="badge bg-light text-dark border text-decoration-none">
                                        {{ $tag->name }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif

                </div>
            </div>
        </div>
    </section>

</x-frontend-layout>
