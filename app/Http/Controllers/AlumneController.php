<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alumne;
use App\Models\Modul;
use App\Models\Grup;
use Exception;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Validation\Rule;

class AlumneController extends Controller
{
    public function index (Request $request) {
        $alumnes = Alumne::all();

        if (($request->cerca_text || $request->nota) && $request->operador) {
            $nota = $request->filled('nota') ? (int) $request->nota : null;

            $alumnes = Alumne::cerca($request->cerca_text, $nota, $request->operador ?? 'and');
            
            return view('alumnes.dashboard', ['alumnes' => $alumnes, 'cerca_text' => $request->cerca_text, 'nota' => $request->nota, 'operador' => $request->operador]);
        }

        return view('alumnes.dashboard', ['alumnes' => $alumnes]);
    }

    public function create (Request $request) {

        $cookie_val = (int) $request->cookie('last_grup') ?? null;

        if($request->isMethod('post')) {
            $validated = $request->validate([
                'nom' => 'required|string',
                'cognoms' => 'required|string',
                'dni' => ['required', 'string', 'unique:alumnes'],
                'naixement' => 'required|date',
                'telefon' => ['nullable', 'regex:/^[0-9]{9,15}$/'],
                'grup_id'   => 'nullable|exists:grups,id',
                'nota' => 'nullable|array',
                'nota.*' => 'nullable|integer|min:0|max:10'
            ]); 

            try {
                Alumne::inserirAlumneMatricula($validated, $request);
            } catch (Exception $e) {
                return back()->withErrors(['error' => 'Error en crear alumne. Operació anul·lada.'])->withInput();
            }

            return redirect()->route('alumne_index')
                ->with('success', 'Alumne i matrícula creats correctament')
                ->cookie('last_grup', $validated['grup_id'], 60, '/');
        }

        $moduls = Modul::all();
        $grups = Grup::all();

        return view('alumnes.form', ['moduls' => $moduls, 'grups' => $grups, 'cookie_val' => $cookie_val]);
    }

    public function edit (Request $request, $id) {
        $alumne = Alumne::with('moduls')->find($id);

        if($request->isMethod('post')) {
            $validated = $request->validate([
                'nom' => 'required|string',
                'cognoms' => 'required|string',
                'dni' => ['required', 'string', Rule::unique('alumnes', 'dni')->ignore($alumne->id)],
                'naixement' => 'required|date',
                'telefon' => ['nullable', 'regex:/^[0-9]{9,15}$/'],
                'grup_id'   => 'nullable|exists:grups,id',
                'nota' => 'nullable|array',
                'nota.*' => 'nullable|integer|min:0|max:10'
            ]); 

            try {
                Alumne::actualitzarAlumneMatricula($validated, $request, $id);
            } catch (Exception $e) {
                return back()->withErrors(['error' => 'Error en actualitzar alumne. Operació anul·lada.'])->withInput();
            }

            return redirect()->route('alumne_index')->with('success', 'Alumne i matrícula actualitzats correctament');
        }

        $moduls = Modul::all();
        $grups = Grup::all();
        $notes = $alumne->moduls->pluck('pivot.nota', 'id')->toArray();
        // dd($notes);

        return view('alumnes.form', ['moduls' => $moduls, 'grups' => $grups, 'alumne' => $alumne, 'notes' => $notes]);
    }

    public function delete ($id) {
        $alumne = Alumne::with('moduls')->find($id);
        $alumne->moduls()->detach();
        $alumne->delete();

        return redirect()->route('alumne_index')->with('status', 'Alumne eliminat!');
    }

    public function deleteCookie ($cookiename) {
        return redirect()->route('alumne_create')->cookie(Cookie::forget($cookiename, '/'));
    }
}
