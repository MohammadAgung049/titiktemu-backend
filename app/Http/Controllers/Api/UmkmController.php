<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class UmkmController extends Controller
{
    // 1. GET ALL (Untuk Halaman List Public - UmkmPage)
    // Menampilkan semua UMKM (idealnya yang status approved)
    public function index()
    {
        $umkms = Umkm::latest()->get(); 
        // Nanti bisa diganti: Umkm::where('status', 'approved')->latest()->get();
        return response()->json($umkms);
    }

    // 2. GET MY UMKM (Khusus untuk ReviewPage User)
    public function myUmkm(Request $request)
    {
        // Ambil UMKM milik user yang sedang login
        $umkms = Umkm::where('user_id', $request->user()->id)->latest()->get();
        return response()->json($umkms);
    }

    // 3. GET DETAIL (Untuk UmkmDetailPage)
    public function show($id)
    {
        $umkm = Umkm::find($id);

        if (!$umkm) {
            return response()->json(['message' => 'UMKM tidak ditemukan'], 404);
        }

        return response()->json($umkm);
    }

    // 4. CREATE / STORE (Untuk AddUmkm)
    public function store(Request $request)
    {
        // Validasi Input
        $validator = Validator::make($request->all(), [
            'nama_usaha' => 'required|string|max:255',
            'kategori'   => 'required|string',
            'lokasi'     => 'required|string',
            'deskripsi'  => 'required|string',
            'no_wa'      => 'required|string', // <--- TAMBAHKAN INI
            'foto'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'bukti_perizinan' => 'nullable|image|mimes:jpeg,png,jpg,pdf|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Handle Upload Foto
        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('umkm', 'public');
        }

        // Handle Upload Bukti
        $buktiPath = null;
        if ($request->hasFile('bukti_perizinan')) {
            $buktiPath = $request->file('bukti_perizinan')->store('documents', 'public');
        }

        // Simpan ke Database
        $umkm = Umkm::create([
            'user_id'    => $request->user()->id,
            'nama_usaha' => $request->nama_usaha,
            'kategori'   => $request->kategori,
            'lokasi'     => $request->lokasi,
            'deskripsi'  => $request->deskripsi,
            'no_wa'      => $request->no_wa, // <--- TAMBAHKAN INI JUGA
            'foto'       => $fotoPath,
            'bukti_perizinan' => $buktiPath,
            'status'     => 'pending',
        ]);

        return response()->json([
            'message' => 'UMKM berhasil didaftarkan',
            'data'    => $umkm
        ], 201);
    }
}