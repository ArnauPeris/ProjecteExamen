<x-app-layout>
    <x-slot name="header">
        <div class="row justify-content-between">
            <div class="col">
                <h1 class="font-semibold text-black leading-tight">
                    Grups
                </h1>
            </div>
            @if(isset(Auth::user()->name))
                <div class="col align-self-middle pt-2 text-end">
                    <a href="{{ route('grup_create') }}" class="btn btn-primary"><i class="fa-solid fa-circle-plus"></i> Nou grup</a>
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

    <div class="container mt-4">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <table class="table table-bordered table-responsive text-center">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Aula</th>
                        <th>Tutor</th>
                        @if(isset(Auth::user()->name))
                            <th>Accions</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($grups as $g)
                        <tr>
                            <td>{{ $g->nom }}</td>
                            <td>{{ $g->aula }}</td>
                            <td>{{ $g->cognomsNomProfessor() }}</td>
                            @if(isset(Auth::user()->name))
                                <td>
                                    <a href="{{ route('grup_edit', ['id' => $g->id]) }}" class="btn btn-warning">Editar</a>
                                    <a href="{{ route('grup_delete', ['id' => $g->id]) }}" class="btn btn-danger">Eliminar</a>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td @if(isset(Auth::user()->name)) colspan="4" @else colspan="3" @endif class="text-center">No hi ha cap grup registrat</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>