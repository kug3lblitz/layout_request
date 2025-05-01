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

    public function claimedRequests()
    {
        $requests = LayoutRequest::where('claimed_by', auth()->id())->get();
        return view('claimed-requests', compact('requests'));
    }

    public function claim($id)
    {
        $request = LayoutRequest::findOrFail($id);
        $request->claimed_by = auth()->id();
        $request->save();

        return redirect()->route('claimed-requests')->with('message', 'Request claimed successfully!');
    }

    public function unclaim($id)
    {
        $request = LayoutRequest::findOrFail($id);
        if ($request->claimed_by === auth()->id()) {
            $request->claimed_by = null;
            $request->save();
        }

        return redirect()->route('claimed-requests')->with('message', 'Request unclaimed successfully!');
    }
}
