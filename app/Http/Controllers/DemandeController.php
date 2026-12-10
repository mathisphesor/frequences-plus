<?php
namespace App\Http\Controllers;

use App\Models\Demande;
use Illuminate\Http\Request;

class DemandeController
{
    public function index()
    {
        $demandes = Demande::orderByDesc('date_demande')->orderByDesc('id')->get();
        return view('demandes.index', compact('demandes'));
    }

    public function show(Demande $demande)
    {
        $demande->load('prestations.competences');
        return view('demandes.show', compact('demande'));
    }

    public function create()
    {
        return view('demandes.create');
    }

    public function store(Request $request)
    {
        $donnees = $request->validate([
            'nom_client' => ['required', 'string', 'max:255'],
            'date_demande' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
        ], [
            'nom_client.required' => 'Indiquez le nom du client.',
            'nom_client.max' => 'Le nom est limité à 255 caractères.',
            'date_demande.required' => 'Indiquez la date de la demande.',
            'date_demande.date_format' => 'La date est invalide.',
            'date_demande.before_or_equal' => 'La date ne peut pas être future.',
        ]);
        return redirect()->route('demandes.show', Demande::create($donnees))->with('message', 'Demande enregistrée.');
    }
}
