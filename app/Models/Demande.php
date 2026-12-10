<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Demande extends Model
{
    public $timestamps = false;
    protected $dateFormat = 'Y-m-d';
    protected $fillable = ['nom_client', 'date_demande'];
    protected $casts = ['date_demande' => 'date'];

    public static function necessitant(string $codeCompetence): \Illuminate\Database\Eloquent\Collection
    {
        return static::whereHas('prestations.competences', fn ($query) => $query->where('code', $codeCompetence))
            ->orderByDesc('date_demande')
            ->orderByDesc('id')
            ->get();
    }

    public function prestations(): HasMany
    {
        return $this->hasMany(Prestation::class);
    }
}
