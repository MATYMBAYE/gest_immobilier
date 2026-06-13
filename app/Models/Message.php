<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = ['demande_id', 'user_id', 'contenu', 'lien', 'contrat_id', 'lu'];

    public function demande()
    {
        return $this->belongsTo(Demande::class);
    }

    public function expediteur()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function contrat()
    {
        return $this->belongsTo(Contrat::class);
    }
}