<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Modul;
use App\Models\Professor;

class ModulController extends Controller
{
    public function index(Request $request) {
        $moduls = Modul::all();
        $professors = Professor::all();

        if($request->filtrar && $request->filtrar !== 0) {
            $professor = Professor::find($request->filtrar);
            $moduls = Modul::filter("moduls", "professors", "professor_id", "id", $request->filtrar)->get();
            return view('moduls.dashboard', data: ['moduls' => $moduls, 'professors' => $professors, 'professor' => $professor]);
        }

        return view('moduls.dashboard', data: ['moduls' => $moduls, 'professors' => $professors, 'professor' => null]);
    }

    public function create (Request $request) {
        $professors = Professor::all();

        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'nom' => 'required|string',
                'hores' => 'required|integer',
                'professor_id' => 'nullable|integer|exists:professors,id'
            ]);

            $modul = new Modul();
            $modul->nom = $validated['nom'];
            $modul->hores = $validated['hores'];
            $modul->professor_id = $validated['professor_id'] ?? null;

            $modul->save();

            return redirect()->route('modul_index')->with('status', 'Nou mòdul creat!');
        }

        return view('moduls.form', ['professors' => $professors]);
    }

    public function edit (Request $request, $id) {
        $professors = Professor::all();
        $modul = Modul::find($id);

        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'nom' => 'required|string',
                'hores' => 'required|integer',
                'professor_id' => 'nullable|integer|exists:professors,id'
            ]);

            $modul->nom = $validated['nom'];
            $modul->hores = $validated['hores'];
            $modul->professor_id = $validated['professor_id'] ?? null;

            $modul->save();

            return redirect()->route('modul_index')->with('status', "Mòdul $modul->nom actualitzat!");
        }

        return view('moduls.form', ['modul' => $modul, 'professors' => $professors]);
    }

    public function delete ($id) {
        $modul = Modul::find($id);
        $modul->delete();

        return redirect()->route('modul_index')->with('status', 'Mòdul eliminat!');
    }
}
