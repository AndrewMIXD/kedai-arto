<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Masukan extends Model
{
    protected $table = 'masukan';

    protected $fillable = [
        'nama', 'rating', 'isi', 'status', 'ditangani_oleh',
    ];

    public function penangan()
    {
        return $this->belongsTo(User::class, 'ditangani_oleh');
    }
}
