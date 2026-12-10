<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            foreach ([['RES-N1', 'Réseau'], ['SYS-N1', 'Système'], ['SEC-N2', 'Sécurité avancée']] as [$code, $libelle]) {
                DB::table('competences')->updateOrInsert(['code' => $code], ['libelle' => $libelle]);
            }
            $cas = [
                ['Garage Lefèvre', '2026-11-28', [['Installer le commutateur', 85, ['RES-N1']], ['Configurer le serveur', 120, ['RES-N1', 'SYS-N1']]]],
                ['Cabinet Roussel', '2026-11-14', [['Raccorder les postes', 75, ['RES-N1']]]],
                ['Atelier Martin', '2026-11-20', [['Installer le système', 95, ['SYS-N1']]]],
            ];
            foreach ($cas as [$client, $date, $prestations]) {
                $demande = \App\Models\Demande::firstOrCreate(['nom_client' => $client, 'date_demande' => $date]);
                foreach ($prestations as [$libelle, $prix, $codes]) {
                    $cle = ['demande_id' => $demande->id, 'libelle' => $libelle];
                    DB::table('prestations')->updateOrInsert($cle, ['prix' => $prix]);
                    $prestation = \App\Models\Prestation::where($cle)->firstOrFail();
                    $prestation->competences()->sync(\App\Models\Competence::whereIn('code', $codes)->pluck('id'));
                }
            }
        });
    }
}
