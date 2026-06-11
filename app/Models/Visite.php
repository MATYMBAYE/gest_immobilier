<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Visite extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id', 'bien_id', 'agent_id',
        'date_visite', 'heure', 'statut', 'rapport'
    ];

    public function client()  { return $this->belongsTo(Client::class); }
    public function bien()    { return $this->belongsTo(Bien::class); }
    public function agent()   { return $this->belongsTo(User::class, 'agent_id'); }
}
