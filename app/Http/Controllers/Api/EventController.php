<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class EventController extends Controller
{
    // 1. GET ALL (Public)
    public function index()
    {
        // ✅ CUKUP SATU BARIS
        // Model Event.php akan otomatis mengubah 'poster' jadi URL lengkap saat jadi JSON.
        $events = Event::latest()->get();
        
        return response()->json($events);
    }

    // 2. GET MY EVENTS (Profile Page)
    public function myEvents(Request $request)
    {
        // ✅ INI SUDAH BENAR
        $events = Event::where('user_id', $request->user()->id)->latest()->get();
        return response()->json($events);
    }

    // 3. SHOW DETAIL
    public function show($id)
    {
        $event = Event::find($id);
        
        if (!$event) {
            return response()->json(['message' => 'Event not found'], 404);
        }
        
        // ✅ INI SUDAH BENAR
        return response()->json($event);
    }

    // 4. CREATE (Sesuai AddEvent.jsx)
    public function store(Request $request)
    {
        // Validasi
        $validator = Validator::make($request->all(), [
            'nama_event'    => 'required|string',
            'penyelenggara' => 'required|string',
            'lokasi'        => 'required|string',
            'tanggal_mulai' => 'required|date',
            'slot_tenant'   => 'required',
            'harga_tenant'  => 'required',
            'email'         => 'required|email',
            'no_telepon'    => 'required|string',
            'deskripsi'     => 'nullable|string',
            'poster'        => 'nullable|image|max:2048',
            'bukti_perizinan'=> 'nullable|image|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Upload Poster (Menyimpan PATH, bukan URL) -> BENAR
        $posterPath = null;
        if ($request->hasFile('poster')) {
            $posterPath = $request->file('poster')->store('events/posters', 'public');
        }

        // Upload Bukti (Menyimpan PATH, bukan URL) -> BENAR
        $buktiPath = null;
        if ($request->hasFile('bukti_perizinan')) {
            $buktiPath = $request->file('bukti_perizinan')->store('events/documents', 'public');
        }

        // Simpan ke Database
        $event = Event::create([
            'user_id'       => $request->user()->id,
            'nama_event'    => $request->nama_event,
            'penyelenggara' => $request->penyelenggara,
            'lokasi'        => $request->lokasi,
            'tanggal_mulai' => $request->tanggal_mulai,
            'slot_tenant'   => $request->slot_tenant,
            'harga_tenant'  => $request->harga_tenant,
            'email'         => $request->email,
            'no_telepon'    => $request->no_telepon,
            'deskripsi'     => $request->deskripsi,
            'poster'        => $posterPath,
            'bukti_perizinan'=> $buktiPath,
        ]);

        return response()->json([
            'message' => 'Event berhasil dibuat',
            'data' => $event
        ], 201);
    }
    
    // ... Method update dan destroy ...
}