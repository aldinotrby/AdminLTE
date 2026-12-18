<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Item extends Model
{
    protected $table = 'tbitem';

    protected $primaryKey = 'id_item';

    public $timestamps = false;

    protected $fillable = ['id_subbidang', 'item', 'nilai'];

    protected function casts(): array
    {
        return ['nilai' => 'integer'];
    }

    public function subbidang(): BelongsTo
    {
        return $this->belongsTo(Subbidang::class, 'id_subbidang', 'id_subbidang');
    }
}
