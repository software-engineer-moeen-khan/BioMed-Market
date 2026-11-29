<?php

namespace App\Http\Controllers;

use App\Models\Ad;
use App\Models\AdReport;
use App\Models\Department;
use App\Models\Hospital;
use App\Models\Notification;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function stats()
    {
        return [
            'users' => User::count(),
            'stores' => Store::where('status', 'approved')->count(),
            'pending_stores' => Store::where('status', 'pending')->count(),
            'ads' => Ad::where('status', 'published')->count(),
            'pending_ads' => Ad::where('status', 'review')->count(),
            'open_reports' => AdReport::where('status', 'open')->count(),
        ];
    }

    public function ads(Request $request)
    {
        return Ad::with(['images', 'store:id,name,city', 'department:id,name'])
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->latest()
            ->paginate(50);
    }

    public function adAction(Request $request, Ad $ad, string $action)
    {
        $reason = $request->validate(['reason' => 'nullable|string|max:255'])['reason'] ?? null;
        [$status, $title] = match ($action) {
            'approve' => ['published', 'Your ad was approved'],
            'reject' => ['rejected', 'Your ad was rejected'],
            'ban' => ['banned', 'Your ad was banned'],
            'unban' => ['draft', 'Your ad was unbanned'],
        };
        $ad->update([
            'status' => $status,
            'rejection_reason' => $reason,
            'published_at' => $status === 'published' ? now() : $ad->published_at,
        ]);
        Notification::create([
            'user_id' => $ad->user_id,
            'ad_id' => $ad->id,
            'title' => $title,
            'body' => $ad->title.($reason ? ' - '.$reason : ''),
        ]);

        return $ad;
    }

    public function stores(Request $request)
    {
        return Store::with('user:id,name,email,phone')
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->latest()
            ->get();
    }

    public function storeAction(Request $request, Store $store, string $action)
    {
        $reason = $request->validate(['reason' => 'nullable|string|max:255'])['reason'] ?? null;
        if ($action === 'verify') {
            $store->update(['is_verified' => ! $store->is_verified]);

            return $store;
        }
        $store->update(['status' => $action === 'approve' ? 'approved' : 'rejected', 'rejection_reason' => $reason]);
        Notification::create([
            'user_id' => $store->user_id,
            'title' => $action === 'approve' ? 'Your store was approved' : 'Your store was rejected',
            'body' => $action === 'approve' ? 'You can now post ads.' : $reason,
        ]);

        return $store;
    }

    public function idCard(Store $store, string $side)
    {
        return Storage::disk('local')->response($side === 'front' ? $store->id_card_front : $store->id_card_back);
    }

    public function users(Request $request)
    {
        return User::withCount('ads')
            ->when($request->q, fn ($q, $v) => $q->where(fn ($w) => $w->where('name', 'like', "%$v%")->orWhere('email', 'like', "%$v%")->orWhere('phone', 'like', "%$v%")))
            ->latest()
            ->paginate(50);
    }

    public function userAction(Request $request, User $user, string $action)
    {
        abort_if($user->is_admin, 403, 'Admins cannot be banned.');
        $reason = $request->validate(['reason' => 'nullable|string|max:255'])['reason'] ?? null;
        $user->forceFill($action === 'ban' ? ['banned_at' => now(), 'ban_reason' => $reason] : ['banned_at' => null, 'ban_reason' => null])->save();

        return $user;
    }

    public function reports()
    {
        return AdReport::with(['ad:id,title,status', 'user:id,name,email'])->orderBy('status')->latest()->get();
    }

    public function resolveReport(AdReport $report)
    {
        $report->update(['status' => 'resolved']);

        return $report;
    }

    public function saveDepartment(Request $request, ?Department $department = null)
    {
        $data = $request->validate(['name' => 'required|string|max:100|unique:departments,name,'.($department->id ?? 'NULL')]);
        if ($department) {
            $department->update($data);
        } else {
            $department = Department::create($data + ['sort_order' => Department::max('sort_order') + 1]);
        }

        return $department;
    }

    public function deleteDepartment(Department $department)
    {
        $department->delete();

        return ['ok' => true];
    }

    public function saveHospital(Request $request, ?Hospital $hospital = null)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'speciality' => 'nullable|string|max:150',
            'city' => 'required|string|max:100',
            'address' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:150',
            'website' => 'nullable|url:http,https|max:255',
            'logo' => 'nullable|image|max:5120',
        ]);
        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('hospitals', 'public');
        } else {
            unset($data['logo']);
        }
        if ($hospital) {
            $hospital->update($data);
        } else {
            $hospital = Hospital::create($data);
        }

        return $hospital;
    }

    public function deleteHospital(Hospital $hospital)
    {
        $hospital->delete();

        return ['ok' => true];
    }
}
