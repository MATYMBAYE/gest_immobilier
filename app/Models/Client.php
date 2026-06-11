<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
    'nom',
    'prenom',
    'telephone',
    'email',
    'adresse',
    'type_pref',
    'budget_min',
    'budget_max',
    'agent_id',
];


    // 🔗 Relations

    // Lien vers l’utilisateur (compte client)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Lien vers l’agent référent
    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    // Historique des visites
    public function visites()
    {
        return $this->hasMany(Visite::class);
    }

    // Historique des transactions
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
