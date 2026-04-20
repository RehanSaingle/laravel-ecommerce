@extends('frontend.layout')

@section('content')
<section class="py-5" style="background:#f8fafc; border-bottom:1px solid #e2e8f0;">
    <div class="container">
        <a href="{{ route('blog') }}" class="text-decoration-none small">&larr; Back to Blog</a>
        <h1 class="mt-2 mb-2">{{ $post->title }}</h1>
        <div class="text-muted small">
            {{ optional($post->published_at)->format('M d, Y') ?? $post->created_at->format('M d, Y') }}
            @if($post->author?->name) · {{ $post->author->name }} @endif
            @if($post->category?->name) · {{ $post->category->name }} @endif
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container" style="max-width:900px;">
        @if(!empty($post->image))
            <img src="{{ str_starts_with($post->image, 'http') ? $post->image : asset(ltrim($post->image, '/')) }}" alt="{{ $post->title }}" class="w-100 rounded mb-4" style="max-height:460px;object-fit:cover;">
        @endif
        <article class="cms-richtext">{!! $post->content !!}</article>
    </div>
</section>

@if($related->isNotEmpty())
<section class="pb-5">
    <div class="container" style="max-width:1100px;">
        <h4 class="mb-3">Related Posts</h4>
        <div class="row g-3">
            @foreach($related as $item)
                <div class="col-md-6 col-lg-3">
                    <a href="{{ route('blog.show', $item->slug) }}" class="text-decoration-none">
                        <div class="p-3 rounded h-100" style="border:1px solid #e2e8f0;">
                            <h6 class="text-dark mb-2">{{ \Illuminate\Support\Str::limit($item->title, 62) }}</h6>
                            <small class="text-muted">{{ optional($item->published_at)->format('M d, Y') ?? $item->created_at->format('M d, Y') }}</small>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection

@push('styles')
<style>
.cms-richtext img { max-width: 100%; height: auto; border-radius: 8px; }
.cms-richtext iframe { max-width: 100%; }
.cms-richtext table { width: 100%; overflow-x: auto; display: block; }
</style>
@endpush
