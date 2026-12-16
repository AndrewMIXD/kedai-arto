<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Masukan extends Model
{
    protected $table = 'masukan';

    protected $fillable = [
        'nama',
        'rating',
        'isi',
        'status',
        'ditangani_oleh',
    ];

    public function ditanganiOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ditangani_oleh');
    }
}