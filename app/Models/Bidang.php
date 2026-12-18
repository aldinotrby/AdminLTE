<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bidang extends Model
{
    protected $table = 'tbbidang';

    protected $primaryKey = 'id_bidang';

    public $timestamps = false;

    protected $fillable = ['bidang'];

    public function subbidangs(): HasMany
    {
        return $this->hasMany(Subbidang::class, 'id_bidang', 'id_bidang');
    }
}
