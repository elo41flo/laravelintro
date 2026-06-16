<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index() {
        $prenom = 'Elo';

        return view('home', [
            'prenom' => $prenom
        ]);
    }
}
