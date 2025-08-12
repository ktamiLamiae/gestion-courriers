<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistoriqueStatut extends Model
{
    use HasFactory;

    protected $fillable = [
        'courrier_id', 'statut_id', 'date_statut',
    ];

    public function courrier()
    {
        return $this->belongsTo(Courrier::class);
    }

    public function statut()
    {
        return $this->belongsTo(Status::class);
    }
}