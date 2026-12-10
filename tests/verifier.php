<?php
// Lancer depuis la racine avec php tests/verifier.php après composer install.
use App\Models\Competence;
use App\Models\Demande;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();
config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:',
    'database.connections.sqlite.url' => null, 'database.connections.sqlite.foreign_key_constraints' => true]);
DB::purge('sqlite');
function verifier(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
    echo "OK — $message\n";
}
verifier(Artisan::call('migrate', ['--force' => true]) === 0, 'Migrations dans une base en mémoire');
verifier(Artisan::call('db:seed', ['--force' => true]) === 0, 'Chargement des exemples');
$clients = Demande::necessitant('RES-N1')->pluck('nom_client')->all();
verifier($clients === ['Garage Lefèvre', 'Cabinet Roussel'], 'Filtrage réseau, tri et absence de doublons');
verifier(Artisan::call('demandes:competence', ['code' => 'RES-N1']) === 0, 'Commande réseau');
$sortie = Artisan::output();
verifier(str_contains($sortie, 'Garage Lefèvre') && str_contains($sortie, 'Cabinet Roussel') && !str_contains($sortie, 'Atelier Martin'), 'Clients du tableau Artisan');
foreach (['SEC-N2' => 'Aucune demande.', 'INCONNU' => 'Compétence inconnue.'] as $code => $message) {
    Artisan::call('demandes:competence', ['code' => $code]);
    verifier(trim(Artisan::output()) === $message, $message);
}
$garage = Demande::where('nom_client', 'Garage Lefèvre')->firstOrFail();
$ids = $garage->prestations()->pluck('id');
$garage->delete();
verifier(DB::table('prestations')->whereIn('id', $ids)->doesntExist(), 'Prestations du garage supprimées');
verifier(DB::table('competence_prestation')->whereIn('prestation_id', $ids)->doesntExist(), 'Liens du garage supprimés');
verifier(Competence::count() === 3 && Demande::necessitant('RES-N1')->pluck('nom_client')->all() === ['Cabinet Roussel'], 'Compétences et liens des autres demandes conservés');
