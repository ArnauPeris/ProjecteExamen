<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Modul;
use App\Models\Grup;

class Professor extends Model
{
    protected $table = "professors"; // Especifica el nom de la taula en la base de dades.

    public function moduls() {
        return $this->hasMany(Modul::class);
    }

    public function grups() {
        return $this->hasMany(Grup::class);
    }

    public static function sortBy ($field, $direction) {
        return Self::orderBy($field, $direction)->get();
    }

    /**
     * Funció per assignar tutors de grup. Retorna tots els professors
     * que no estàn assignats com a tutor de grup (no tenen el seu professor_id a la taula grups)
     * @param mixed $table1
     * @param mixed $table2
     * @param mixed $field1
     * @param mixed $field2
     */
    public static function findNoAssigned ($table1, $table2, $field1, $field2) {
        return Self::leftJoin("$table1", "$table1.$field1", "=", "$table2.$field2")
            ->whereNull("$table1.$field1")->select("$table2.*");
    }

    /**
     * Funció per assignar tutors de grup a l'editar. Retorna tots els professors
     * que no estàn assignats com a tutor de grup I EL QUE ESTÀ ASSIGNAT COM A TUTOR DEL
     * GRUP QUE S'ESTÀ EDITANT.
     * @param mixed $table1
     * @param mixed $table2
     * @param mixed $field1
     * @param mixed $field2
     * @param mixed $curGroupId
     */
    public static function findNoAssignedAndCur($table1, $table2, $field1, $field2, $curGroupId) {
        $first = Self::join("$table1", "$table1.$field1", '=', "$table2.$field2")
            ->where("$table1.id", "$curGroupId")->select("$table2.*");

        return Self::findNoAssigned($table1, $table2, $field1, $field2)
            ->union($first);
    }
}
