<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'direction',
    'numero_courrier',
    'numero_arrivee',
    'date_courrier',
    'type_courrier_id',
    'division_id',
    'correspondant',
    'objet',
    'observation',
    'fichier_path',
    'fichier_nom_original',
    'user_id',
])]
class Courrier extends Model
{
    public const DIRECTION_DEPART = 'depart';

    public const DIRECTION_ARRIVEE = 'arrivee';

    protected function casts(): array
    {
        return [
            'date_courrier' => 'date',
        ];
    }

    public function typeCourrier(): BelongsTo
    {
        return $this->belongsTo(TypeCourrier::class);
    }

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeDepart(Builder $query): Builder
    {
        return $query->where('direction', self::DIRECTION_DEPART);
    }

    public function scopeArrivee(Builder $query): Builder
    {
        return $query->where('direction', self::DIRECTION_ARRIVEE);
    }

    public function isDepart(): bool
    {
        return $this->direction === self::DIRECTION_DEPART;
    }

    public function isArrivee(): bool
    {
        return $this->direction === self::DIRECTION_ARRIVEE;
    }
}
