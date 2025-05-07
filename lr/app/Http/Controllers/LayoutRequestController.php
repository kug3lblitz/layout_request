<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LayoutRequest;

class LayoutRequestController extends Controller
{
    public function index()
    {
        $requests = LayoutRequest::all();
        return view('dashboard', compact('requests'));
    }

    public function storeComment(Request $request, $id)
    {
        $validated = $request->validate([
            'comment' => 'required|string',
        ]);

        $layoutRequest = LayoutRequest::findOrFail($id);

        $layoutRequest->comments()->create([
            'user_id' => auth()->id(),
            'comment' => $validated['comment'],
        ]);

        return redirect()->back()->with('message', 'Comment added successfully!');
    }

    public function closeRequest(Request $request, $id)
    {
        $validated = $request->validate([
            'closing_comment' => 'required|string',
        ]);

        $layoutRequest = LayoutRequest::findOrFail($id);

        $layoutRequest->update([
            'status' => 'closed',
            'closing_comment' => $validated['closing_comment'],
        ]);

        return redirect()->route('dashboard')->with('message', 'Request closed successfully!');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'pool_type' => 'required|in:inground,aboveground,spa',
            'attachment' => 'nullable|file|max:10240',
        ]);

        $layoutRequest = LayoutRequest::create([
            'type' => $validated['pool_type'],
            'entered_by' => auth()->id(),
            'status' => 'open',
            // Add other fields as needed
        ]);

        if ($request->hasFile('attachment')) {
            $path = $request->file('attachment')->store('attachments');
            $layoutRequest->dwg = $path;
            $layoutRequest->save();
        }

        return redirect()->route('dashboard')->with('message', 'Request created successfully!');
    }
}
