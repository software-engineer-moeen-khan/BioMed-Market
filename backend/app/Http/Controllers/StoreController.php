<?php

namespace App\Http\Controllers;

use App\Models\Store;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    public function banners()
    {
        return Store::select('id', 'name', 'city', 'logo', 'is_verified')
            ->where('status', 'approved')->where('is_banner', true)->inRandomOrder()->limit(10)
            ->withCount(['ads' => fn ($q) => $q->where('status', 'published')])
            ->with(['ads' => fn ($q) => $q->where('status', 'published')->latest('id')->limit(3)->select('id', 'store_id', 'title')->with('images')])
            ->get();
    }

    public function index()
    {
        return Store::where('status', 'approved')
            ->withCount(['ads' => fn ($q) => $q->where('status', 'published')])
            ->orderByDesc('is_verified')
            ->orderBy('name')
            ->get()
            ->each(fn ($store) => $store->hide_contact && $store->makeHidden(['whatsapp', 'phone', 'email']));
    }

    public function show(Store $store)
    {
        abort_unless($store->status === 'approved', 404);

        if (! $store->is_verified || $store->status !== 'approved') {
            $store->makeHidden(['whatsapp', 'phone']);
        }

        return $store->hide_contact ? $store->makeHidden(['whatsapp', 'phone', 'email']) : $store;
    }

    public function mine(Request $request)
    {
        return ['store' => $request->user()->store];
    }

    public function save(Request $request)
    {
        $store = $request->user()->store;
        $card = ($store ? 'nullable' : 'required').'|image|max:5120';
        $business = ($store?->business_card ? 'nullable' : 'required').'|image|max:5120';
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'owner_name' => 'required|string|max:150',
            'description' => 'nullable|string|max:2000',
            'city' => 'required|string|max:100',
            'address' => 'required|string|max:255',
            'whatsapp' => 'required|string|max:30',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:150',
            'logo' => 'nullable|image|max:5120',
            'id_card_front' => $card,
            'id_card_back' => $card,
            'business_card' => $business,
        ]);
        foreach (['logo' => 'public', 'id_card_front' => 'local', 'id_card_back' => 'local', 'business_card' => 'local'] as $field => $disk) {
            if ($request->hasFile($field)) {
                $data[$field] = $request->file($field)->store($field === 'logo' ? 'logos' : 'id-cards', $disk);
            } else {
                unset($data[$field]);
            }
        }
        if ($store) {
            // Every change goes back to admin review, even for an approved store.
            $store->fill($data);
            if ($store->isDirty() && in_array($store->status, ['approved', 'rejected'])) {
                $store->fill(['status' => 'pending', 'rejection_reason' => null]);
            }
            $store->save();
        } else {
            $store = $request->user()->store()->create($data);
        }

        return ['store' => $store->fresh()];
    }

    public function destroy(Request $request)
    {
        $request->user()->store?->delete();

        return ['ok' => true];
    }
}
