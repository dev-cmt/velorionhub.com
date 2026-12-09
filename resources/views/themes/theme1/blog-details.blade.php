<x-frontend-layout :title="$post->title" :breadcrumbs="$breadcrumbs" :seotags="$seotags">

    @if(isset($jsonld))
        {!! $jsonld !!}
    @endif

    {{-- Breadcrumb --}}
    <div class="bg-light py-3 border-bottom">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('blog') }}">Blog</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($post->title, 40) }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <section class="py-5">
        <div class="container">
            <div class="row g-4">

                {{-- Post Content --}}
                <div class="col-lg-8">
                    <article>
                        {{-- Header --}}
                        <div class="mb-4">
                            <div class="d-flex align-items-center gap-3 mb-3 text-muted small">
                                @if($post->category)
                                    <a href="{{ route('blog', ['category' => $post->category->slug]) }}"
                                        class="badge bg-primary text-decoration-none">
                                        {{ $post->category->name }}
                                    </a>
                                @endif
                                <span><i class="fas fa-clock me-1"></i>
                                    {{ $post->published_date ? $post->published_date->format('d M Y') : $post->created_at->format('d M Y') }}
                                </span>
                                @if($post->author)
                                    <span><i class="fas fa-user me-1"></i>{{ $post->author->name }}</span>
                                @endif
                            </div>
                            <h1 class="h2 fw-bold mb-3">{{ $post->title }}</h1>
                            @if($post->sub_title)
                                <p class="lead text-muted">{{ $post->sub_title }}</p>
                            @endif
                        </div>

                        {{-- Featured Image --}}
                        @if($post->image_path)
                            <div class="mb-4 rounded-3 overflow-hidden">
                                <img src="{{ asset($post->image_path) }}" alt="{{ $post->title }}"
                                    class="img-fluid w-100" style="max-height:450px;object-fit:cover;">
                            </div>
                        @endif

                        {{-- Body Content --}}
                        <div class="post-content mb-5">
                            {!! $post->content !!}
                        </div>

                        {{-- Tags --}}
                        @if($post->tags && $post->tags->count())
                        <div class="mb-4 d-flex align-items-center gap-2 flex-wrap">
                            <span class="fw-semibold text-muted small">Tags:</span>
                            @foreach($post->tags as $tag)
                                <a href="{{ route('blog', ['tag' => $tag->slug]) }}"
                                    class="badge bg-light text-dark border text-decoration-none">
                                    {{ $tag->name }}
                                </a>
                            @endforeach
                        </div>
                        @endif

                        {{-- Share --}}
                        <div class="border-top border-bottom py-3 mb-5 d-flex align-items-center gap-3">
                            <span class="fw-semibold small">Share:</span>
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
                                target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="fab fa-facebook-f me-1"></i> Facebook
                            </a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($post->title) }}"
                                target="_blank" class="btn btn-sm btn-outline-dark">
                                <i class="fab fa-x-twitter me-1"></i> Twitter
                            </a>
                            <a href="https://api.whatsapp.com/send?text={{ urlencode($post->title . ' ' . url()->current()) }}"
                                target="_blank" class="btn btn-sm btn-outline-success">
                                <i class="fab fa-whatsapp me-1"></i> WhatsApp
                            </a>
                        </div>

                        {{-- Comments --}}
                        @if($post->comments && $post->comments->count())
                        <div class="mb-5">
                            <h5 class="fw-bold mb-4">{{ $post->comments->count() }} Comment(s)</h5>
                            @foreach($post->comments as $comment)
                            <div class="d-flex gap-3 mb-4">
                                <div class="flex-shrink-0">
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold"
                                        style="width:44px;height:44px;">
                                        {{ strtoupper(substr($comment->name ?? 'U', 0, 1)) }}
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="bg-light rounded-3 p-3">
                                        <div class="d-flex justify-content-between mb-1">
                                            <span class="fw-semibold small">{{ $comment->name ?? 'Anonymous' }}</span>
                                            <span class="text-muted small">{{ $comment->created_at->diffForHumans() }}</span>
                                        </div>
                                        <p class="mb-0 small">{{ $comment->content }}</p>
                                    </div>
                                    {{-- Replies --}}
                                    @if($comment->replies && $comment->replies->count())
                                        @foreach($comment->replies as $reply)
                                        <div class="d-flex gap-3 mt-3 ms-4">
                                            <div class="flex-shrink-0">
                                                <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold"
                                                    style="width:36px;height:36px;font-size:12px;">
                                                    {{ strtoupper(substr($reply->name ?? 'U', 0, 1)) }}
                                                </div>
                                            </div>
                                            <div class="flex-grow-1">
                                                <div class="bg-light rounded-3 p-3">
                                                    <div class="d-flex justify-content-between mb-1">
                                                        <span class="fw-semibold small">{{ $reply->name ?? 'Anonymous' }}</span>
                                                        <span class="text-muted small">{{ $reply->created_at->diffForHumans() }}</span>
                                                    </div>
                                                    <p class="mb-0 small">{{ $reply->content }}</p>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @endif

                        {{-- Leave a Comment --}}
                        <div class="card border-0 shadow-sm rounded-3">
                            <div class="card-body p-4">
                                <h5 class="fw-bold mb-4">Leave a Comment</h5>
                                <form action="{{ \Illuminate\Support\Facades\Route::has('blog.comment') ? route('blog.comment', $post->slug) : '#' }}" method="POST">
                                    @csrf
                                    <div class="row g-3">
                                        <div class="col-sm-6">
                                            <input type="text" name="name" class="form-control" placeholder="Your Name *" required
                                                value="{{ old('name') }}">
                                        </div>
                                        <div class="col-sm-6">
                                            <input type="email" name="email" class="form-control" placeholder="Your Email"
                                                value="{{ old('email') }}">
                                        </div>
                                        <div class="col-12">
                                            <textarea name="content" class="form-control" rows="4"
                                                placeholder="Write your comment..." required>{{ old('content') }}</textarea>
                                        </div>
                                        <div class="col-12">
                                            <button type="submit" class="btn btn-primary px-4">
                                                <i class="fas fa-paper-plane me-2"></i> Post Comment
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                    </article>
                </div>

                {{-- Sidebar --}}
                <div class="col-lg-4">

                    {{-- Author Box --}}
                    @if($post->author)
                    <div class="card border-0 shadow-sm rounded-3 mb-4">
                        <div class="card-body text-center p-4">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold mx-auto mb-3"
                                style="width:64px;height:64px;font-size:24px;">
                                {{ strtoupper(substr($post->author->name, 0, 1)) }}
                            </div>
                            <h6 class="fw-bold mb-1">{{ $post->author->name }}</h6>
                            <span class="text-muted small">Author</span>
                        </div>
                    </div>
                    @endif

                    {{-- Back to Blog --}}
                    <div class="mb-4">
                        <a href="{{ route('blog') }}" class="btn btn-outline-secondary w-100">
                            <i class="fas fa-arrow-left me-2"></i> Back to Blog
                        </a>
                    </div>

                    {{-- Related by Category --}}
                    @if($post->category)
                    <div class="card border-0 shadow-sm rounded-3">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3">More in {{ $post->category->name }}</h6>
                            @php
                                $related = \App\Models\BlogPost::published()
                                    ->where('category_id', $post->category_id)
                                    ->where('id', '!=', $post->id)
                                    ->latest()->take(4)->get();
                            @endphp
                            @forelse($related as $rel)
                            <div class="d-flex gap-2 mb-3 pb-3 border-bottom">
                                @if($rel->image_path)
                                    <img src="{{ asset($rel->image_path) }}" alt="{{ $rel->title }}"
                                        class="rounded" width="55" height="55" style="object-fit:cover;flex-shrink:0;">
                                @endif
                                <div>
                                    <a href="{{ route('blog.show', $rel->slug) }}"
                                        class="text-dark text-decoration-none small fw-semibold">
                                        {{ Str::limit($rel->title, 50) }}
                                    </a>
                                    <div class="text-muted" style="font-size:11px;">
                                        {{ $rel->published_date ? $rel->published_date->format('d M Y') : $rel->created_at->format('d M Y') }}
                                    </div>
                                </div>
                            </div>
                            @empty
                                <p class="text-muted small mb-0">No related posts found.</p>
                            @endforelse
                        </div>
                    </div>
                    @endif

                </div>
            </div>
        </div>
    </section>

</x-frontend-layout>
