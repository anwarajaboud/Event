<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Evenement extends Model
{
    use HasFactory;

    protected $table = 'evenement';
    protected $primaryKey = 'id_event';

    protected $fillable = [
        'Nom',
        'Description',
        'date_heure',
        'id_user'
    ];

    protected $casts = [
        'date_heure' => 'datetime'
    ];

    public function createur()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function participants()
    {
        return $this->hasMany(Participant::class, 'id_event', 'id_event');
    }

    public function isUserParticipating($userId)
    {
        return $this->participants()->where('id_user', $userId)->exists();
    }
}