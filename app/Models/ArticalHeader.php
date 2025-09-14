<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ArticalHeader extends Model
{
    public $timestamps=false;
    public function Decsription(): HasMany
    {
        return $this->hasMany(Description::class);
    }
}
