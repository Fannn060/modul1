<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function index()
    {
        $data = [
            'nama' => 'Dr. Ahmad Fauzi',
            'mata_kuliah' => 'Pemrograman Web Lanjut',
        ];
        return view('dosen.index', compact('data'));
    }
}
