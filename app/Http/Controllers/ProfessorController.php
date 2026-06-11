<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Professor;
use Illuminate\Validation\Rule;

class ProfessorController extends Controller
{
    public function index(Request $request) {
        if ($request->ordenar_per && $request->direccio) {
            $professors = Professor::sortBy($request->ordenar_per, $request->direccio);

            return view('professors.dashboard', ['professors' => $professors, 'ordenar_per' => $request->ordenar_per, 'direccio' => $request->direccio]);
        }

        $professors = Professor::all();

        return view('professors.dashboard', ['professors' => $professors, 'ordenar_per' => null, 'direccio' => null]);
    }

    public function create(Request $request) {
        if($request->isMethod('post')) {
            $validated = $request->validate([
                'nom' => 'required|string',
                'cognoms' => 'required|string',
                'email' => 'required|string|email|unique:professors',
                'foto' => 'nullable|image'
            ]);

            $professor = new Professor();
            $professor->nom = $validated['nom'];
            $professor->cognoms = $validated['cognoms'];
            $professor->email = $validated['email'];

            if($request->file('foto')) {
                $file = $request->file('foto');
                $filename = $request->nom . "_" . $request->cognoms . "." . $file->extension();
                $file->move(public_path(env('RUTA_FOTOS')), $filename);
                $professor->foto = $filename;
            } else {
                $professor->foto = null;
            }

            $professor->save();

            return redirect()->route('professor_index')->with('status', 'Nou professor creat!');
        }

        return view('professors.form');
    }

    public function edit (Request $request, $id) {
        $professor = Professor::find($id);

        if ($request->isMethod("POST")) {
            $validated = $request->validate([
                'nom' => 'required|string',
                'cognoms' => 'required|string',
                'email' => ['required', 'string', 'email', Rule::unique('professors', 'email')->ignore($professor->id)],
                'foto' => 'nullable|image'
            ]);

            $professor->nom = $validated['nom'];
            $professor->cognoms = $validated['cognoms'];
            $professor->email = $validated['email'];

            if (($request->file('foto') || $request->del_foto) && $professor->foto) {
                $file_path = public_path(env('RUTA_FOTOS')) . '/' . $professor->foto;
                unlink($file_path);
                $professor->foto = null;
            }

            if ($request->file('foto')) {
                $file = $request->file('foto');
                $filename = $request->nom . "_" . $request->cognoms . "." . $file->extension();
                $file->move(public_path(env('RUTA_FOTOS')), $filename);
                $professor->foto = $filename;
            }

            $professor->save();

            return redirect()->route('professor_index')->with('status', "Professor $professor->cognoms, $professor->nom actualitzat!");
        }

        return view('professors.form', ['professor' => $professor]);
    }

    public function delete($id) {
        $professor = Professor::find($id);
        $professor->delete();

        return redirect()->route('professor_index')->with('status', "Professor eliminat!");
    }
}
