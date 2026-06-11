<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agent extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'phone',
        'photo',
    ];

    public function user()
{
    return $this->belongsTo(User::class);
}

public function biens()
{
    return $this->hasMany(Bien::class);
}

public function clients()
{
    return $this->hasMany(Client::class);
}

}
