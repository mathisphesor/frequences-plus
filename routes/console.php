<?php
use App\Models\Competence;
use App\Models\Demande;
use Illuminate\Support\Facades\Artisan;

Artisan::command('demandes:competence {code}', function () {
    $code = $this->argument('code');
    if (!Competence::where('code', $code)->exists()) {
        $this->error('Compétence inconnue.');
        return 1;
    }
    $demandes = Demande::necessitant($code);
    if ($demandes->isEmpty()) {
        $this->info('Aucune demande.');
        return 0;
    }
    $this->table(['N°', 'Client', 'Date'], $demandes->map(fn ($demande) => [
        $demande->id, $demande->nom_client, $demande->date_demande->format('d/m/Y'),
    ])->all());
    return 0;
})->purpose('Lister les demandes nécessitant une compétence');
