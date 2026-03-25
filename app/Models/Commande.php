<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    protected $fillable = ['client_id', 'date'];

    // Une commande appartient à un seul client
    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
