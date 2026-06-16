<?php

namespace App\Http\Controllers;
use App\Models\Ressource;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RessourceController extends Controller
{
    public function index(): View
{
    $ressources = [
        (object) ['id' => 1, 'nom' => 'Pomme'],
        (object) ['id' => 2, 'nom' => 'Banane'],
        (object) ['id' => 3, 'nom' => 'Poire'],
    ];

    return view('ressources.index', [
        'ressources' => $ressources
    ]);
}

    public function show($id): View
{
    // On simule la recherche d'une ressource
    $ressource = (object) ['id' => $id, 'nom' => 'Ressource numéro ' . $id];

    return view('ressources.show', ['ressource' => $ressource]);
}
}
