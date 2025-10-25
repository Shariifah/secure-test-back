<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Register a new tenant with owner user.
     */
    public function registerTenant(Request $request)
    {
        $data = $request->validate([
            'tenant_name' => 'required|string|max:100',
            'name'        => 'required|string|max:100',
            'email'       => 'required|email|unique:users,email',
            'password'    => 'required|min:6|confirmed',
        ]);

        $slug = Str::slug($data['tenant_name']) . '-' . Str::random(6);

        $tenant = null;
        $user = null;

        DB::transaction(function () use ($data, $slug, &$tenant, &$user) {
            $tenant = Tenant::create([
                'name' => $data['tenant_name'],
                'slug' => $slug,
            ]);

            $user = User::create([
                'name'      => $data['name'],
                'email'     => $data['email'],
                'password'  => Hash::make($data['password']),
                'tenant_id' => $tenant->id,
                'role'      => 'owner',
            ]);
        });

        $token = $user->createToken('api')->plainTextToken;

        return response()->json([
            'tenant' => [
                'id'   => $tenant->id,
                'name' => $tenant->name,
                'slug' => $tenant->slug,
            ],
            'user' => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
                'role'  => $user->role,
            ],
            'token' => $token,
        ], 201);
    }

    /**
     * Login user and return token.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => ['Les identifiants fournis sont incorrects.'],
            ]);
        }

        /** @var User $user */
        $user = Auth::user();
        $token = $user->createToken('api')->plainTextToken;

        return response()->json([
            'token'     => $token,
            'tenant_id' => $user->tenant_id,
            'role'      => $user->role,
            'user'      => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
            ],
        ]);
    }

    /**
     * Get authenticated user information.
     */
    public function me(Request $request)
    {
        return response()->json([
            'id'        => $request->user()->id,
            'name'      => $request->user()->name,
            'email'     => $request->user()->email,
            'role'      => $request->user()->role,
            'tenant_id' => $request->user()->tenant_id,
            'tenant'    => $request->user()->tenant,
        ]);
    }

    /**
     * Logout user (revoke token).
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Déconnexion réussie',
        ]);
    }
}
