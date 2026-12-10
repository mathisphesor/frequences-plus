<?php
namespace App\Http\Controllers;

use App\Models\Demande;
use Illuminate\Http\Request;

class DemandeController
{
    public function index(Request $request)
    {
        $competences = \App\Models\Competence::orderBy('code')->get();
        $code = $request->query('code');
        $inconnu = $code !== null && (!is_string($code) || !$competences->containsStrict('code', $code));
        $demandes = match (true) {
            $inconnu => collect(),
            $code === null => Demande::orderByDesc('date_demande')->orderByDesc('id')->get(),
            default => Demande::necessitant($code),
        };
        return view('demandes.index', compact('demandes', 'competences', 'code', 'inconnu'));
    }

    public function show(Demande $demande)
    {
        $demande->load('prestations.competences');
        return view('demandes.show', compact('demande'));
    }

    public function destroy(Demande $demande)
    {
        $demande->delete();
        return redirect()->route('demandes.index')->with('message', 'Demande supprimée.');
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
