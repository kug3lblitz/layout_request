<div>
    <h2 class="text-lg font-medium text-gray-900">Request Details</h2>

    <div class="mt-4">
        <p><strong>ID:</strong> {{ $request->id }}</p>
        <p><strong>Status:</strong> {{ $request->status }}</p>
        <p><strong>Type:</strong> {{ $request->type }}</p>
        <p><strong>Customer:</strong> {{ $request->customer }}</p>
        <p><strong>Description:</strong> {{ $request->description }}</p>
        <p><strong>Entered By:</strong> {{ $request->enteredBy->name ?? 'N/A' }}</p>
        <p><strong>Claimed By:</strong> {{ $request->claimedBy->name ?? 'Unclaimed' }}</p>
        <p><strong>Created At:</strong> {{ $request->created_at->format('Y-m-d') }}</p>
    </div>

    <div class="mt-6">
        <a href="{{ route('dashboard') }}" class="text-indigo-600 hover:text-indigo-900">Back to Dashboard</a>
    </div>
</div>
