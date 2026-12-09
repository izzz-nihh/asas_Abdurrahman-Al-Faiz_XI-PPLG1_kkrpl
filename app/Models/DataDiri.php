<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DataDiri extends Model
{
    protected $table = 'data_diri';

    protected $fillable = [
        'user_id',
        'foto',
        'alamat',
        'jenis_kelamin',
        'agama',
        'kewarganegaraan',
        'status',
        'tentang_saya',
        'kontak',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}