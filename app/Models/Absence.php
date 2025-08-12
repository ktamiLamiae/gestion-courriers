<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absence extends Model
{
    use HasFactory;

    // protected $table = 'absences';

    protected $fillable = [
        'user_id',
        'date_debut',
        'date_fin',
        'motif',
        'statut',
        'approuve_par',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approuvePar()
    {
        return $this->belongsTo(User::class, 'approuve_par');
    }
}
