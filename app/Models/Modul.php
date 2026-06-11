<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Alumne;
use App\Models\Professor;

class Modul extends Model
{
    protected $table = 'moduls';

    public function professor()
    {
        return $this->belongsTo(Professor::class);
    }

    public function alumnes()
    {
        return $this->belongsToMany(Alumne::class, 'alumne_modul', 'modul_id');
    }

    public function cognomsNomProfessor()
    {
        return $this->professor->cognoms . ', ' . $this->professor->nom;
    }

    public static function filter($table1, $table2, $field1, $field2, $value)
    {
        return Self::join($table2, "$table1.$field1", '=', "$table2.$field2")
            ->where("$table1.$field1", $value)->select("$table1.*");
    }
}
