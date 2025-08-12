<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pointage extends Model
{
    use HasFactory;
    // protected $table = 'pointages';

    protected $fillable = [
        'user_id',
        'date',
        'type_pointage',
        'heure_arrivee',
        'heure_depart',
        'statut',
        'motif',
        'type_conge',
        'nb_jours',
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
    public function getFormattedDateAttribute()
    {
        return \Carbon\Carbon::parse($this->date)->format('d-m-Y');
    }

    public function getHeureArriveeFormattedAttribute()
    {
        return \Carbon\Carbon::parse($this->heure_arrivee)->format('H:i');
    }

    public function getHeureDepartFormattedAttribute()
    {
        return \Carbon\Carbon::parse($this->heure_depart)->format('H:i');
    }
}
