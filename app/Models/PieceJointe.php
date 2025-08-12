<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PieceJointe extends Model
{
    use HasFactory;

    protected $fillable = [
        'file_path', 'file_name', 'courrier_id'
    ];

    public function courrier()
    {
        return $this->belongsTo(Courrier::class);
    }
}
