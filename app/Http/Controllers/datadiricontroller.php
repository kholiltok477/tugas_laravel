<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DataDiriController extends Controller
{
    public function index()
    {
        $data = [
            'nama' => 'Muhammad Kholilurrohman',
            'nim' => '2023150046',
            'prodi' => 'Teknik Informatika',
            'email' => 'kholiltok477@gmail.com',
            'foto' => asset('images/foto-saya.jpg'),
        ];

        return view('datadiri', $data);
    }
}
