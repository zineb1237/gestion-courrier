<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['code', 'nom'])]
class Division extends Model
{
    public function courriers(): HasMany
    {
        return $this->hasMany(Courrier::class);
    }
}
