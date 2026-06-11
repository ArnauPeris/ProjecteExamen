<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Modul;
use App\Models\Grup;
use Exception;
use Illuminate\Support\Facades\DB;

class Alumne extends Model
{
    protected $table = 'alumnes';

    protected $fillable = [
        'nom',
        'cognoms',
        'dni',
        'data_naixement',
        'telefon',
        'grup_id',
    ];

    public function grup()
    {
        return $this->belongsTo(Grup::class);
    }

    public function moduls()
    {
        return $this->belongsToMany(Modul::class, 'alumne_modul', 'alumne_id')
            ->withPivot('nota');
    }

    public function grupNom()
    {
        return $this->grup ? $this->grup->nom : "-";
    }

    public function getModulsWithNotes()
    {
        return $this->moduls->map(function ($modul) {
            $nota = $modul->pivot->nota;

            return $modul->nom . ' (' . ($nota !== null ? $nota : '-') . ')';
        })->implode("\n");
    }


    public static function inserirAlumneMatricula($validated, $request)
    {
        DB::transaction(function () use ($validated, $request) {
            $alumne = Self::create([
                'nom' => $validated['nom'],
                'cognoms' => $validated['cognoms'],
                'dni' => $validated['dni'],
                'data_naixement' => $validated['naixement'],
                'telefon' => $validated['telefon'] ?? null,
                'grup_id' => $validated['grup_id'] ?? null,
            ]);

            $actius = $request->actiu ?? [];
            $notes = $validated['nota'] ?? [];
            $dades = [];

            foreach ($actius as $modulId => $value) {
                $dades[$modulId] = [
                    'nota' => $notes[$modulId] ?? null
                ];
            }

            $alumne->moduls()->attach($dades);

            if ($request->has('test_err')) {
                throw new Exception("Prova de rollback");
            }

            return $alumne;
        });
    }

    public static function actualitzarAlumneMatricula($validated, $request, $id)
    {
        DB::transaction(function () use ($validated, $request, $id) {
            $alumne = Self::with('moduls')->find($id);
            $alumne->nom = $validated['nom'];
            $alumne->cognoms = $validated['cognoms'];
            $alumne->dni = $validated['dni'];
            $alumne->data_naixement = $validated['naixement'];
            $alumne->telefon = $validated['telefon'] ?? null;
            $alumne->grup_id = $validated['grup_id'] ?? null;

            $actius = $request->actiu ?? [];
            $notes = $validated['nota'] ?? [];
            $dades = [];

            foreach ($actius as $modulId => $value) {
                $dades[$modulId] = [
                    'nota' => $notes[$modulId] ?? null
                ];
            }

            $alumne->moduls()->sync($dades);

            if ($request->has('test_err')) {
                throw new Exception("Prova de rollback");
            }

            return $alumne->save();
        });
    }

    public static function cerca($cerca_text = null, $nota = null, $operador = 'and')
    {
        return Self::where(function ($q) use ($cerca_text) {

            if ($cerca_text) {
                $q->where('dni', 'like', "%{$cerca_text}%")
                    ->orWhere('cognoms', 'like', "%{$cerca_text}%");
            }
        })->when($nota !== null, function ($q) use ($nota, $operador) {
            if ($operador === 'and') {
                $q->whereHas('moduls', function ($q2) use ($nota) {
                    $q2->where('nota', $nota);
                });
            } else {
                $q->orWhereHas('moduls', function ($q2) use ($nota) {
                    $q2->where('nota', $nota);
                });
            }
        })->get();
    }
}
