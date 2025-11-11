<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;

class RoomController extends Controller
{
    // 🔹 GET /rooms → tampilkan semua ruangan
    public function index()
    {
        $rooms = Room::all();
        return response()->json([
            'message' => 'Daftar semua ruangan',
            'data' => $rooms
        ], 200);
    }

    // 🔹 GET /rooms/{id} → tampilkan satu ruangan berdasarkan ID
    public function show($id)
    {
        $room = Room::find($id);

        if (!$room) {
            return response()->json([
                'message' => 'Room tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'message' => 'Detail ruangan',
            'data' => $room
        ], 200);
    }

    // 🔹 POST /rooms → tambah ruangan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_ruangan' => 'required|string|max:100',
            'lokasi' => 'required|string|max:150',
            'kapasitas' => 'required|integer',
            'tipe_ruangan' => 'required|in:kelas,lab,meeting',
            'status' => 'required|in:tersedia,dipakai,perawatan'
        ]);

        $room = Room::create($validated);

        return response()->json([
            'message' => 'Room berhasil ditambahkan',
            'data' => $room
        ], 201);
    }

    // 🔹 PATCH /rooms/{id} → update data ruangan
    public function update(Request $request, $id)
    {
        $room = Room::find($id);

        if (!$room) {
            return response()->json([
                'message' => 'Room tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'nama_ruangan' => 'sometimes|string|max:100',
            'lokasi' => 'sometimes|string|max:150',
            'kapasitas' => 'sometimes|integer',
            'tipe_ruangan' => 'sometimes|in:kelas,lab,meeting',
            'status' => 'sometimes|in:tersedia,dipakai,perawatan'
        ]);

        $room->update($validated);

        return response()->json([
            'message' => 'Room berhasil diupdate',
            'data' => $room
        ], 200);
    }

    // 🔹 DELETE /rooms/{id} → hapus ruangan
    public function destroy($id)
    {
        $room = Room::find($id);

        if (!$room) {
            return response()->json([
                'message' => 'Room tidak ditemukan'
            ], 404);
        }

        $room->delete();

        return response()->json([
            'message' => 'Room berhasil dihapus'
        ], 200);
    }
}
