@php
    $dynamicSections = collect($sections ?? [])->filter(function ($section) {
        return in_array($section->section_type, ['banner', 'text_content', 'features', 'newsletter', 'testimonials'], true)
            && (bool) $section->is_active;
    });
@endphp

@foreach($dynamicSections as $section)
    @php
        $content = json_decode($section->content ?? '{}', true) ?: [];
    @endphp

    @if($section->section_type === 'banner')
        <section class="section-padding" style="background: #111827; color: #fff;">
            <div class="container text-center py-4">
                <h2 class="mb-2">{{ $content['title'] ?? $section->title }}</h2>
                <p class="mb-3" style="opacity:.85;">{{ $content['description'] ?? '' }}</p>
                @if(!empty($content['button_text']))
                    <a class="btn btn-light" href="{{ $content['button_link'] ?? '#' }}">{{ $content['button_text'] }}</a>
                @endif
            </div>
        </section>
    @elseif($section->section_type === 'text_content')
        <section class="section-padding" style="background:#f8fafc;">
            <div class="container py-4" style="max-width: 900px;">
                <h3 class="mb-3 text-center">{{ $content['title'] ?? $section->title }}</h3>
                <div class="text-muted text-center">{!! $content['content'] ?? '' !!}</div>
            </div>
        </section>
    @elseif($section->section_type === 'features')
        <section class="section-padding">
            <div class="container py-4">
                <h3 class="mb-4 text-center">{{ $section->title }}</h3>
                <div class="row g-3">
                    @foreach(($content['items'] ?? []) as $item)
                        <div class="col-md-4">
                            <div class="p-3 border rounded h-100 bg-white">
                                <h6 class="mb-2">{{ $item['title'] ?? 'Feature' }}</h6>
                                <p class="text-muted mb-0">{{ $item['description'] ?? '' }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @elseif($section->section_type === 'newsletter')
        <section class="section-padding" style="background:#f1f5f9;">
            <div class="container text-center py-4" style="max-width: 760px;">
                <h3 class="mb-2">{{ $content['title'] ?? $section->title }}</h3>
                <p class="text-muted mb-3">{{ $content['text'] ?? 'Subscribe for updates and offers.' }}</p>
                <form class="d-flex gap-2 justify-content-center" onsubmit="event.preventDefault();">
                    <input type="email" class="form-control" style="max-width:360px;" placeholder="Enter your email">
                    <button class="btn btn-dark" type="submit">Subscribe</button>
                </form>
            </div>
        </section>
    @elseif($section->section_type === 'testimonials')
        <section class="section-padding" style="background:#fff;">
            <div class="container py-4">
                <h3 class="mb-4 text-center">{{ $section->title }}</h3>
                <div class="row g-3">
                    @foreach(($content['items'] ?? []) as $item)
                        <div class="col-md-4">
                            <div class="p-3 border rounded h-100">
                                <p class="mb-2 text-muted">"{{ $item['quote'] ?? $item['content'] ?? 'Great experience!' }}"</p>
                                <strong>{{ $item['name'] ?? 'Customer' }}</strong>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endforeach
