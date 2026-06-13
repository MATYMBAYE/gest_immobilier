<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'bien_id', 'client_id', 'agent_id',
        'type', 'montant', 'commission', 'date_transaction'
    ];

    public function bien()    { return $this->belongsTo(Bien::class); }
    public function client()  { return $this->belongsTo(Client::class); }
    public function agent()   { return $this->belongsTo(User::class, 'agent_id'); }
    public function contrat()
{
    return $this->hasOne(Contrat::class);
}
}
