<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HasilDiagnosa extends Model
{
    use HasFactory;

    protected $table = 'hasildiagnosa';

    protected $fillable = [
        'user_id',
        'gaya_belajar_dominan',
        'nilai_cf_visual',
        'nilai_cf_auditory',
        'nilai_cf_read_write',
        'nilai_cf_kinesthetic'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
