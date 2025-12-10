<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Buku;
use App\Models\Profile;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class PengembalianController extends Controller
{
    public function index()
    {
        // data profile pengguna login
        $iduser = Auth::id();
        $profile = Profile::where('users_id', $iduser)->first();

        // ambil semua transaksi peminjaman yang belum dikembalikan
        $peminjaman = Peminjaman::with('user', 'buku')
            ->whereNull('tanggal_pengembalian')
            ->orderBy('id', 'desc')
            ->get();

        return view('pengembalian.pengembalian', [
            'profile' => $profile,
            'peminjaman' => $peminjaman
        ]);
    }

    public function pengembalian(Request $request)
    {
        $request->validate([
            'peminjaman_id' => 'required'
        ]);

        $peminjaman = Peminjaman::findOrFail($request->peminjaman_id);

        $tanggal_pengembalian = now()->toDateString();

        // hitung telat dengan urutan BENAR
        $selisih = Carbon::parse($peminjaman->tanggal_wajib_kembali)
                    ->diffInDays($tanggal_pengembalian, false);

        $tarif_denda = 1000;
        $denda = 0;

        if ($selisih > 0) {
            $denda = $selisih * $tarif_denda;
        }

        // simpan
        $peminjaman->update([
            'tanggal_pengembalian' => $tanggal_pengembalian,
            'denda' => $denda
        ]);

        // update status buku
        $buku = Buku::find($peminjaman->buku_id);
        $buku->status = 'In Stock';
        $buku->save();

        return redirect('/peminjaman')->with('success', 'Pengembalian berhasil!');
    }


}
