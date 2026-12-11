<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

/**
 * Contact Us form se aaye messages / bulk enquiries.
 */
class EnquiryController extends Controller
{
    public function index(Request $request)
    {
        $messages = ContactMessage::query()
            ->when($request->status === 'unread', fn ($q) => $q->where('is_read', false))
            ->when($request->status === 'read', fn ($q) => $q->where('is_read', true))
            ->when($request->filled('q'), function ($q) use ($request) {
                $s = '%' . $request->q . '%';
                $q->where(fn ($w) => $w->where('name', 'like', $s)->orWhere('email', 'like', $s)
                    ->orWhere('phone', 'like', $s)->orWhere('message', 'like', $s));
            })
            ->latest()->paginate(20)->withQueryString();

        $unread = ContactMessage::where('is_read', false)->count();

        return view('admin.enquiries.index', compact('messages', 'unread'));
    }

    public function show($id)
    {
        $message = ContactMessage::with('user:id,name,email')->findOrFail($id);
        if (! $message->is_read) {
            $message->update(['is_read' => true]);
        }

        return view('admin.enquiries.show', compact('message'));
    }

    public function destroy($id)
    {
        ContactMessage::findOrFail($id)->delete();

        return redirect()->route('admin.enquiries')->with('success', 'Message delete ho gaya.');
    }
}
