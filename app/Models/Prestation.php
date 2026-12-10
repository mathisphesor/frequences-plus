<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Prestation extends Model
{
    public $timestamps = false;
    protected $casts = ['prix' => 'decimal:2'];

    public function demande(): BelongsTo
    {
        return $this->belongsTo(Demande::class);
    }

    public function competences(): BelongsToMany
    {
        return $this->belongsToMany(Competence::class);
    }
}
