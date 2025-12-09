<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EtudiantInfo extends Model
{
    use HasFactory;

    protected $guarded = [];

    // Relation : Appartient à un User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relation : Appartient à une Filière
    public function filiere()
    {
        return $this->belongsTo(Filiere::class);
    }
}