<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function inicio()
    {
        return view('inicio');
    }

    public function servicios()
    {
        return view('servicios');
    }

    public function nosotros()
    {
        return view('nosotros');
    }
}