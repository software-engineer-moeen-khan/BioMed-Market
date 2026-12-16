<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Faq;
use App\Models\Headline;
use App\Models\Hospital;
use App\Models\Notification;
use App\Models\Package;
use App\Models\User;
use Illuminate\Http\Request;

class ContentController extends Controller
{
    private const TYPES = [
        'hospitals' => [Hospital::class, 'sort_order', [
            'name' => 'required|string|max:150',
            'speciality' => 'nullable|string|max:150',
            'city' => 'required|string|max:100',
            'address' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:150',
            'website' => 'nullable|url:http,https|max:255',
            'logo' => 'nullable|image|max:5120',
        ]],
        'packages' => [Package::class, 'sort_order', [
            'name' => 'required|string|max:100',
            'tagline' => 'nullable|string|max:200',
            'price' => 'required|string|max:60',
            'features' => 'nullable|string|max:2000',
            'is_featured' => 'nullable|boolean',
            'is_subscribable' => 'nullable|boolean',
            'needs_details' => 'nullable|boolean',
            'details_prompt' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0|max:999',
        ]],
        'faqs' => [Faq::class, 'sort_order', [
            'question' => 'required|string|max:255',
            'answer' => 'required|string|max:3000',
            'sort_order' => 'nullable|integer|min:0|max:999',
        ]],
        'promos' => [\App\Models\Promo::class, 'sort_order', [
            'logo' => 'nullable|image|max:5120',
            'link' => 'nullable|url|max:255',
            'placement' => 'required|in:home,ad',
        ]],
        'headlines' => [Headline::class, 'sort_order', ['text' => 'required|string|max:200']],
        'announcements' => [Announcement::class, 'id', [
            'title' => 'required|string|max:150',
            'body' => 'required|string|max:500',
        ]],
    ];

    public function index(Request $request, string $type)
    {
        [$model, $order] = self::TYPES[$type];

        return $model::when($type === 'hospitals' && $request->city, fn ($q) => $q->where('city', $request->city))
            ->orderBy($order, $type === 'announcements' ? 'desc' : 'asc')->orderBy('id')
            ->get();
    }

    /** Admin drag and drop: ids in their new order. */
    public function reorder(Request $request, string $type)
    {
        $model = $type === 'departments' ? \App\Models\Department::class : self::TYPES[$type][0];
        foreach ($request->validate(['ids' => 'required|array', 'ids.*' => 'integer'])['ids'] as $i => $id) {
            $model::whereKey($id)->update(['sort_order' => $i + 1]);
        }

        return ['ok' => true];
    }

    public function save(Request $request, string $type, ?int $id = null)
    {
        [$model, , $rules] = self::TYPES[$type];
        $data = $request->validate($rules);
        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store($type, 'public');
        } else {
            unset($data['logo']);
        }
        foreach (['is_featured', 'is_subscribable', 'needs_details', 'sort_order'] as $number) {
            if (isset($rules[$number])) {
                $data[$number] = (int) ($data[$number] ?? 0);
            }
        }
        if (! $id && in_array($type, ['hospitals', 'headlines', 'promos'])) {
            $data['sort_order'] = $model::max('sort_order') + 1; // new ones go to the end
        }
        $row = $id ? $model::findOrFail($id) : new $model;
        $row->fill($data)->save();

        if ($type === 'announcements' && ! $id) {
            $now = now();
            Notification::insert(User::pluck('id')->map(fn ($userId) => [
                'user_id' => $userId,
                'title' => $row->title,
                'body' => $row->body,
                'created_at' => $now,
                'updated_at' => $now,
            ])->all());
        }

        return $row;
    }

    public function destroy(string $type, int $id)
    {
        self::TYPES[$type][0]::findOrFail($id)->delete();

        return ['ok' => true];
    }
}
