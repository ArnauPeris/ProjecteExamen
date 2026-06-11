<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Alumne;
use App\Models\Professor;

class Grup extends Model
{
    protected $table = 'grups';

    public function alumnes() {
        return $this->hasMany(Alumne::class);
    }

    public function professor() {
        return $this->belongsTo(Professor::class);
    }

    public function cognomsNomProfessor() {
        return $this->professor->cognoms . ', ' . $this->professor->nom;
    }
}
