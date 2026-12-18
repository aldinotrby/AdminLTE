<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subbidang extends Model
{
    protected $table = 'tbsubbidang';

    protected $primaryKey = 'id_subbidang';

    public $timestamps = false;

    protected $fillable = ['subbidang', 'id_bidang'];

    public function bidang(): BelongsTo
    {
        return $this->belongsTo(Bidang::class, 'id_bidang', 'id_bidang');
    }

    public function items(): HasMany
    {
        return $this->hasMany(Item::class, 'id_subbidang', 'id_subbidang');
    }
}
