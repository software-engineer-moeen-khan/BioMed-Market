<?php

namespace App\Http\Controllers;

use App\Models\Ad;
use App\Models\BuyerRequest;
use App\Models\Engineer;
use App\Models\Package;
use App\Models\Store;
use App\Models\User;
use App\Models\UserPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

/** Package subscriptions, referral tracking and CSV export for the admin panel. */
class InsightsController extends Controller
{
    public const EXPORTS = ['users', 'stores', 'ads', 'engineers', 'requests', 'referrals', 'packages', 'complaints', 'payments', 'all'];

    public function assignPackage(Request $request, User $user)
    {
        $data = $request->validate([
            'package_id' => 'required|exists:packages,id',
            'months' => 'required_without:ends_on|integer|min:1|max:36',
            'starts_on' => 'nullable|date',
            'ends_on' => 'nullable|date|after_or_equal:starts_on',
            'amount' => 'nullable|string|max:60',
            'note' => 'nullable|string|max:255',
            'payment_id' => 'nullable|exists:package_payments,id',
        ]);
        if (! empty($data['payment_id'])) {
            \App\Models\PackagePayment::whereKey($data['payment_id'])->update(['status' => 'approved']);
            \App\Models\Notification::create(['user_id' => $user->id, 'title' => 'Your package is active', 'body' => Package::find($data['package_id'])->name]);
        }
        // A new package starts the day after the user's last one ends, so renewals add up.
        $last = $user->userPackages()->where('ends_on', '>=', today())->max('ends_on');
        $start = ! empty($data['starts_on']) ? \Illuminate\Support\Carbon::parse($data['starts_on']) : ($last ? \Illuminate\Support\Carbon::parse($last)->addDay() : today());

        return $user->userPackages()->create([
            'package_id' => $data['package_id'],
            'package_name' => Package::find($data['package_id'])->name,
            'starts_on' => $start,
            'ends_on' => ! empty($data['ends_on']) ? $data['ends_on'] : $start->copy()->addMonths((int) $data['months'])->subDay(),
            'amount' => $data['amount'] ?? null,
            'note' => $data['note'] ?? null,
        ]);
    }

    /** User paid by QR code and sends the transaction ID for admin to check. */
    public function pay(Request $request, Package $package)
    {
        abort_unless($package->is_subscribable, 422, 'This package cannot be subscribed.');
        $data = $request->validate([
            'transaction_id' => 'required|string|max:100',
            'details' => [$package->needs_details ? 'required' : 'nullable', 'string', 'max:8000', fn ($a, $v, $fail) => str_word_count($v) > 1000 && $fail('Description can be up to 1000 words.')],
        ]);
        $payment = $request->user()->hasMany(\App\Models\PackagePayment::class)->create([
            'package_id' => $package->id,
            'package_name' => $package->name,
            'package_price' => $package->price,
            'transaction_id' => $data['transaction_id'],
            'details' => $package->needs_details ? $data['details'] : null,
        ]);
        foreach (User::where('is_admin', true)->pluck('id') as $admin) {
            \App\Models\Notification::create(['user_id' => $admin, 'title' => 'New package payment', 'body' => $request->user()->name.': '.$package->name.' · Transaction ID '.$payment->transaction_id]);
        }

        return $payment;
    }

    public function payments(Request $request)
    {
        return \App\Models\PackagePayment::with('user:id,name,email,phone')
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))->latest()->limit(300)->get();
    }

    public function rejectPayment(Request $request, \App\Models\PackagePayment $payment)
    {
        $reason = $request->validate(['reason' => 'required|string|max:255'])['reason'];
        $payment->update(['status' => 'rejected']);
        \App\Models\Notification::create(['user_id' => $payment->user_id, 'title' => 'Package payment not accepted', 'body' => $payment->package_name.' - '.$reason]);

        return $payment;
    }

    public function packages(Request $request)
    {
        return UserPackage::with('user:id,name,email,phone')
            ->when($request->status === 'active', fn ($q) => $q->where('ends_on', '>=', today()))
            ->when($request->status === 'expiring', fn ($q) => $q->whereBetween('ends_on', [today(), today()->addDays(7)]))
            ->when($request->status === 'expired', fn ($q) => $q->where('ends_on', '<', today()))
            ->latest('ends_on')->limit(300)->get();
    }

    public function cancelPackage(UserPackage $userPackage)
    {
        $userPackage->delete();

        return ['ok' => true];
    }

    public function referrals()
    {
        return User::whereHas('referrals')
            ->withCount(['referrals', 'referrals as referred_sellers_count' => fn ($q) => $q->whereHas('store', fn ($s) => $s->where('status', 'approved'))])
            ->with(['referrals' => fn ($q) => $q->select('id', 'name', 'email', 'referred_by_id', 'created_at')->latest()->limit(20)])
            ->orderByDesc('referrals_count')->limit(200)->get(['id', 'name', 'email', 'referral_code']);
    }

    public function myReferrals(Request $request)
    {
        return $request->user()->referrals()->latest()->get(['id', 'name', 'created_at']);
    }

    public function exportLink(string $type)
    {
        return ['url' => URL::temporarySignedRoute('export', now()->addMinutes(10), ['type' => $type])];
    }

    /** Tell admins once when a package has expired and was not renewed. */
    public static function remindExpiring(): void
    {
        $due = UserPackage::with('user:id,name')->whereNull('reminded_at')
            ->whereBetween('ends_on', [today()->subDays(30), today()->subDay()])->get();
        if ($due->isEmpty()) {
            return;
        }
        $admins = User::where('is_admin', true)->pluck('id');
        foreach ($due as $p) {
            $renewed = UserPackage::where('user_id', $p->user_id)->where('ends_on', '>', $p->ends_on)->exists();
            if (! $renewed) {
                foreach ($admins as $admin) {
                    \App\Models\Notification::create([
                        'user_id' => $admin,
                        'title' => 'Package expired',
                        'body' => ($p->user?->name ?? 'A user').': '.$p->package_name.' ended on '.$p->ends_on->toDateString(),
                    ]);
                }
            }
            $p->update(['reminded_at' => now()]);
        }
    }

    public function export(string $type)
    {
        if ($type === 'all') {
            $zip = new \ZipArchive;
            $file = tempnam(sys_get_temp_dir(), 'bm');
            $zip->open($file, \ZipArchive::OVERWRITE);
            foreach (array_diff(self::EXPORTS, ['all']) as $t) {
                [$head, $rows] = $this->table($t);
                $zip->addFromString("biomed-$t.csv", $this->csv($head, $rows));
            }
            $zip->close();

            return response()->download($file, 'biomed-all-'.now()->format('Y-m-d').'.zip', ['Content-Type' => 'application/zip'])->deleteFileAfterSend();
        }
        [$head, $rows] = $this->table($type);

        return response()->streamDownload(fn () => print ($this->csv($head, $rows)), "biomed-$type-".now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function csv(array $head, $rows): string
    {
        $out = fopen('php://temp', 'w+');
        fwrite($out, "\xEF\xBB\xBF");
        fputcsv($out, $head);
        foreach ($rows as $row) {
            fputcsv($out, array_map(fn ($v) => is_string($v) && preg_match('/^[=+\-@]/', $v) ? "'".$v : (string) $v, $row));
        }
        rewind($out);

        return stream_get_contents($out);
    }

    private function table(string $type): array
    {
        return match ($type) {
            'users' => [['ID', 'Name', 'Email', 'Phone', 'Referral code', 'Referred by', 'Admin', 'Banned', 'Joined'],
                User::with('referrer:id,email')->orderBy('id')->get()->map(fn ($u) => [$u->id, $u->name, $u->email, $u->phone, $u->referral_code, $u->referrer?->email, $u->is_admin ? 'yes' : 'no', $u->banned_at ? 'yes' : 'no', $u->created_at])],
            'stores' => [['ID', 'Store', 'Owner', 'Email', 'City', 'Address', 'WhatsApp', 'Phone', 'Status', 'Verified', 'Ad slots', 'Created'],
                Store::with('user:id,email')->orderBy('id')->get()->map(fn ($s) => [$s->id, $s->name, $s->owner_name, $s->user?->email, $s->city, $s->address, $s->whatsapp, $s->phone, $s->status, $s->is_verified ? 'yes' : 'no', $s->ad_slots, $s->created_at])],
            'ads' => [['ID', 'Title', 'Store', 'Department', 'Condition', 'Quantity', 'Price', 'Status', 'Offer', 'Published'],
                Ad::with(['store:id,name', 'department:id,name'])->orderBy('id')->get()->map(fn ($a) => [$a->id, $a->title, $a->store?->name, $a->department?->name, $a->condition, $a->quantity, $a->call_for_price ? 'Contact for Price' : $a->price, $a->status, $a->is_offer ? 'yes' : 'no', $a->published_at])],
            'engineers' => [['ID', 'Name', 'Speciality', 'Services', 'City', 'Experience', 'WhatsApp', 'Phone', 'Emergency', 'Status', 'Verified', 'Created'],
                Engineer::orderBy('id')->get()->map(fn ($e) => [$e->id, $e->name, $e->speciality, $e->services, $e->city, $e->experience_years, $e->whatsapp, $e->phone, $e->emergency ? 'yes' : 'no', $e->status, $e->is_verified ? 'yes' : 'no', $e->created_at])],
            'requests' => [['ID', 'Title', 'Buyer', 'Buyer type', 'City', 'Condition', 'Quantity', 'Budget', 'WhatsApp', 'Status', 'Posted'],
                BuyerRequest::with('user:id,email')->orderBy('id')->get()->map(fn ($r) => [$r->id, $r->title, $r->user?->email, $r->buyer_type, $r->city, $r->condition, $r->quantity, $r->budget, $r->whatsapp, $r->status, $r->created_at])],
            'referrals' => [['Referrer', 'Referrer email', 'Code', 'Joined user', 'Joined email', 'Joined on', 'Has approved store'],
                User::whereNotNull('referred_by_id')->with(['referrer:id,name,email,referral_code', 'store:id,user_id,status'])->orderBy('id')->get()->map(fn ($u) => [$u->referrer?->name, $u->referrer?->email, $u->referrer?->referral_code, $u->name, $u->email, $u->created_at, $u->store?->status === 'approved' ? 'yes' : 'no'])],
            'packages' => [['User', 'Email', 'Package', 'Starts', 'Ends', 'Active', 'Amount', 'Note'],
                UserPackage::with('user:id,name,email')->orderBy('id')->get()->map(fn ($p) => [$p->user?->name, $p->user?->email, $p->package_name, $p->starts_on->toDateString(), $p->ends_on->toDateString(), $p->is_active ? 'yes' : 'no', $p->amount, $p->note])],
            'payments' => [['User', 'Email', 'Phone', 'Package', 'Price', 'Transaction ID', 'Description', 'Status', 'Sent'],
                \App\Models\PackagePayment::with('user:id,name,email,phone')->orderBy('id')->get()->map(fn ($p) => [$p->user?->name, $p->user?->email, $p->user?->phone, $p->package_name, $p->package_price, $p->transaction_id, $p->details, $p->status, $p->created_at])],
            'complaints' => [['Type', 'User', 'Email', 'Subject', 'Message', 'Status', 'Admin reply', 'Sent'],
                \App\Models\Complaint::with('user:id,name,email')->orderBy('id')->get()->map(fn ($c) => [$c->type, $c->user?->name, $c->user?->email, $c->subject, $c->message, $c->status, $c->admin_reply, $c->created_at])],
        };
    }
}
