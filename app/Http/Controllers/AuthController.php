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

        if (! $member) {
            return response()->json([
                'message' => 'Akun member belum terdaftar. Silakan klik tab "Daftar Baru" untuk mendaftar.',
            ], 422);
        }

        if (! Hash::check($password, $member->password)) {
            return response()->json([
                'message' => 'Password member salah! Silakan periksa kembali password Anda.',
            ], 422);
        }

        $request->session()->put('member_id', $member->id);
        $request->session()->put('member_name', $member->name);

        return response()->json([
            'success' => true,
            'member_name' => $member->name,
        ]);
    }

    /**
     * Pendaftaran Member Syafea baru ke tabel users database MySQL.
     */
    public function registerMember(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'phone' => ['required', 'string', 'min:8', 'max:25'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Nama lengkap minimal 2 karakter.',
            'phone.required' => 'Nomor WhatsApp wajib diisi.',
            'phone.min' => 'Nomor WhatsApp minimal 8 digit.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar sebagai Member. Silakan login.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $name = trim($validated['name']);
        $phone = trim($validated['phone']);
        $email = strtolower(trim($validated['email']));

        if (User::where('phone', $phone)->where('role', 'member')->exists()) {
            return response()->json([
                'message' => 'Nomor WhatsApp ini sudah terdaftar sebagai Member. Silakan login.',
            ], 422);
        }

        $username = User::where('username', $name)->exists()
            ? $name . '_' . random_int(100, 999)
            : $name;

        $member = User::create([
            'name' => $name,
            'username' => $username,
            'role' => 'member',
            'email' => $email,
            'phone' => $phone,
            'password' => Hash::make($validated['password']),
        ]);

        $request->session()->put('member_id', $member->id);
        $request->session()->put('member_name', $member->name);

        return response()->json([
            'success' => true,
            'member_name' => $member->name,
            'message' => "Pendaftaran Member berhasil! Selamat datang, {$member->name}.",
        ], 201);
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
