@extends('frontend.layout')

@section('content')
<section class="py-5" style="background: linear-gradient(135deg, #0f172a, #1e293b); color: #fff;">
    <div class="container">
        <h1 class="mb-2">Blog & Stories</h1>
        <p class="mb-0" style="opacity:.85;">Latest updates, fragrance guides, and editorial posts.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <form method="GET" class="row g-2 mb-4">
            <div class="col-md-6">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search blog posts...">
            </div>
            <div class="col-md-4">
                <select name="category_id" class="form-select">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected((string)request('category_id') === (string)$category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-primary">Filter</button>
            </div>
        </form>

        @if($featuredPosts->isNotEmpty())
        <div class="mb-4 p-3 rounded" style="background:#f8fafc; border:1px solid #e2e8f0;">
            <h5 class="mb-3">Featured</h5>
            <div class="row g-3">
                @foreach($featuredPosts as $post)
                    <div class="col-md-4">
                        <a href="{{ route('blog.show', $post->slug) }}" class="text-decoration-none">
                            <div class="p-3 rounded h-100" style="background:#fff; border:1px solid #e2e8f0;">
                                <small class="text-muted">{{ optional($post->published_at)->format('M d, Y') ?? $post->created_at->format('M d, Y') }}</small>
                                <h6 class="mt-1 mb-2 text-dark">{{ \Illuminate\Support\Str::limit($post->title, 70) }}</h6>
                                <p class="text-muted mb-0">{{ \Illuminate\Support\Str::limit(strip_tags($post->content), 95) }}</p>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        <div class="row g-4">
            @forelse($posts as $post)
                <div class="col-md-6 col-lg-4">
                    <article class="h-100 rounded overflow-hidden" style="border:1px solid #e2e8f0; background:#fff;">
                        @if(!empty($post->image))
                            <img src="{{ str_starts_with($post->image, 'http') ? $post->image : asset(ltrim($post->image, '/')) }}" alt="{{ $post->title }}" style="width:100%;height:210px;object-fit:cover;">
                        @endif
                        <div class="p-3">
                            <div class="d-flex justify-content-between mb-2">
                                <small class="text-muted">{{ $post->category?->name ?? 'General' }}</small>
                                <small class="text-muted">{{ optional($post->published_at)->format('M d, Y') ?? $post->created_at->format('M d, Y') }}</small>
                            </div>
                            <h5 class="mb-2" style="font-size:1.05rem;">{{ \Illuminate\Support\Str::limit($post->title, 80) }}</h5>
                            <p class="text-muted mb-3">{{ \Illuminate\Support\Str::limit(strip_tags($post->content), 120) }}</p>
                            <a href="{{ route('blog.show', $post->slug) }}" class="btn btn-sm btn-outline-primary">Read More</a>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <h5 class="text-muted">No blog posts found.</h5>
                </div>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $posts->links() }}
        </div>
    </div>
</section>
@endsection
