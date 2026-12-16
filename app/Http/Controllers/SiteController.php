<?php

namespace App\Http\Controllers;

class SiteController extends Controller
{
    public function index()
    {
        $name = 'Roger Melo';
        $habits = ['Estudar', 'Trabalhar', 'Dormir', 'Comer', 'Treinar'];

        return view('home', compact('name', 'habits'));
    }

    public function dashboard()
    {
        return view('dashboard');
    }
}

