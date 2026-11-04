<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function visiMisi()
    {
        return view('pages.profil.visi-misi');
    }

    public function sejarah()
    {
        return view('pages.profil.sejarah');
    }

    public function nasab()
    {
        return view('pages.profil.nasab');
    }

    public function sanad()
    {
        return view('pages.profil.sanad-keilmuan');
    }
}
