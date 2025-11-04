<?php

// app/Http/Controllers/WisataController.php

namespace App\Http\Controllers;

use App\Models\Wisata; // Impor Wisata
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Impor Auth

class WisataController extends Controller
{
    /**
     * [API] Mengambil SEMUA data wisata.
     */
    public function index()
    {
        // Nanti kita bisa isi data dummy ke sini
        return Wisata::all();
    }

    /**
     * [API] Mengambil HANYA wisata favorit milik user.
     */
    public function getFavorites(Request $request)
    {
        // Ambil user yang sedang login (via token)
        $user = $request->user();

        // Kembalikan data favoritnya
        return response()->json($user->favorites);
    }

    /**
     * [API] Menambah/Menghapus favorit (Toggle).
     */
    public function toggleFavorite(Request $request, $id)
    {
        $user = $request->user();

        // 'toggle' adalah fungsi magic Laravel untuk many-to-many
        // Jika ada, dia hapus. Jika tidak ada, dia tambah.
        $user->favorites()->toggle($id);

        return response()->json([
            'message' => 'Favorite status updated.'
        ]);
    }
}
