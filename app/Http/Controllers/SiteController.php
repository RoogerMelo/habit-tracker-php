<?php

namespace App\Http\Controllers;

class SiteController extends Controller
{
    public function index()
    {
        $name = 'Roger Melo';
        $habits = ['Estudar', 'Trabalhar', 'Dormir', 'Comer', 'Treinar'];

        return view('home' , [
            'name' => $name,
            'habits' => $habits
        ]);
    }
}

