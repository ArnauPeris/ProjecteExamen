<x-app-layout>
    <x-slot name="header">
        <div class="row justify-content-between">
            <div class="col">
                <h1 class="font-semibold text-black leading-tight">
                    Professors
                </h1>
            </div>
            @if(isset(Auth::user()->name))
                <div class="col align-self-middle pt-2 text-end">
                    <a href="{{ route('professor_create') }}" class="btn btn-primary"><i class="fa-solid fa-circle-plus"></i> Nou professor</a>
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

    <div class="containter mt-1">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 card">
            <form method="get" action="{{ route('professor_sort') }}">
                @csrf
                <div class="row d-flex flex-column mt-3 mb-4">
                    <div class="col-sm-5">
                        <label class="form-label" for="ordenar_per">Ordenar per</label>
                    </div>
                    <div class="col">
                        <select name="ordenar_per" id="ordenar_per" class="form-select">
                            <option value="nom" @selected($ordenar_per === "nom")>Nom</option>
                            <option value="cognoms" @selected($ordenar_per === "cognoms")>Cognoms</option>
                        </select>
                    </div>
                </div>
                <div class="row d-flex flex-column mb-4">
                    <div class="col">
                        <label class="form-label" for="direccio">Direcció</label>
                    </div>
                    <div class="col">
                        <select name="direccio" id="direccio" class="form-select">
                            <option value="asc" @selected($direccio === "asc")>ASC</option>
                            <option value="desc" @selected($direccio === "desc")>DESC</option>
                        </select>
                    </div>
                </div>

                <div class="row-sm mb-3 d-inline-flex">
                    <div class="col">
                        <button type="submit" class="btn btn-sm btn-primary me-2">Ordena</button>
                    </div>
                    @if(isset($ordenar_per) && isset($direccio))
                        <div class="col">
                            <a href="{{ route('professor_index') }}" class="btn btn-sm bg-black text-white">Reset</a>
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
                        <th>Foto</th>
                        <th>Nom</th>
                        <th>Email</th>
                        @if(isset(Auth::user()->name))
                            <th>Accions</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($professors as $p)
                        <tr>
                            <td>
                                <figure class="figure">
                                    @if(isset($p->foto))
                                        <img src="{{ asset(env('RUTA_FOTOS') . '/' . $p->foto) }}" alt="Foto opcional del professor" width="50" style="border-radius: 100%;">
                                    @else
                                        <img src="{{ asset('imgs/default_icon.png') }}" alt="Avatar per defecte quan el professor no té foto" width="50" style="border-radius: 100%;">
                                    @endif 
                                </figure>
                            </td>
                            <td>{{ $p->cognoms }}, {{ $p->nom }}</td>
                            <td>{{ $p->email }}</td>
                            @if(isset(Auth::user()->name))
                                <td>
                                    <a href="{{ route('professor_edit', ['id' => $p->id]) }}" class="btn btn-warning">Editar</a>
                                    <a href="{{ route('professor_delete', ['id' => $p->id]) }}" class="btn btn-danger">Eliminar</a>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td @if(isset(Auth::user()->name)) colspan="4" @else colspan="3" @endif class="text-center">No hi ha cap professor registrat</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>