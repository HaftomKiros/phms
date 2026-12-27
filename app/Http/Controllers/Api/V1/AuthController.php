<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\PermissionCatalog;
use App\Support\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages(['email' => __('Invalid credentials.')]);
        }

        // Issue a token bound to the user's default press membership.
        $membership = $user->pressMemberships()->where('is_default', true)->first()
            ?? $user->pressMemberships()->first();

        $token = $user->createToken('membership-'.$membership?->id);

        return response()->json([
            'token' => $token->plainTextToken,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'is_super_admin' => $user->isSuperAdmin(),
                'press' => $membership?->printingPress?->only(['id', 'name', 'slug', 'currency']),
                'role' => $membership?->role,
            ],
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json(['message' => 'Logged out.']);
    }

    public function me(Request $request)
    {
        $user = $request->user();
        $membership = TenantContext::membership();

        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
            'press' => $membership?->printingPress?->only(['id', 'name', 'slug', 'currency', 'timezone']),
            'role' => $membership?->role,
            'role_label' => $membership ? PermissionCatalog::ROLE_LABELS[$membership->role] ?? $membership->role : null,
            'branch_id' => $membership?->branch_id,
            'permissions' => $membership
                ? PermissionCatalog::matrix()[$membership->role] ?? []
                : ($user->isSuperAdmin() ? PermissionCatalog::allPermissions() : []),
        ]);
    }
}
