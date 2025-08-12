<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Archive extends Model
{
    use HasFactory;

    protected $fillable = [
        'courrier_id', 'date_archivage',
    ];

    public function courrier()
    {
        return $this->belongsTo(Courrier::class);
    }
}
