<?php

namespace App\Http\Controllers\Citoyen;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PublicationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        // TODO: Implémenter la liste des publications
        return view('citoyen.publications.index');
    }

    public function show($publication)
    {
        // TODO: Implémenter l'affichage d'une publication
        return view('citoyen.publications.show', compact('publication'));
    }

    public function download($publication)
    {
        // TODO: Implémenter le téléchargement d'une publication
        // return response()->download(...);
    }
}
