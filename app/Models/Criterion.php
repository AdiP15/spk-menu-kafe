<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Criterion extends Model
{
    protected $table = 'criteria';

    protected $fillable = ['kode', 'nama', 'jenis', 'bobot'];

    protected function casts(): array
    {
        return ['bobot' => 'float'];
    }

    public function scores(): HasMany
    {
        return $this->hasMany(Score::class, 'criteria_id');
    }
}
