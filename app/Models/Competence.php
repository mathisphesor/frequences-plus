<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Competence extends Model
{
    public $timestamps = false;

    public function prestations(): BelongsToMany
    {
        return $this->belongsToMany(Prestation::class);
    }
}
