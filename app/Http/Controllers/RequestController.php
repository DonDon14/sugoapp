<?php

namespace App\Http\Controllers;

use App\Models\Request as DeliveryRequest;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Support\Facades\Auth;

class RequestController extends Controller
{
    private const RIDER_STATUS_TRANSITIONS = [
        'accepted' => ['purchased', 'cancelled'],
        'purchased' => ['delivering', 'cancelled'],
        'delivering' => ['completed', 'cancelled'],
    ];

    private const STATUS_BADGE_CLASSES = [
        'pending' => 'bg-amber-100 text-amber-700',
        'accepted' => 'bg-sky-100 text-sky-700',
        'purchased' => 'bg-violet-100 text-violet-700',
        'delivering' => 'bg-blue-100 text-blue-700',
        'completed' => 'bg-green-100 text-green-700',
        'cancelled' => 'bg-red-100 text-red-700',
    ];

    private function validateRequestPayload(HttpRequest $request): array
    {
        return $request->validate([
            'item_details' => 'required|string',
            'item_budget' => 'required|numeric|min:0',
            'store_location' => 'required|string|max:255',
            'delivery_location' => 'required|string|max:255',
            'contact_number' => 'required|string|max:50',
            'notes' => 'nullable|string',
        ]);
    }

    private function ensureClientCanModify(DeliveryRequest $request): void
    {
        abort_unless(Auth::user()?->role === 'client', 403);
        abort_unless((int) $request->client_id === (int) Auth::id(), 403);
        abort_unless($request->status === 'pending' && is_null($request->rider_id), 403);
    }

    public function index()
    {
        abort_unless(Auth::user()?->role === 'client', 403);

        $requests = DeliveryRequest::with('rider')
            ->where('client_id', Auth::id())
            ->latest()
            ->get();

        return view('client.requests.index', [
            'requests' => $requests,
            'statusBadgeClasses' => self::STATUS_BADGE_CLASSES,
        ]);
    }

    public function riderDashboard()
    {
        abort_unless(Auth::user()?->role === 'rider', 403);

        $availableRequests = DeliveryRequest::with('client')
            ->where('status', 'pending')
            ->whereNull('rider_id')
            ->latest()
            ->get();

        $acceptedRequests = DeliveryRequest::with('client')
            ->where('rider_id', Auth::id())
            ->latest()
            ->get();

        return view('rider.dashboard', compact('availableRequests', 'acceptedRequests'));
    }

    public function adminDashboard()
    {
        abort_unless(Auth::user()?->role === 'admin', 403);

        $requestCounts = [
            'total' => DeliveryRequest::count(),
            'pending' => DeliveryRequest::where('status', 'pending')->count(),
            'active' => DeliveryRequest::whereIn('status', ['accepted', 'purchased', 'delivering'])->count(),
            'completed' => DeliveryRequest::where('status', 'completed')->count(),
        ];

        $recentRequests = DeliveryRequest::with(['client', 'rider'])
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', [
            'requestCounts' => $requestCounts,
            'recentRequests' => $recentRequests,
            'statusBadgeClasses' => self::STATUS_BADGE_CLASSES,
        ]);
    }

    public function adminIndex()
    {
        abort_unless(Auth::user()?->role === 'admin', 403);

        $status = request('status');
        $assignment = request('assignment');

        $validStatuses = ['pending', 'accepted', 'purchased', 'delivering', 'completed', 'cancelled'];
        $validAssignments = ['assigned', 'unassigned'];

        abort_if($status && ! in_array($status, $validStatuses, true), 404);
        abort_if($assignment && ! in_array($assignment, $validAssignments, true), 404);

        $requests = DeliveryRequest::with(['client', 'rider'])
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($assignment === 'assigned', fn ($query) => $query->whereNotNull('rider_id'))
            ->when($assignment === 'unassigned', fn ($query) => $query->whereNull('rider_id'))
            ->latest()
            ->get();

        return view('admin.requests.index', [
            'requests' => $requests,
            'statusBadgeClasses' => self::STATUS_BADGE_CLASSES,
            'selectedStatus' => $status,
            'selectedAssignment' => $assignment,
            'availableStatuses' => $validStatuses,
        ]);
    }

    public function show(DeliveryRequest $request)
    {
        $user = Auth::user();

        abort_unless($user, 403);

        if ($user->role === 'client') {
            abort_unless((int) $request->client_id === (int) $user->id, 403);
        } elseif ($user->role === 'rider') {
            $canView = (int) $request->rider_id === (int) $user->id
                || ($request->status === 'pending' && is_null($request->rider_id));

            abort_unless($canView, 403);
        } elseif ($user->role !== 'admin') {
            abort(403);
        }

        $request->load(['client', 'rider']);

        return view('requests.show', [
            'request' => $request,
            'statusBadgeClasses' => self::STATUS_BADGE_CLASSES,
        ]);
    }

    public function create()
    {
        abort_unless(Auth::user()?->role === 'client', 403);

        return view('client.requests.create');
    }

    public function edit(DeliveryRequest $request)
    {
        $this->ensureClientCanModify($request);

        return view('client.requests.edit', compact('request'));
    }

    public function store(HttpRequest $request)
    {
        abort_unless(Auth::user()?->role === 'client', 403);

        $validated = $this->validateRequestPayload($request);

        DeliveryRequest::create([
            'client_id' => Auth::id(),
            'rider_id' => null,
            'item_details' => $validated['item_details'],
            'item_budget' => $validated['item_budget'],
            'store_location' => $validated['store_location'],
            'delivery_location' => $validated['delivery_location'],
            'contact_number' => $validated['contact_number'],
            'notes' => $validated['notes'] ?? null,
            'distance_km' => 0,
            'delivery_fee' => 0,
            'payment_method' => 'COD',
            'status' => 'pending',
        ]);

        return redirect()->route('client.requests.index')->with('success', 'Pasugo request created successfully.');
    }

    public function update(HttpRequest $httpRequest, DeliveryRequest $request)
    {
        $this->ensureClientCanModify($request);

        $validated = $this->validateRequestPayload($httpRequest);

        $request->update([
            'item_details' => $validated['item_details'],
            'item_budget' => $validated['item_budget'],
            'store_location' => $validated['store_location'],
            'delivery_location' => $validated['delivery_location'],
            'contact_number' => $validated['contact_number'],
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('requests.show', $request)
            ->with('success', 'Request updated successfully.');
    }

    public function accept(DeliveryRequest $request)
    {
        abort_unless(Auth::user()?->role === 'rider', 403);

        $updated = DeliveryRequest::whereKey($request->id)
            ->where('status', 'pending')
            ->whereNull('rider_id')
            ->update([
                'rider_id' => Auth::id(),
                'status' => 'accepted',
            ]);

        if (! $updated) {
            return redirect()
                ->route('rider.dashboard')
                ->with('error', 'This request is no longer available.');
        }

        return redirect()
            ->route('rider.dashboard')
            ->with('success', 'Job accepted successfully.');
    }

    public function cancel(DeliveryRequest $request)
    {
        abort_unless(Auth::user()?->role === 'client', 403);
        abort_unless((int) $request->client_id === (int) Auth::id(), 403);

        $updated = DeliveryRequest::whereKey($request->id)
            ->where('status', 'pending')
            ->whereNull('rider_id')
            ->update([
                'status' => 'cancelled',
            ]);

        if (! $updated) {
            return redirect()
                ->route('client.requests.index')
                ->with('error', 'Only pending unassigned requests can be cancelled.');
        }

        return redirect()
            ->route('client.requests.index')
            ->with('success', 'Request cancelled successfully.');
    }

    public function updateStatus(HttpRequest $httpRequest, DeliveryRequest $request)
    {
        abort_unless(Auth::user()?->role === 'rider', 403);
        abort_unless((int) $request->rider_id === (int) Auth::id(), 403);

        $validated = $httpRequest->validate([
            'status' => ['required', 'string'],
        ]);

        $allowedStatuses = self::RIDER_STATUS_TRANSITIONS[$request->status] ?? [];

        if (! in_array($validated['status'], $allowedStatuses, true)) {
            return redirect()
                ->route('rider.dashboard')
                ->with('error', 'That status change is not allowed.');
        }

        $request->update([
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('rider.dashboard')
            ->with('success', 'Job status updated to '.ucfirst($validated['status']).'.');
    }
}
