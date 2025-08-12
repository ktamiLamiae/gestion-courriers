<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Courrier extends Model
{
    use HasFactory;

    protected $casts = [
        'date_reception' => 'datetime',
        'date_envoi' => 'datetime',
    ];

    protected $fillable = [
        'type', 'expediteur_id', 'destinataire_id', 'statut_id', 'department_id','commentaire',
        'nature', 'reference_number', 'titre', 'description', 'file', 'deadline', 'date_reception', 'date_envoi'
    ];

    public function expediteur()
    {
        return $this->belongsTo(User::class, 'expediteur_id');
    }
    public function destinataire()
    {
        return $this->belongsTo(User::class, 'destinataire_id');
    }
    public function status()
    {
        return $this->belongsTo(Status::class, 'statut_id', 'id')->from('statuses');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function pieceJointe()
    {
        return $this->hasOne(PieceJointe::class);
    }

    public function historiques()
    {
        return $this->hasMany(HistoriqueStatut::class, 'courrier_id');
    }

    public function archive()
    {
        return $this->hasOne(Archive::class, 'courrier_id');
    }
}
