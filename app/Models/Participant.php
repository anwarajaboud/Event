<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Participant extends Model
{
    protected $table = 'participant';
    protected $primaryKey = 'id_Participant';

    protected $fillable = [
        'id_user',
        'id_event'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function event()
    {
        return $this->belongsTo(Evenement::class, 'id_event', 'id_event');
    }
}