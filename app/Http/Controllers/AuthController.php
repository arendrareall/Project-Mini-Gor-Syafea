<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Login Member Syafea dengan validasi password di backend.
     */
    public function loginMember(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'identity' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string'],
        ]);

        $identity = trim($validated['identity']);
        $password = $validated['password'];

        $member = User::query()
            ->where('role', 'member')
            ->where(function ($q) use ($identity) {
                $q->where('username', $identity)
                    ->orWhere('name', $identity)
                    ->orWhere('email', $identity)
                    ->orWhere('phone', $identity);
            })
            ->first();

        if ($member) {
            if (! Hash::check($password, $member->password)) {
                return response()->json([
                    'message' => 'Password member salah! Gunakan password member yang benar (Default: member123).',
                ], 422);
            }
        } else {
            // Dukung pendaftaran/login cepat member terdaftar dengan sandi standar member123
            if ($password !== 'member123') {
                return response()->json([
                    'message' => 'Password member salah! Gunakan password member yang benar (Default: member123).',
                ], 422);
            }

            $slug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '.', $identity));
            $uniqueEmail = trim($slug, '.') . '.' . substr(md5($identity . microtime()), 0, 5) . '@member.syafea.test';

            $member = User::create([
                'name' => $identity,
                'username' => User::where('username', $identity)->exists() ? $identity . '_' . rand(10, 99) : $identity,
                'role' => 'member',
                'email' => $uniqueEmail,
                'phone' => preg_match('/^[0-9+]{8,15}$/', $identity) ? $identity : null,
                'password' => Hash::make($password),
            ]);
        }

        $request->session()->put('member_id', $member->id);
        $request->session()->put('member_name', $member->name);

        return response()->json([
            'success' => true,
            'member_name' => $member->name,
        ]);
    }

    /**
     * Logout Member wajib konfirmasi password.
     */
    public function logoutMember(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'string'],
        ]);

        $memberId = $request->session()->get('member_id');
        $member = $memberId ? User::find($memberId) : null;

        $isValid = $member
            ? Hash::check($validated['password'], $member->password)
            : ($validated['password'] === 'member123');

        if (! $isValid) {
            return response()->json([
                'message' => 'Password salah! Sesi member tetap aktif demi keamanan.',
            ], 422);
        }

        $request->session()->forget(['member_id', 'member_name']);

        return response()->json([
            'success' => true,
            'message' => 'Berhasil keluar dari akun Member Syafea dengan aman.',
        ]);
    }

    /**
     * Login Admin Pengelola (wajib nama petugas yang bertugas + kredensial admin).
     */
    public function loginAdmin(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'staff_name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string'],
        ]);

        $admin = User::query()
            ->where('username', trim($validated['username']))
            ->where('role', 'admin')
            ->first();

        if (! $admin || ! Hash::check($validated['password'], $admin->password)) {
            return response()->json([
                'message' => 'Username atau password admin salah!',
            ], 422);
        }

        $staffName = trim($validated['staff_name']);

        $request->session()->put('admin_id', $admin->id);
        $request->session()->put('admin_staff_name', $staffName);

        return response()->json([
            'success' => true,
            'staff_name' => $staffName,
            'redirect' => route('admin.index'),
        ]);
    }

    /**
     * Logout Admin wajib verifikasi password sebelum keluar / pindah halaman.
     */
    public function logoutAdmin(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'string'],
            'redirect_to' => ['nullable', 'string'],
        ]);

        $adminId = $request->session()->get('admin_id');
        $admin = $adminId ? User::find($adminId) : User::where('role', 'admin')->first();

        if (! $admin || ! Hash::check($validated['password'], $admin->password)) {
            return response()->json([
                'message' => 'Password admin salah! Sesi petugas tetap aktif demi audit.',
            ], 422);
        }

        $staffName = $request->session()->get('admin_staff_name', $admin->name);
        $request->session()->forget(['admin_id', 'admin_staff_name']);

        return response()->json([
            'success' => true,
            'staff_name' => $staffName,
            'redirect_to' => $validated['redirect_to'] ?? null,
        ]);
    }

    /**
     * Login Pemilik GOR.
     */
    public function loginOwner(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string'],
        ]);

        $owner = User::query()
            ->where('username', trim($validated['username']))
            ->where('role', 'owner')
            ->first();

        if (! $owner || ! Hash::check($validated['password'], $owner->password)) {
            return response()->json([
                'message' => 'Username atau password pemilik salah!',
            ], 422);
        }

        $request->session()->put('owner_id', $owner->id);

        return response()->json([
            'success' => true,
            'redirect' => route('owner.index'),
        ]);
    }

    /**
     * Logout Pemilik GOR wajib konfirmasi password.
     */
    public function logoutOwner(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'string'],
            'redirect_to' => ['nullable', 'string'],
        ]);

        $ownerId = $request->session()->get('owner_id');
        $owner = $ownerId ? User::find($ownerId) : User::where('role', 'owner')->first();

        if (! $owner || ! Hash::check($validated['password'], $owner->password)) {
            return response()->json([
                'message' => 'Password pemilik salah! Portal tetap terkunci aman.',
            ], 422);
        }

        $request->session()->forget('owner_id');

        return response()->json([
            'success' => true,
            'redirect_to' => $validated['redirect_to'] ?? null,
        ]);
    }
}
