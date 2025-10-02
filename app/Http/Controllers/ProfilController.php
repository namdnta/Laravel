<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function profil()
    {
       $data = [
            'nama' => 'Nandita Meddina',
            'kelas' => 'XI RPL 2',
            'sekolah' => 'SMK Raden Umar Said',
            'alamat' => 'Pride Of Wina',
        ];
        return view('profil', compact('data'));
    }

    public function kontak()
    {
        $data = [
            'email' => 'nanditameddina@gmail.com',
            'telepon' => '0811180710'
        ];
        return view('kontak', compact('data'));
    }

    public function home()  
    {
        return view('home');
    }
}

