<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KontakController extends Controller
{
    public function index()
    {
        return view('kontak', [
            'email' => 'kholiltok477@gmail.com',
            'telepon' => '081327609847',
            'alamat' => 'Kendal, Indonesia'
        ]);
    }
}