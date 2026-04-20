<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\BlogPost;
use App\Models\Media;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CmsController extends Controller
{
    private function makeUniqueSlug(string $title, string $modelClass, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $suffix = 2;

        while ($modelClass::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    public function pages()
    {
        $pages = Page::latest()->paginate(20);
        return view('admin.cms.pages', compact('pages'));
    }

    public function pageCreate()
    {
        return view('admin.cms.page-create');
    }

    public function pageStore(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'status' => 'boolean',
            'is_featured' => 'boolean',
        ]);

        $validated['slug'] = $this->makeUniqueSlug($request->title, Page::class);

        $page = Page::create($validated);

        AuditLog::log('created', $page);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Page created successfully!', 'data' => $page]);
        }

        return redirect()->route('admin.cms.pages')->with('success', 'Page created successfully!');
    }

    public function pageEdit(Page $page)
    {
        return view('admin.cms.page-edit', compact('page'));
    }

    public function pageUpdate(Request $request, Page $page)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'status' => 'boolean',
            'is_featured' => 'boolean',
        ]);

        $validated['slug'] = $this->makeUniqueSlug($request->title, Page::class, $page->id);
        $page->update($validated);

        AuditLog::log('updated', $page);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Page updated successfully!', 'data' => $page]);
        }

        return redirect()->route('admin.cms.pages')->with('success', 'Page updated successfully!');
    }

    public function pageDestroy(Page $page)
    {
        AuditLog::log('deleted', $page);
        $page->delete();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Page deleted successfully!']);
        }

        return redirect()->route('admin.cms.pages')->with('success', 'Page deleted successfully!');
    }

    public function pageToggle(Request $request, Page $page)
    {
        $page->update(['status' => !$page->status]);

        AuditLog::log('toggled', $page, ['field' => 'status', 'new' => $page->status]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $page->status ? 'Page published!' : 'Page draft',
                'newStatus' => $page->status
            ]);
        }

        return back()->with('success', 'Page status updated!');
    }

    public function pageFeature(Request $request, Page $page)
    {
        $page->update(['is_featured' => !$page->is_featured]);

        AuditLog::log('toggled', $page, ['field' => 'is_featured', 'new' => $page->is_featured]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $page->is_featured ? 'Page is now featured!' : 'Removed from featured',
                'newFeatured' => $page->is_featured
            ]);
        }

        return back()->with('success', 'Page featured status updated!');
    }

    public function pageBulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:publish,draft,delete,feature,unfeature',
            'ids' => 'required|array',
            'ids.*' => 'exists:pages,id'
        ]);

        $ids = $request->ids;
        $action = $request->action;
        $count = count($ids);

        switch ($action) {
            case 'publish':
                Page::whereIn('id', $ids)->update(['status' => true]);
                $message = "{$count} pages published!";
                break;
            case 'draft':
                Page::whereIn('id', $ids)->update(['status' => false]);
                $message = "{$count} pages set to draft!";
                break;
            case 'delete':
                Page::whereIn('id', $ids)->delete();
                $message = "{$count} pages deleted!";
                break;
            case 'feature':
                Page::whereIn('id', $ids)->update(['is_featured' => true]);
                $message = "{$count} pages marked as featured!";
                break;
            case 'unfeature':
                Page::whereIn('id', $ids)->update(['is_featured' => false]);
                $message = "{$count} pages removed from featured!";
                break;
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => $message, 'count' => $count]);
        }

        return back()->with('success', $message);
    }

    public function pagesData(Request $request)
    {
        $query = Page::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status === 'published');
        }

        if ($request->filled('featured')) {
            $query->where('is_featured', $request->featured === 'yes');
        }

        $pages = $query->latest()->get();

        $stats = [
            'total' => Page::count(),
            'published' => Page::where('status', true)->count(),
            'draft' => Page::where('status', false)->count(),
            'featured' => Page::where('is_featured', true)->count(),
        ];

        return response()->json([
            'pages' => $pages,
            'stats' => $stats
        ]);
    }

    public function blogPosts()
    {
        $posts = BlogPost::with(['category', 'author'])->latest()->paginate(20);
        return view('admin.cms.blog', compact('posts'));
    }

    public function blogPostCreate()
    {
        $categories = \App\Models\Category::all();
        $authors = \App\Models\User::where('is_admin', 1)->get();
        return view('admin.cms.blog-create', compact('categories', 'authors'));
    }

    public function blogPostStore(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'content' => 'nullable',
            'image' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'status' => 'boolean',
            'is_featured' => 'boolean',
            'published_at' => 'nullable|date',
        ]);

        $validated['slug'] = $this->makeUniqueSlug($request->title, BlogPost::class);
        $validated['author_id'] = auth()->id();

        if (isset($validated['published_at']) && $validated['published_at']) {
            $validated['status'] = true;
        }

        $post = BlogPost::create($validated);

        AuditLog::log('created', $post);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Blog post created successfully!', 'data' => $post]);
        }

        return redirect()->route('admin.cms.blog')->with('success', 'Blog post created successfully!');
    }

    public function blogPostEdit(BlogPost $post)
    {
        $categories = \App\Models\Category::all();
        $authors = \App\Models\User::where('is_admin', 1)->get();
        return view('admin.cms.blog-edit', compact('post', 'categories', 'authors'));
    }

    public function blogPostUpdate(Request $request, BlogPost $post)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'content' => 'nullable',
            'image' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'status' => 'boolean',
            'is_featured' => 'boolean',
            'published_at' => 'nullable|date',
        ]);

        $validated['slug'] = $this->makeUniqueSlug($request->title, BlogPost::class, $post->id);
        $post->update($validated);

        AuditLog::log('updated', $post);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Blog post updated successfully!', 'data' => $post]);
        }

        return redirect()->route('admin.cms.blog')->with('success', 'Blog post updated successfully!');
    }

    public function blogPostDestroy(BlogPost $post)
    {
        AuditLog::log('deleted', $post);
        $post->delete();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Blog post deleted successfully!']);
        }

        return redirect()->route('admin.cms.blog')->with('success', 'Blog post deleted successfully!');
    }

    public function media()
    {
        $media = Media::with('user')->latest()->paginate(40);
        return view('admin.cms.media', compact('media'));
    }

    public function mediaUpload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:10240',
            'alt_text' => 'nullable|string',
            'caption' => 'nullable|string',
            'folder' => 'nullable|string',
        ]);

        $file = $request->file('file');
        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
        
        $path = $file->storeAs('media', $filename, 'public');

        Media::create([
            'file_name' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'alt_text' => $request->alt_text,
            'caption' => $request->caption,
            'folder' => $request->folder ?? 'general',
            'uploaded_by' => auth()->id(),
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'File uploaded successfully!']);
        }

        return back()->with('success', 'File uploaded successfully!');
    }

    public function mediaDestroy(Media $media)
    {
        \Storage::disk('public')->delete($media->file_name);
        $media->delete();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'File deleted successfully!']);
        }

        return back()->with('success', 'File deleted successfully!');
    }

    public function pageShow(string $slug)
    {
        $page = Page::where('slug', $slug)
            ->where('status', true)
            ->firstOrFail();

        return view('frontend.page', compact('page'));
    }

    public function frontBlog(Request $request)
    {
        $query = BlogPost::query()
            ->with(['category', 'author'])
            ->where('status', true)
            ->where(function ($q) {
                $q->whereNull('published_at')->orWhere('published_at', '<=', now());
            });

        if ($request->filled('q')) {
            $term = trim((string) $request->query('q'));
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', '%'.$term.'%')
                    ->orWhere('content', 'like', '%'.$term.'%')
                    ->orWhere('meta_keywords', 'like', '%'.$term.'%');
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', (int) $request->query('category_id'));
        }

        $posts = $query->latest('published_at')->latest()->paginate(12)->withQueryString();
        $featuredPosts = BlogPost::query()
            ->where('status', true)
            ->where('is_featured', true)
            ->where(function ($q) {
                $q->whereNull('published_at')->orWhere('published_at', '<=', now());
            })
            ->latest('published_at')
            ->take(5)
            ->get();

        $categories = \App\Models\Category::query()
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        return view('frontend.blog', compact('posts', 'featuredPosts', 'categories'));
    }

    public function frontBlogShow(string $slug)
    {
        $post = BlogPost::query()
            ->with(['category', 'author'])
            ->where('slug', $slug)
            ->where('status', true)
            ->where(function ($q) {
                $q->whereNull('published_at')->orWhere('published_at', '<=', now());
            })
            ->firstOrFail();

        $related = BlogPost::query()
            ->where('status', true)
            ->where('id', '!=', $post->id)
            ->where(function ($q) use ($post) {
                if ($post->category_id) {
                    $q->where('category_id', $post->category_id);
                }
            })
            ->latest('published_at')
            ->take(4)
            ->get();

        return view('frontend.blog-show', compact('post', 'related'));
    }
}
