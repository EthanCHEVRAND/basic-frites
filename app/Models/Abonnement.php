<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['formule_id', 'date_debut', 'date_fin'])]
class Abonnement extends Model
{
    protected function casts(): array
    {
        return [
            'date_debut' => 'date',
            'date_fin' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function formule(): BelongsTo
    {
        return $this->belongsTo(Formule::class);
    }

    public function estActif(): bool
    {
        if ($this->statut !== 'actif' || $this->date_debut === null || $this->date_fin === null) {
            return false;
        }

        $today = today();

        return $this->date_debut->lte($today) && $this->date_fin->gte($today);
    }
}
