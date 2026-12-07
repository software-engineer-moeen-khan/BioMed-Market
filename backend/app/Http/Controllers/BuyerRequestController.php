<?php

namespace App\Http\Controllers;

use App\Models\BuyerRequest;
use Illuminate\Http\Request;

class BuyerRequestController extends Controller
{
    public function index(Request $request)
    {
        $user = auth('sanctum')->user();
        abort_unless($user && ($user->is_admin || $user->store?->status === 'approved'), 403, 'Buyer requests are visible to approved sellers only.');
        BuyerRequest::purgeExpired();

        return BuyerRequest::with('department:id,name')
            ->where('status', 'open')
            ->when($request->q, fn ($q, $v) => $q->where(fn ($w) => $w->where('title', 'like', "%$v%")->orWhere('details', 'like', "%$v%")))
            ->when($request->city, fn ($q, $v) => $q->where('city', $v))
            ->latest()
            ->paginate(min((int) $request->input('per_page', 30), 50));
    }

    public function mine(Request $request)
    {
        BuyerRequest::purgeExpired();

        return $request->user()->buyerRequests()->with('department:id,name')->latest()->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:150',
            'department_id' => 'nullable|exists:departments,id',
            'condition' => 'nullable|in:new,used,refurbished',
            'quantity' => 'nullable|integer|min:1|max:100000',
            'budget' => 'nullable|string|max:60',
            'city' => 'required|string|max:100',
            'buyer_type' => 'required|in:Hospital,Clinic,Laboratory,Dealer,Other',
            'whatsapp' => 'required|string|max:30',
            'details' => 'nullable|string|max:2000',
        ]);
        abort_if($request->user()->buyerRequests()->where('status', 'open')->count() >= 10, 422, 'You can have up to 10 open requests. Close an old one first.');

        return $request->user()->buyerRequests()->create($data);
    }

    public function close(Request $request, BuyerRequest $buyerRequest)
    {
        abort_unless($buyerRequest->user_id === $request->user()->id, 403);
        $buyerRequest->update(['status' => $buyerRequest->status === 'open' ? 'closed' : 'open']);

        return $buyerRequest;
    }

    public function destroy(Request $request, BuyerRequest $buyerRequest)
    {
        abort_unless($buyerRequest->user_id === $request->user()->id || $request->user()->is_admin, 403);
        $buyerRequest->delete();

        return ['ok' => true];
    }
}
