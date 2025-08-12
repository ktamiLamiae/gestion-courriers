<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    use HasFactory;
    protected $table = 'statuses';

    protected $fillable = [
        'name'
    ];

    public function courriers()
    {
        return $this->hasMany(Courrier::class, 'statut_id');
    }

    public function historiqueStatuts()
    {
        return $this->hasMany(HistoriqueStatut::class, 'statut_id');
    }
}
