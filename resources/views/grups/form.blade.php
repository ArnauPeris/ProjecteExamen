<x-app-layout>
    <x-slot name="header">
        <div class="row justify-content-between">
            <div class="col">
                <h1 class="font-semibold text-black leading-tight">
                    @if(!isset($grup)) Nou grup @else Editar grup @endif
                </h1>
            </div>
            
            <div class="col align-self-middle pt-2 text-end">
                <a href="{{ route('grup_index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Torna al llistat</a>
            </div>
        </div>
    </x-slot>

    @if ($errors->any())

        <div class="text-danger">

            <ul>

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <div class="container card mt-4 p-5">
        <form method="post" action="{{ route(!isset($grup) ? 'grup_store' : 'grup_update', isset($grup) ? ['id' => $grup->id] : []) }}" enctype="multipart/form-data">
            @csrf

            <div class="row d-flex flex-column">
                <div class="col-5">
                    <label class="form-label text-black" for="nom">Nom</label>
                </div>
                <div class="col-5">
                    <input type="text" name="nom" id="nom" class="form-control" @if(isset($grup)) value="{{ $grup->nom }}" @endif required>
                </div>
            </div>

            <div class="row d-flex flex-column mt-3">
                <div class="col-5">
                    <label class="form-label text-black" for="aula">Aula</label>
                </div>
                <div class="col-5">
                    <input type="text" name="aula" id="aula" class="form-control" @if(isset($grup)) value="{{ $grup->aula }}" @endif required>
                </div>
            </div>

            <div class="row d-flex flex-column mt-3">
                <div class="col-5">
                    <label class="form-label text-black" for="professor_id">Professor (Tutor de grup)</label>
                </div>
                <div class="col-5">
                    <select name="professor_id" id="professor_id" class="form-select">
                        <option>-- Selecciona un professor com a tutor de grup --</option>
                        @foreach ($professors as $p)
                            <option value="{{ $p->id }}" @selected(isset($grup) && $grup->professor_id === $p->id)>{{ $p->cognoms }}, {{ $p->nom }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="row d-flex flex-column mt-3">
                <div class="col-5">
                    <button type="submit" class="btn btn-primary">Desa</button>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>