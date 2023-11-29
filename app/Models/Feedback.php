<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    use HasFactory;

    protected $table = 'feedbacks';

    protected $fillable = [
        'name',
        'jenis_rawat',
        'bagian_id',
        'indikator',
        'saran_kritik',

    ];

    public function bagian()
    {
        return $this->belongsTo(Bagian::class);
    }
}
