<?php

namespace App\Http\Controllers;

use App\Models\Engineer;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EngineerController extends Controller
{
    public function index(Request $request)
    {
        return Engineer::where('status', 'approved')
            ->when($request->city, fn ($q, $v) => $q->where('city', $v))
            ->when($request->speciality, fn ($q, $v) => $v === 'Others' ? $q->whereNotIn('speciality', Engineer::SPECIALITIES) : $q->where('speciality', $v))
            ->when($request->boolean('emergency'), fn ($q) => $q->where('emergency', true))
            ->when($request->boolean('verified'), fn ($q) => $q->where('is_verified', true))
            ->when($request->q, fn ($q, $v) => $q->where(fn ($w) => $w->where('name', 'like', "%$v%")->orWhere('speciality', 'like', "%$v%")->orWhere('services', 'like', "%$v%")))
            ->orderByDesc('is_verified')->orderByDesc('experience_years')
            ->get()
            // Only verified engineers can be called or messaged; the rest are reached by email.
            ->each(fn ($e) => $e->is_verified || $e->makeHidden(['phone', 'whatsapp']));
    }

    public function mine(Request $request)
    {
        return ['engineer' => $request->user()->engineer];
    }

    public function save(Request $request)
    {
        $engineer = $request->user()->engineer;
        $card = ($engineer?->id_card_front && $engineer?->id_card_back ? 'nullable' : 'required').'|image|max:5120';
        $data = $request->validate([
            'id_card_front' => $card,
            'id_card_back' => $card,
            'qualification_doc' => ($engineer?->qualification_doc ? 'nullable' : 'required').'|image|max:5120',
            'name' => 'required|string|max:150',
            'speciality' => 'required|string|max:100',
            'speciality_other' => 'nullable|required_if:speciality,Others|string|max:100',
            'services' => 'nullable|string|max:255',
            'city' => 'required|string|max:100',
            'experience_years' => 'required|integer|min:0|max:60',
            'whatsapp' => 'required|string|max:30',
            'phone' => 'nullable|string|max:30',
            'email' => 'required|email|max:150',
            'about' => 'nullable|string|max:2000',
            'emergency' => 'nullable|boolean',
        ]);
        $data['emergency'] = $request->boolean('emergency');
        if ($data['speciality'] === 'Others') {
            $data['speciality'] = trim($data['speciality_other']);
        }
        unset($data['speciality_other']);
        foreach (['id_card_front', 'id_card_back', 'qualification_doc'] as $field) {
            if ($request->hasFile($field)) {
                $data[$field] = $request->file($field)->store('id-cards', 'local');
            } else {
                unset($data[$field]);
            }
        }
        if (! $engineer) {
            return $request->user()->engineer()->create($data);
        }
        // Every change goes back to admin review, even for an approved profile.
        $engineer->fill($data);
        if ($engineer->isDirty()) {
            $engineer->fill(['status' => 'pending', 'rejection_reason' => null]);
        }
        $engineer->save();

        return $engineer;
    }

    public function destroy(Request $request)
    {
        $request->user()->engineer()->delete();

        return ['ok' => true];
    }

    public function idCard(Engineer $engineer, string $side)
    {
        $path = $engineer->{Engineer::DOCS[$side]};
        abort_unless($path, 404);

        return Storage::disk('local')->response($path);
    }

    public function adminIndex(Request $request)
    {
        return Engineer::with('user:id,name,email')->when($request->status, fn ($q, $v) => $q->where('status', $v))->latest()->get();
    }

    public function adminAction(Request $request, Engineer $engineer, string $action)
    {
        if ($action === 'verify') {
            $engineer->update(['is_verified' => ! $engineer->is_verified]);

            return $engineer;
        }
        $reason = $request->validate(['reason' => 'nullable|string|max:255'])['reason'] ?? null;
        $status = $action === 'approve' ? 'approved' : 'rejected';
        $engineer->update(['status' => $status, 'rejection_reason' => $reason]);
        Notification::create([
            'user_id' => $engineer->user_id,
            'title' => 'Your engineer profile was '.$status,
            'body' => $action === 'approve' ? 'Buyers can now find you in the Engineers section.' : $reason,
        ]);

        return $engineer;
    }
}
