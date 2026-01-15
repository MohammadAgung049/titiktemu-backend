<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
// use Illuminate\Support\Facades\Password; // ❌ Dimatikan karena butuh Email
// use Illuminate\Support\Str; // ❌ Dimatikan karena Reset Password dimatikan

class AuthController extends Controller
{
    // --- 1. REGISTER (DAFTAR) ---
    public function register(Request $request)
    {
        // Validasi
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'no_hp' => 'required|string|unique:users', // Pastikan tabel users sudah pakai no_hp
            'password' => 'required|string|min:8'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Buat User
        $user = User::create([
            'name' => $request->name,
            'no_hp' => $request->no_hp,
            'password' => Hash::make($request->password),
        ]);

        // Buat Token
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Registrasi Berhasil',
            'data' => $user,
            'token' => $token,
            'token_type' => 'Bearer'
        ], 201);
    }

    // --- 2. LOGIN (MASUK) ---
    public function login(Request $request)
    {
        // Validasi input dulu biar rapi
        $validator = Validator::make($request->all(), [
            'no_hp' => 'required|string',
            'password' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Cek Login (Auth::attempt otomatis hash password input dan bandingkan dgn db)
        if (!Auth::attempt(['no_hp' => $request->no_hp, 'password' => $request->password])) {
            return response()->json([
                'message' => 'No Ponsel atau Password salah'
            ], 401);
        }

        // Jika berhasil, ambil data user
        $user = User::where('no_hp', $request->no_hp)->firstOrFail();
        
        // Hapus token lama (Opsional: biar 1 HP 1 Login)
        // $user->tokens()->delete(); 

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login success',
            'token' => $token,
            'user' => $user
        ]);
    }

    // --- 3. LOGOUT (KELUAR) ---
    public function logout(Request $request)
    {
        // Menghapus token yang sedang digunakan saat ini
        if ($request->user()) {
            $request->user()->currentAccessToken()->delete();
            return response()->json(['message' => 'Berhasil logout']);
        }
        
        return response()->json(['message' => 'Tidak ada user login'], 401);
    }

    /* ========================================================================
    ⚠️ CATATAN PENTING FITUR LUPA PASSWORD:
    ========================================================================
    Fitur di bawah ini (forgotPassword & resetPassword) default-nya Laravel 
    MENGHARUSKAN adanya kolom 'email' di database.
    
    Karena project ini Full 'No HP', fitur ini TIDAK BISA DIPAKAI langsung.
    
    Solusi jika mau fitur lupa password dengan No HP:
    1. Harus langganan API WhatsApp (seperti Twilio/Wablas).
    2. Kirim kode OTP ke WA user.
    3. User input OTP -> Baru boleh ganti password.
    
    Untuk sekarang, fitur ini saya matikan (comment) agar tidak error.
    ========================================================================
    */

    /*
    public function forgotPassword(Request $request)
    {
        // Code ini akan ERROR karena kolom 'email' tidak ada di database
    }

    public function resetPassword(Request $request)
    {
       // Code ini akan ERROR
    }
    */
}