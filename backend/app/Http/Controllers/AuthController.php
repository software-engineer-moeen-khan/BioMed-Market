<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->merge(['referral_code' => trim((string) $request->referral_code) ?: null]);
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:users',
            'phone' => 'nullable|string|max:30',
            'password' => 'required|string|min:6',
            'referral_code' => 'nullable|string|exists:users,referral_code',
        ]);
        $user = User::create($data);
        if (! empty($data['referral_code'])) {
            $user->forceFill(['referred_by_id' => User::where('referral_code', $data['referral_code'])->value('id')])->save();
        }

        return ['token' => $user->createToken('app')->plainTextToken, 'user' => $user->fresh()];
    }

    public function login(Request $request)
    {
        $data = $request->validate(['email' => 'required|email', 'password' => 'required|string']);
        $user = User::where('email', $data['email'])->first();
        abort_unless($user && Hash::check($data['password'], $user->password), 422, 'Wrong email or password.');

        return ['token' => $user->createToken('app')->plainTextToken, 'user' => $user];
    }

    public function me(Request $request)
    {
        if ($request->user()->is_admin) {
            InsightsController::remindExpiring();
        }
        return $request->user()->load(['store', 'currentPackage'])->loadCount(['referrals', 'notifications as unread_count' => fn ($q) => $q->whereNull('read_at')]);
    }

    public function update(Request $request)
    {
        $request->user()->update($request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'nullable|string|max:30',
        ]));

        return $request->user();
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return ['ok' => true];
    }

    public function destroy(Request $request)
    {
        $user = $request->user();
        $user->tokens()->delete();
        $user->delete();

        return ['ok' => true];
    }

    public function notifications(Request $request)
    {
        return $request->user()->notifications()->latest()->limit(100)->get();
    }

    public function readNotifications(Request $request)
    {
        $request->user()->notifications()->whereNull('read_at')->update(['read_at' => now()]);

        return ['ok' => true];
    }
}
