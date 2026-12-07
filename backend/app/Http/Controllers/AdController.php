<?php

namespace App\Http\Controllers;

use App\Models\Ad;
use App\Models\AdImage;
use App\Models\Department;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdController extends Controller
{
    public const MAX_IMAGES = 5;

    private function listQuery()
    {
        $userId = auth('sanctum')->id() ?? 0;

        return Ad::with(['images', 'store:id,name,city,is_verified,logo', 'department:id,name'])
            ->withExists(['favoritedBy as is_favorite' => fn ($q) => $q->where('users.id', $userId)]);
    }

    public function index(Request $request)
    {
        return $this->listQuery()->where('status', 'published')
            ->when($request->q, fn ($q, $v) => $q->where(fn ($w) => $w->where('title', 'like', "%$v%")->orWhere('description', 'like', "%$v%")->orWhere('make', 'like', "%$v%")))
            ->when($request->department_id, fn ($q, $v) => $q->where('department_id', $v))
            ->when($request->condition, fn ($q, $v) => $q->where('condition', $v))
            ->when($request->store_id, fn ($q, $v) => $q->where('store_id', $v))
            ->when($request->city, fn ($q, $v) => $q->whereHas('store', fn ($s) => $s->where('city', $v)))
            ->when($request->boolean('offers'), fn ($q) => $q->where('is_offer', true))
            ->orderByDesc('priority')
            ->latest('published_at')
            ->paginate(20);
    }

    public function categories(Request $request)
    {
        $filter = fn ($q) => $q->where('status', 'published')->where('condition', $request->input('condition', 'new'));

        return Department::where('is_archived', false)->whereHas('ads', $filter)->withCount(['ads' => $filter])->orderBy('sort_order')->get();
    }

    public function show(Ad $ad)
    {
        $user = auth('sanctum')->user();
        abort_unless($ad->status === 'published' || ($user && ($user->is_admin || $user->id === $ad->user_id)), 404);

        $ad = $this->listQuery()->with(['properties', 'sections', 'store'])->findOrFail($ad->id);
        if (! $ad->store->is_verified || $ad->store->status !== 'approved') {
            $ad->store->makeHidden(['whatsapp']);
        }
        if ($ad->store->hide_contact) {
            $ad->store->makeHidden(['whatsapp', 'email']);
        }

        return $ad;
    }

    public function mine(Request $request)
    {
        return $this->listQuery()->where('user_id', $request->user()->id)->latest()->get();
    }

    public function favorites(Request $request)
    {
        return $this->listQuery()->where('status', 'published')
            ->whereHas('favoritedBy', fn ($q) => $q->where('users.id', $request->user()->id))
            ->latest()
            ->get();
    }

    public function save(Request $request, ?Ad $ad = null)
    {
        $user = $request->user();
        $store = $user->store;
        abort_unless($store && $store->status === 'approved', 403, 'You need an approved store to post ads.');
        abort_if($ad && $ad->user_id !== $user->id, 403);
        abort_if($ad && $ad->status === 'banned', 403, 'This ad is banned and cannot be edited.');
        $used = $user->ads()->whereNotIn('status', ['archived', 'banned'])->count();
        abort_if(! $ad && $used >= $store->ad_slots, 403, "Ad limit reached ($store->ad_slots). Contact support to get more ad slots.");

        $data = $request->validate([
            'title' => 'required|string|max:200',
            'description' => 'required|string|max:5000',
            'department_id' => 'required|exists:departments,id',
            'make' => 'nullable|string|max:100',
            'model' => 'nullable|string|max:100',
            'manufactured_on' => 'nullable|date',
            'condition' => 'required|in:new,used,refurbished,disposables,pharma',
            'quantity' => 'required|integer|min:1',
            'call_for_price' => 'nullable|boolean',
            'price' => 'exclude_if:call_for_price,1,true|required|numeric|min:0',
            'images' => 'nullable|array|max:5',
            'images.*' => 'image|max:5120',
            'properties' => 'nullable|array|max:20',
            'properties.*.label' => 'required|string|max:100',
            'properties.*.value' => 'required|string|max:255',
            'sections' => 'nullable|array|max:10',
            'sections.*.title' => 'required|string|max:150',
            'sections.*.body' => 'required|string|max:3000',
        ]);
        $submit = $request->boolean('submit');
        $callForPrice = $request->boolean('call_for_price');
        $fields = Arr::except($data, ['images', 'properties', 'sections', 'price', 'call_for_price']) + [
            'call_for_price' => $callForPrice,
            'price' => $callForPrice ? null : $data['price'],
            'status' => $submit ? 'review' : 'draft',
            'rejection_reason' => null,
        ];

        $ad = DB::transaction(function () use ($ad, $fields, $data, $request, $user, $store, $submit) {
            if ($ad) {
                $ad->update($fields);
            } else {
                $ad = Ad::create($fields + ['user_id' => $user->id, 'store_id' => $store->id]);
            }
            $ad->properties()->delete();
            $ad->properties()->createMany($data['properties'] ?? []);
            $ad->sections()->delete();
            $ad->sections()->createMany($data['sections'] ?? []);
            $order = (int) $ad->images()->max('sort_order');
            foreach ($request->file('images', []) as $file) {
                $ad->images()->create(['path' => $file->store('ads', 'public'), 'sort_order' => ++$order]);
            }
            $count = $ad->images()->count();
            $max = min(self::MAX_IMAGES, (int) (Setting::find('max_ad_images')?->value ?: self::MAX_IMAGES));
            abort_if($count > $max, 422, "You can add up to $max photos per ad.");
            abort_if($count === 0, 422, 'Add at least one photo.');

            return $ad;
        });

        return $this->show($ad);
    }

    public function destroy(Request $request, Ad $ad)
    {
        abort_unless($ad->user_id === $request->user()->id, 403);
        Storage::disk('public')->delete($ad->images->pluck('path')->all());
        $ad->delete();

        return ['ok' => true];
    }

    public function archive(Request $request, Ad $ad)
    {
        abort_unless($ad->user_id === $request->user()->id && $ad->status === 'published', 403);
        $ad->update(['status' => 'archived']);

        return ['ok' => true];
    }

    public function deleteImage(Request $request, AdImage $image)
    {
        abort_unless($image->ad->user_id === $request->user()->id, 403);
        Storage::disk('public')->delete($image->path);
        $image->delete();

        return ['ok' => true];
    }

    public function favorite(Request $request, Ad $ad)
    {
        $changes = $request->user()->favorites()->toggle($ad->id);

        return ['is_favorite' => count($changes['attached']) > 0];
    }

    public function report(Request $request, Ad $ad)
    {
        $data = $request->validate([
            'reason' => 'required|in:not_medical,spam,scam,inappropriate,other',
            'description' => 'nullable|string|max:1000',
        ]);
        $ad->reports()->create($data + ['user_id' => $request->user()->id]);

        return ['ok' => true];
    }
}
