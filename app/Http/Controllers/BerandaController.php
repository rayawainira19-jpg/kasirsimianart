<?php

namespace App\Http\Controllers;

class BerandaController extends Controller
{
    public function index()
    {
        return redirect('/dashboard');
    }

    public function profil()
    {
        return view('profil');
    }
}
