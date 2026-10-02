<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Register user baru.
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => [
                'required',
                'confirmed',
                'min:8',
                'regex:/[A-Za-z]/',
                'regex:/[0-9]/',
            ],
        ]);

        // Model User sudah menggunakan cast 'hashed',
        // sehingga password akan di-hash otomatis.
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'peran' => 'mahasiswa',
        ]);

        $token = $user->createToken('token-perangkat', [
            'mahasiswa:baca',
        ])->plainTextToken;

        return response()->json([
            'sukses' => true,
            'pesan' => 'Registrasi berhasil',
            'data' => [
                'user' => $user,
                'token' => $token,
            ],
        ], 201);
    }

    /**
     * Login user.
     */
    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $data['email'])->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Email atau password salah.'],
            ]);
        }

        $user->terakhir_login = now();
$user->save();

        $abilities = $user->peran === 'admin'
            ? ['mahasiswa:baca', 'mahasiswa:tulis']
            : ['mahasiswa:baca'];

        $token = $user->createToken(
            'token-perangkat',
            $abilities
        )->plainTextToken;

        return response()->json([
            'sukses' => true,
            'pesan' => 'Login berhasil',
            'data' => [
                'user' => $user,
                'token' => $token,
            ],
        ]);
    }

    /**
     * Menampilkan profil user yang sedang login.
     */
    public function profil(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'sukses' => true,
            'data' => [
                'user' => $user,
                'abilities' => $request->user()->currentAccessToken()->abilities,
            ],
        ]);
    }

    /**
     * Mengubah password user yang sedang login.
     */
    public function ubahPassword(Request $request)
    {
        $data = $request->validate([
            'password_lama' => ['required', 'string'],
            'password_baru' => [
                'required',
                'confirmed',
                'min:8',
                'regex:/[A-Za-z]/',
                'regex:/[0-9]/',
            ],
        ]);

        $user = $request->user();

        // Verifikasi password lama.
        if (!Hash::check($data['password_lama'], $user->password)) {
            return response()->json([
                'sukses' => false,
                'pesan' => 'Password lama tidak sesuai',
            ], 422);
        }

        // User model menggunakan cast 'hashed',
        // sehingga password akan di-hash otomatis ketika disimpan.
        $user->password = $data['password_baru'];
        $user->save();

        return response()->json([
            'sukses' => true,
            'pesan' => 'Password berhasil diubah',
        ]);
    }

    /**
     * Logout dari perangkat/token saat ini.
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'sukses' => true,
            'pesan' => 'Logout berhasil',
        ]);
    }

    /**
     * Logout dari semua perangkat/token.
     */
    public function logoutSemua(Request $request)
    {
        $request->user()->tokens()->delete();

        return response()->json([
            'sukses' => true,
            'pesan' => 'Semua token berhasil dihapus',
        ]);
    }
}