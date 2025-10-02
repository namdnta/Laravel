<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Contactcontroller extends Controller
{
    public function index()
    {
        return view('kontak', [
            'title' => 'Kontak',
            'email' => 'nanditameddina@gmail.com',
            'telepon' => '+62 123 456 789'
        ]);
    }
}
