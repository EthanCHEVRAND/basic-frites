<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nom', 'description', 'encadrant', 'date_heure', 'capacite'])]
class Activite extends Model
{
    protected function casts(): array
    {
        return [
            'date_heure' => 'datetime',
            'capacite' => 'integer',
        ];
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function placesDisponibles(): int
    {
        return max(0, $this->capacite - $this->reservations()->count());
    }
}
