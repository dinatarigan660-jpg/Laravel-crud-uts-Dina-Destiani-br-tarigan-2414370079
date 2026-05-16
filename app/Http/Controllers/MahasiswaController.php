<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MahasiswaController extends Controller
{
    public function index()
    {
        // Mengambil data dari database
        $mahasiswa = DB::table('mahasiswas')->get();
        
        // Menampilkan ke file index.blade.php yang ada stiker laptopnya
        return view('index', ['mahasiswa' => $mahasiswa]);
    }
}