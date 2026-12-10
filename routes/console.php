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

Artisan::command('compte:creer {email}', function () {
    $email = $this->argument('email');
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || \App\Models\User::where('email', $email)->exists()) {
        $this->error('Adresse invalide ou déjà utilisée.');
        return 1;
    }
    $password = $this->secret('Choisissez un mot de passe de 12 caractères minimum');
    if (mb_strlen((string) $password) < 12) {
        $this->error('Mot de passe trop court.');
        return 1;
    }
    $user = new \App\Models\User();
    $user->email = $email;
    $user->password = \Illuminate\Support\Facades\Hash::make($password);
    $user->save();
    $this->info('Compte créé.');
    return 0;
})->purpose('Créer un compte local');
