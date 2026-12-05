<?php

namespace App\Http\Controllers;

use App\Models\Engineer;
use App\Models\Notification;
use Illuminate\Http\Request;

class EngineerController extends Controller
{
    public function index(Request $request)
    {
        return Engineer::where('status', 'approved')
            ->when($request->city, fn ($q, $v) => $q->where('city', $v))
            ->when($request->speciality, fn ($q, $v) => $q->where('speciality', $v))
            ->when($request->boolean('emergency'), fn ($q) => $q->where('emergency', true))
            ->when($request->q, fn ($q, $v) => $q->where(fn ($w) => $w->where('name', 'like', "%$v%")->orWhere('speciality', 'like', "%$v%")->orWhere('services', 'like', "%$v%")))
            ->orderByDesc('is_verified')->orderByDesc('experience_years')
            ->get();
    }

    public function mine(Request $request)
    {
        return ['engineer' => $request->user()->engineer];
    }

    public function save(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'speciality' => 'required|string|max:100',
            'services' => 'nullable|string|max:255',
            'city' => 'required|string|max:100',
            'experience_years' => 'required|integer|min:0|max:60',
            'whatsapp' => 'required|string|max:30',
            'phone' => 'nullable|string|max:30',
            'about' => 'nullable|string|max:2000',
            'emergency' => 'nullable|boolean',
        ]);
        $data['emergency'] = $request->boolean('emergency');
        $engineer = $request->user()->engineer;
        if (! $engineer) {
            return $request->user()->engineer()->create($data);
        }
        if ($engineer->status === 'rejected') {
            $data += ['status' => 'pending', 'rejection_reason' => null];
        }
        $engineer->update($data);

        return $engineer;
    }

    public function destroy(Request $request)
    {
        $request->user()->engineer()->delete();

        return ['ok' => true];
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
