@extends('frontend.layout')

@section('content')
<section class="py-5" style="background:#f8fafc; border-bottom:1px solid #e2e8f0;">
    <div class="container">
        <h1 class="mb-0">{{ $page->title }}</h1>
    </div>
</section>

<section class="py-5">
    <div class="container" style="max-width: 960px;">
        <article class="cms-richtext">{!! $page->content !!}</article>
    </div>
</section>
@endsection

@push('styles')
<style>
.cms-richtext img { max-width: 100%; height: auto; border-radius: 8px; }
.cms-richtext iframe { max-width: 100%; }
.cms-richtext table { width: 100%; overflow-x: auto; display: block; }
</style>
@endpush
