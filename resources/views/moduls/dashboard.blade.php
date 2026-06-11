<x-app-layout>
    <x-slot name="header">
        <div class="row justify-content-between">
            <div class="col">
                <h1 class="font-semibold text-black leading-tight">
                    Mòduls
                </h1>
            </div>
            @if(isset(Auth::user()->name))
                <div class="col align-self-middle pt-2 text-end">
                    <a href="{{ route('modul_create') }}" class="btn btn-primary"><i class="fa-solid fa-circle-plus"></i> Nou mòdul</a>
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

    @if(isset($ordenar_per) && isset($direccio))
        <div class="container">
            <div class="alert alert-success ms-3" style="width: 800px;">
                Ordenant per <strong>{{ $ordenar_per }}</strong> en direcció <strong>@if($direccio === "asc") Ascendent @else Descendent @endif</strong>
            </div>
        </div>
    @endif

    @php
        $idProfessor = isset($professor) ? $professor->id : 0;
    @endphp

    <div class="containter mt-1">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 card">
            <form method="get" action="{{ route('modul_filter') }}">
                @csrf
                <div class="row d-flex flex-column mt-3 mb-1">
                    <div class="col-sm-5">
                        <label class="form-label" for="filtrar">Filtrar per professor</label>
                    </div>
                    <div class="col-sm-5">
                        <select name="filtrar" id="filtrar" class="form-select">
                            <option value="0">- Tots -</option>
                            @foreach ($professors as $p)
                                <option value="{{ $p->id }}" @selected($p->id === $idProfessor)>{{ $p->cognoms }}, {{ $p->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row-sm d-inline-flex mt-3 mb-3">
                    <div class="col">
                        <button type="submit" class="btn btn-primary">Aplica</button>
                    </div>
                    @if(isset($professor))
                        <div class="col">
                            <a href="{{ route('modul_index') }}" class="btn bg-black text-white ms-2">Reset</a>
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
                        <th>Hores</th>
                        <th>Professor</th>
                        @if(isset(Auth::user()->name))
                            <th>Accions</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($moduls as $m)
                        <tr>
                            <td>{{ $m->nom }}</td>
                            <td>{{ $m->hores }}</td>
                            <td>
                                @if(isset($m->professor_id)) 
                                    {{ $m->cognomsNomProfessor() }}
                                @else
                                    -
                                @endif
                            </td>
                            @if(isset(Auth::user()->name))
                                <td>
                                    <a href="{{ route('modul_edit', ['id' => $m->id]) }}" class="btn btn-warning">Editar</a>
                                    <a href="{{ route('modul_delete', ['id' => $m->id]) }}" class="btn btn-danger">Eliminar</a>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td @if(isset(Auth::user()->name)) colspan="4" @else colspan="3" @endif class="text-center">No hi ha cap mòdul registrat</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>