<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Grup;
use App\Models\Professor;
use Illuminate\Validation\Rule;

class GrupController extends Controller
{
    public function index() {
        $grups = Grup::all();

        return view('grups.dashboard', ['grups' => $grups]);
    }

    public function create(Request $request) {
        if($request->isMethod('post')) {
            $validated = $request->validate([
                'nom' => 'required|string',
                'aula' => 'required|string',
                'professor_id' => 'required|integer|unique:grups|exists:professors,id',
            ]);

            $grup = new Grup();
            $grup->nom = $validated['nom'];
            $grup->aula = $validated['aula'];
            $grup->professor_id = $validated['professor_id'];

            $grup->save();

            return redirect()->route('grup_index')->with('status', 'Nou grup creat!');
        }

        $professors = Professor::findNoAssigned("grups", "professors", "professor_id", "id")->get();

        return view('grups.form', ['professors' => $professors]);
    }

    public function edit (Request $request, $id) {
        $grup = Grup::find($id);

        if ($request->isMethod("POST")) {
            $validated = $request->validate([
                'nom' => 'required|string',
                'aula' => 'required|string',
                'professor_id' => ['required', 'integer', Rule::unique('grups', 'professor_id')->ignore($grup->id), 'exists:professors,id'],
            ]);

            $grup->nom = $validated['nom'];
            $grup->aula = $validated['aula'];
            $grup->professor_id = $validated['professor_id'];

            $grup->save();

            return redirect()->route('grup_index')->with('status', "Grup $grup->nom actualitzat!");
        }

        $professors = Professor::findNoAssignedAndCur("grups", "professors", "professor_id", "id", $grup->id)->get();

        return view('grups.form', ['grup' => $grup, 'professors' => $professors]);
    }

    public function delete($id) {
        $grup = Grup::find($id);
        $grup->delete();

        return redirect()->route('grup_index')->with('status', "Grup eliminat");
    }
}
