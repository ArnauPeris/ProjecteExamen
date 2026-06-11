<x-app-layout>
    <x-slot name="header">
        <div class="row justify-content-between">
            <div class="col">
                <h1 class="font-semibold text-black leading-tight">
                    Alumnes
                </h1>
            </div>
            @if(isset(Auth::user()->name))
            <div class="col align-self-middle pt-2 text-end">
                <a href="{{ route('alumne_create') }}" class="btn btn-primary"><i class="fa-solid fa-circle-plus"></i> Nou Alumne</a>
            </div>
            @endif
        </div>
    </x-slot>

    @if (session('status'))
    <div class="container">
        <div class="alert alert-success ms-3" style="width: 800px;">
            <strong>Success!</strong> {{ session('status') }}
        </div>
    </div>
    @endif

    @if((isset($cerca_text) || isset($nota)) && isset($operador))
        <div class="container">
            <div class="alert alert-success ms-3" style="width: 800px;">
                Cercant per <strong>{{ $cerca_text }}</strong>, @if(isset($nota))Nota: <strong>{{ $nota }}</strong>,@endif Operador: <strong>{{ $operador }}</strong>
            </div>
        </div>
    @endif

    <div class="containter mt-1">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 card">
            <form method="get" action="{{ route('alumne_cerca') }}">
                <div class="row align-items-end mt-3 mb-3">

                    <div class="col-md-7">
                        <label class="form-label" for="cerca_text">Cerca (DNI o cognoms)</label>
                        <input type="text" class="form-control" name="cerca_text" id="cerca_text"
                            value="{{ request('cerca_text') }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label" for="nota">Nota</label>
                        <input type="number" class="form-control" name="nota" id="nota"
                            value="{{ request('nota') }}" min="0" max="10">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label" for="operador">Operador</label>
                        <select name="operador" id="operador" class="form-select">
                            <option value="and" @selected(isset($operador) && $operador ==='and' )>AND</option>
                            <option value="or" @selected(isset($operador) && $operador ==='or' )>OR</option>
                        </select>
                    </div>
                </div>

                <div class="row mt-3 mb-3">
                    <div class="col-sm-1">
                        <button type="submit" class="btn btn-primary">
                            Aplica
                        </button>
                    </div>
                    @if((isset($cerca_text) || isset($nota)) && isset($operador))
                        <div class="col-sm-1">
                            <a href="{{ route('alumne_index') }}" class="btn bg-black text-white">Reset</a>
                        </div>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="container mt-4">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <table class="table table-bordered table-responsive text-center">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>DNI</th>
                        <th>Naixement</th>
                        <th>Telèfon</th>
                        <th>Grup</th>
                        <th>Mòduls (Notes)</th>
                        @if(isset(Auth::user()->name))
                        <th>Accions</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($alumnes as $a)
                    <tr>
                        <td>{{ $a->cognoms }}, {{ $a->nom }}</td>
                        <td>{{ $a->dni }}</td>
                        <td>{{ $a->data_naixement }}</td>
                        <td>{{ $a->telefon ?? '-' }}</td>
                        <td>{{ $a->grupNom() }}</td>
                        <td>
                            {!! nl2br($a->getModulsWithNotes()) !!} {{-- El separador de l'implode de la funció és un salt de linia (\n) Blade no pot interpretar els salts de linea i per això utilitzem nl2br. --}}
                        </td>
                        @if(isset(Auth::user()->name))
                        <td>
                            <a href="{{ route('alumne_edit', ['id' => $a->id]) }}" class="btn btn-warning">Editar</a>
                            <a href="{{ route('alumne_delete', ['id' => $a->id]) }}" class="btn btn-danger">Eliminar</a>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td @if(isset(Auth::user()->name)) colspan="7" @else colspan="6" @endif class="text-center">No hi ha cap alumne registrat</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>