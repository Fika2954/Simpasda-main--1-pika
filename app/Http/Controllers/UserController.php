<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;


class UserController extends Controller
{
    /**
     * Approve user oleh admin DLH
     */
    public function approve(Request $request)
    {
        // validasi input
        $request->validate([
            'user_id' => 'required|exists:users,id'
        ]);

        // ambil user
        $user = User::find($request->user_id);

        // update status
        $user->status = 'approved';
        $user->save();

        return response()->json([
            'message' => 'User berhasil di-approve',
            'data' => $user
        ]);
    }

    /**
     * List semua user (optional, buat admin)
     */
    public function index()
    {
        $users = User::all();

        return response()->json($users);
    }

    public function scanQr($kode)
    {
        $nasabah = User::where(
            'kode_nasabah',
            $kode
        )
        ->where('role', 'nasabah')
        ->first();

        if (!$nasabah) {

            return response()->json([
                'message' => 'Nasabah tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'id' => $nasabah->id,
            'name' => $nasabah->name,
            'alamat' => $nasabah->alamat,
            'kode_nasabah' => $nasabah->kode_nasabah,
        ]);
    }

    public function indexNasabah()
    {
        return response()->json([
            'jumlah_user' => User::count(),
            'nasabah' => User::where('role', 'nasabah')->get()
        ]);
    }

    public function showNasabah($id)
    {
        $nasabah = User::findOrFail($id);

        return response()->json($nasabah);
    }

    public function updateNasabah(Request $request, $id)
    {
        $nasabah = User::findOrFail($id);

        $nasabah->update([
            'name' => $request->name,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
        ]);

        return response()->json([
            'message' => 'Berhasil update'
        ]);
    }

    public function destroyNasabah($id)
    {
        $nasabah = User::findOrFail($id);

        $nasabah->delete();

        return response()->json([
            'message' => 'Berhasil dihapus'
        ]);
    }

    public function updateStatusNasabah(Request $request, $id)
    {
        $nasabah = User::findOrFail($id);

        $nasabah->update([
            'status' => $request->status
        ]);

        return response()->json([
            'message' => 'Status berhasil diperbarui'
        ]);
    }

    public function storeNasabah(Request $request)
    {
        $nasabah = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'password' => bcrypt($request->password),
            'role' => 'nasabah'
        ]);

        return response()->json([
            'message' => 'Nasabah berhasil ditambahkan',
            'data' => $nasabah
        ]);
    }

}