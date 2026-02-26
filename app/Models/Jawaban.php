<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jawaban extends Model
{
    use HasFactory;
    protected $table = 'jawaban';
    protected $fillable = ['pertanyaan_id', 'category_id', 'teks', 'nilai_cf'];
    protected $with = ['category', 'pertanyaan'];

    public function pertanyaan()
    {
        return $this->belongsTo(Pertanyaan::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
