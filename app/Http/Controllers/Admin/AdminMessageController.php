<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminMessage;

class AdminMessageController extends Controller
{
    public function index()
    {
        $messages = AdminMessage::latest()->get();
        return view('admin.contacts.index', compact('messages'));
    }

    public function markRead(AdminMessage $message)
    {
        $message->update(['is_read' => true]);
        return back()->with('success', 'Marked as read.');
    }
}