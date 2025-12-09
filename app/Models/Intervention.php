<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Intervention extends Model
{
    use HasFactory;

    // Autorise Laravel à remplir tous les champs
    protected $guarded = [];

    // Relation : Une intervention appartient à un Client
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    // Relation : Une intervention est faite par un Technicien (User)
    public function technicien()
    {
        return $this->belongsTo(User::class, 'technicien_id');
    }
}