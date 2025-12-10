<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Profile;
use App\Models\Kategori;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{

    public function __construct()
    {
        // $this->middleware('auth');
         $this->middleware('auth')->except(['landing', 'detail']);
    }

    public function landing()
    {
        // Ambil semua buku dari tabel 'buku'
        $books = DB::table('buku')->get();

        return view('landingpage.landing', compact('books'));
    }

    public function detail($id)
    {
        $book = Buku::findOrFail($id);

        return view('landingpage.detail', compact('book'));
    }

    public function index()
    {
        $iduser = Auth::id();
        $profile = Profile::where('users_id',$iduser)->first();
        $kategori = Kategori::count();
        $buku = Buku::count();
        $user = User::where('isAdmin','0')->count();
        $riwayat_pinjam = Peminjaman::with(['user','buku'])->orderBy('updated_at','desc')->get();
        $jumlah_riwayat = Peminjaman::count();
        $pinjamanUser = Peminjaman::where('users_id',$iduser)->where('tanggal_pengembalian',null)->count();

        if(Auth::user()->isAdmin==1) {
            return view('AdminDashboard',compact('kategori','buku','user','profile','riwayat_pinjam','jumlah_riwayat'));
            }
            else{
            return view('AnggotaDashboard',compact('kategori','buku','profile','user','pinjamanUser'));
            }
    }
}
