<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Disponibilite extends Model
{
    use HasFactory;

    protected $fillable = ['bien_id', 'jour', 'heure_debut', 'heure_fin', 'actif'];

    const JOURS = [
        0 => 'Lundi',
        1 => 'Mardi',
        2 => 'Mercredi',
        3 => 'Jeudi',
        4 => 'Vendredi',
        5 => 'Samedi',
        6 => 'Dimanche',
    ];

    public function bien()
    {
        return $this->belongsTo(Bien::class);
    }

    public function getNomJourAttribute(): string
    {
        return self::JOURS[$this->jour] ?? '—';
    }
}