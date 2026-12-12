<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Notification;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    public function mine(Request $request)
    {
        return $request->user()->hasMany(Complaint::class)->latest()->get();
    }

    public function store(Request $request)
    {
        return $request->user()->hasMany(Complaint::class)->create($request->validate([
            'type' => 'required|in:complaint,appeal',
            'subject' => 'required|string|max:150',
            'message' => 'required|string|max:3000',
        ]));
    }

    public function index(Request $request)
    {
        return Complaint::with('user:id,name,email')
            ->when($request->type, fn ($q, $v) => $q->where('type', $v))
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->latest()->limit(300)->get();
    }

    public function reply(Request $request, Complaint $complaint)
    {
        $reply = $request->validate(['reply' => 'required|string|max:3000'])['reply'];
        $complaint->update(['admin_reply' => $reply, 'status' => 'resolved']);
        Notification::create([
            'user_id' => $complaint->user_id,
            'title' => 'Reply to your '.$complaint->type.': '.$complaint->subject,
            'body' => $reply,
        ]);

        return $complaint;
    }
}
