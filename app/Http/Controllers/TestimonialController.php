<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index(Request $request)
    {
        $query = Testimonial::query();

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%')
                    ->orWhere('location', 'like', '%'.$search.'%')
                    ->orWhere('content', 'like', '%'.$search.'%');
            });
        }

        if ($request->filled('filter')) {
            if ($request->filter === 'featured') {
                $query->where('is_featured', true);
            }
            if ($request->filter === 'visible') {
                $query->where('status', true);
            }
            if ($request->filter === 'hidden') {
                $query->where('status', false);
            }
        }

        $testimonials = $query->latest()->paginate(12)->withQueryString();

        $stats = [
            'total' => Testimonial::count(),
            'featured' => Testimonial::where('is_featured', true)->count(),
            'visible' => Testimonial::visible()->count(),
            'avg_rating' => round((float) Testimonial::avg('rating'), 1),
        ];

        return view('admin.settings.testimonials', compact('testimonials', 'stats'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'location' => ['nullable', 'string', 'max:120'],
            'content' => ['required', 'string', 'max:5000'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'avatar' => ['nullable', 'url'],
            'is_featured' => ['nullable', 'boolean'],
            'status' => ['nullable', 'boolean'],
        ]);

        Testimonial::create([
            'name' => $validated['name'],
            'location' => $validated['location'] ?? null,
            'content' => $validated['content'],
            'rating' => $validated['rating'],
            'avatar' => $validated['avatar'] ?? null,
            'is_featured' => $request->boolean('is_featured'),
            'status' => $request->boolean('status', true),
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Testimonial added successfully']);
        }

        return back()->with('success', 'Testimonial added successfully');
    }

    public function toggleStatus(Request $request, Testimonial $testimonial)
    {
        $testimonial->status = ! $testimonial->status;
        $testimonial->save();

        return response()->json(['success' => true, 'status' => $testimonial->status]);
    }

    public function toggleFeatured(Request $request, Testimonial $testimonial)
    {
        $testimonial->is_featured = ! $testimonial->is_featured;
        $testimonial->save();

        return response()->json(['success' => true, 'featured' => $testimonial->is_featured]);
    }

    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();

        return back()->with('success', 'Testimonial deleted successfully');
    }
}
