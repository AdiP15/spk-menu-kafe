<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    public const KATEGORI = ['kopi' => 'Kopi', 'non-kopi' => 'Non-kopi', 'makanan' => 'Makanan'];

    protected $fillable = ['nama', 'kategori'];

    public function scores(): HasMany
    {
        return $this->hasMany(Score::class);
    }
}
