<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hewan extends Model
{
    use HasFactory;

    protected $table = 'hewans';
    protected $fillable = [
        'nama', 'nama_latin', 'jenis', 'deskripsi', 'gambar', 'habitat_id'
    ];

    public function habitat()
    {
        return $this->belongsTo(Habitat::class);
    }
}
