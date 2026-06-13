<?php

namespace App\Models;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\Factories\HasFactory; // ✅ bon namespace
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // ✅ pour la suppression logique
use Spatie\MediaLibrary\MediaCollections\Models\Media;
class Bien extends Model implements HasMedia

{
    use HasFactory, SoftDeletes;
use InteractsWithMedia;
    protected $fillable = [
        'agent_id', 'type', 'transaction', 'prix', 'surface',
        'adresse', 'quartier', 'latitude', 'longitude', 'statut'
    ];
public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(200)
            ->height(200)
            ->sharpen(10)
            ->nonQueued(); // utile en dev pour générer immédiatement
    }

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function visites()
    {
        return $this->hasMany(Visite::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
    public function disponibilites(){
    return $this->hasMany(Disponibilite::class)
                ->where('actif', true)
                ->orderBy('jour')
                ->orderBy('heure_debut');
    }
    public function demandes()
{
    return $this->hasMany(Demande::class);
}
}
