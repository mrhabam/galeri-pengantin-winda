<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KontenProfil extends Model
{
    use HasFactory;

    protected $table = 'konten_profils';
    protected $primaryKey = 'konten_id';

    protected $fillable = [
        'judul',
        'jenis_konten',
        'isi',
        'file_media',
        'diperbarui_oleh',
    ];

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diperbarui_oleh', 'user_id');
    }
}