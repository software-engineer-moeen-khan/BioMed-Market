<?php

namespace App\Http\Controllers;

use App\Models\Ad;
use App\Models\AdReport;
use App\Models\Department;
use App\Models\Setting;
use App\Models\Notification;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function stats()
    {
        InsightsController::remindExpiring();

        return [
            'open_complaints' => \App\Models\Complaint::where('status', 'open')->count(),
            'users' => User::count(),
            'stores' => Store::where('status', 'approved')->count(),
            'pending_stores' => Store::where('status', 'pending')->count(),
            'pending_engineers' => \App\Models\Engineer::where('status', 'pending')->count(),
            'ads' => Ad::where('status', 'published')->count(),
            'pending_ads' => Ad::where('status', 'review')->count(),
            'open_reports' => AdReport::where('status', 'open')->count(),
            'engineers' => \App\Models\Engineer::where('status', 'approved')->count(),
            'open_requests' => \App\Models\BuyerRequest::where('status', 'open')->count(),
            'referred_users' => User::whereNotNull('referred_by_id')->count(),
            'active_packages' => \App\Models\UserPackage::where('ends_on', '>=', today())->count(),
            'new_users_week' => User::where('created_at', '>=', now()->subWeek())->count(),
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
        if ($action === 'share') {
            $ad->update(['can_share' => ! $ad->can_share]);

            return $ad;
        }
        if ($action === 'offer') {
            $ad->update(['is_offer' => ! $ad->is_offer]);

            return $ad;
        }
        if ($action === 'priority') {
            $ad->update($request->validate(['priority' => 'required|integer|min:0|max:999']));

            return $ad;
        }
        $reason = $request->validate(['reason' => ($action === 'reject' ? 'required' : 'nullable').'|string|max:255'])['reason'] ?? null;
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
        if ($action === 'contact') {
            $store->update(['hide_contact' => ! $store->hide_contact]);

            return $store;
        }
        if ($action === 'slots') {
            $store->update(['ad_slots' => $request->validate(['slots' => 'required|integer|min:0|max:10000'])['slots']]);

            return $store;
        }
        if ($action === 'share') {
            $store->update(['can_share' => ! $store->can_share]);

            return $store;
        }
        if ($action === 'banner') {
            $store->update(['is_banner' => ! $store->is_banner]);

            return $store;
        }
        $reason = $request->validate(['reason' => ($action === 'reject' ? 'required' : 'nullable').'|string|max:255'])['reason'] ?? null;
        if ($action === 'verify') {
            $store->update(['is_verified' => ! $store->is_verified]);

            return $store;
        }
        $status = ['approve' => 'approved', 'reject' => 'rejected', 'ban' => 'banned'][$action];
        $store->update(['status' => $status, 'rejection_reason' => $reason]);
        Notification::create([
            'user_id' => $store->user_id,
            'title' => 'Your store was '.$status,
            'body' => $action === 'approve' ? 'You can now post ads.' : $reason,
        ]);

        return $store;
    }

    public function idCard(Store $store, string $side)
    {
        $path = ['front' => $store->id_card_front, 'back' => $store->id_card_back, 'business' => $store->business_card][$side];
        abort_unless($path, 404);

        return Storage::disk('local')->response($path);
    }

    public function users(Request $request)
    {
        return User::withCount(['ads', 'referrals'])->with('currentPackage')
            ->when($request->q, fn ($q, $v) => $q->where(fn ($w) => $w->where('name', 'like', "%$v%")->orWhere('email', 'like', "%$v%")->orWhere('phone', 'like', "%$v%")))
            ->latest()
            ->paginate(50);
    }

    public function userAction(Request $request, User $user, string $action)
    {
        if ($action === 'referral') {
            $code = $request->validate(['code' => 'nullable|string|max:30|unique:users,referral_code,'.$user->id])['code'] ?? null;
            $user->forceFill(['referral_code' => $code ?: User::newReferralCode()])->save();

            return $user;
        }
        if ($action === 'admin') {
            abort_if($user->id === $request->user()->id, 403, 'You cannot change your own admin role.');
            $user->forceFill(['is_admin' => ! $user->is_admin])->save();

            return $user;
        }
        abort_if($user->is_admin, 403, 'Admins cannot be banned.');
        $reason = $request->validate(['reason' => ($action === 'reject' ? 'required' : 'nullable').'|string|max:255'])['reason'] ?? null;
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

    public function departmentAction(Department $department, string $action)
    {
        if ($action === 'archive') {
            $department->update(['is_archived' => ! $department->is_archived]);

            return $department;
        }
        $previous = Department::where('sort_order', '<', $department->sort_order)->orderByDesc('sort_order')->first();
        if ($previous) {
            [$own, $other] = [$department->sort_order, $previous->sort_order];
            $department->update(['sort_order' => $other]);
            $previous->update(['sort_order' => $own]);
        }

        return $department;
    }

    /** Send one user a message in their notifications. */
    public function notifyUser(Request $request, User $user)
    {
        $data = $request->validate(['title' => 'required|string|max:150', 'body' => 'required|string|max:2000']);

        return Notification::create($data + ['user_id' => $user->id]);
    }

    public function saveSettings(Request $request)
    {
        $data = $request->validate([
            'support_email' => 'nullable|email|max:150',
            'support_phone' => 'nullable|string|max:30',
            'support_whatsapp' => 'nullable|string|max:30',
            'max_ad_images' => 'nullable|integer|min:1|max:5',
            'app_download_link' => 'nullable|url|max:255',
            'banner_seconds' => 'nullable|integer|min:2|max:60',
            'share_ads' => 'nullable|boolean',
            'share_stores' => 'nullable|boolean',
            'promo_seconds' => 'nullable|integer|min:1|max:120',
            'headline_seconds' => 'nullable|integer|min:1|max:120',
            'request_days' => 'nullable|integer|min:1|max:90',
            'privacy_policy' => 'nullable|string|max:20000',
            'payment_qr' => 'nullable|image|max:5120',
        ]);
        unset($data['payment_qr']);
        if ($request->hasFile('payment_qr')) {
            // The database disk has no url(), so build it like other uploads.
            $data['payment_qr'] = asset('storage/'.$request->file('payment_qr')->store('settings', 'public'));
        }
        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return Setting::pluck('value', 'key');
    }
}
