<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactMessageController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::create($validated + ['status' => 'new']);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Message sent successfully. Our team will contact you soon.',
            ]);
        }

        return back()->with('success', 'Message sent successfully. Our team will contact you soon.');
    }

    public function index()
    {
        $messages = ContactMessage::latest()->paginate(20);
        return view('admin.settings.contact-messages', compact('messages'));
    }

    public function updateStatus(Request $request, ContactMessage $message)
    {
        $request->validate([
            'status' => ['required', 'in:new,in_progress,resolved,spam'],
        ]);

        $message->status = $request->string('status');
        if ($message->status !== 'new' && $message->read_at === null) {
            $message->read_at = now();
        }
        $message->save();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Status updated']);
        }

        return back()->with('success', 'Message status updated');
    }
}
