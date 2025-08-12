<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conge extends Model
{
    use HasFactory;

    protected $table = 'conges';

    protected $fillable = [
        'user_id',
        'type_conge',
        'date_debut',
        'date_fin',
        'nb_jours',
        'motif',
        // 'approuve_par',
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
