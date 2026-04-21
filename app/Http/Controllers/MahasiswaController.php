<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class MahasiswaController extends Controller
{
    // Method untuk menampilkan halaman utama Blade
    public function index()
    {
        return view('mahasiswa');
    }

    // Method untuk membaca file JSON dan mereturn sebagai JSON
    public function getData()
    {
        $path = storage_path('app/public/mahasiswa.json');
        
        // Cek apakah file ada
        if (!File::exists($path)) {
            return response()->json(['error' => 'File tidak ditemukan'], 404);
        }

        $json = File::get($path);
        $data = json_decode($json, true);

        return response()->json($data);
    }
}