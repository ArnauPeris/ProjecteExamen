<x-app-layout>
    <x-slot name="header">
        <div class="row justify-content-between">
            <div class="col">
                <h1 class="font-semibold text-black leading-tight">
                    @if(!isset($modul)) Nou modul @else Editar modul @endif
                </h1>
            </div>
            
            <div class="col align-self-middle pt-2 text-end">
                <a href="{{ route('modul_index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Torna al llistat</a>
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
        <form method="post" action="{{ route(!isset($modul) ? 'modul_store' : 'modul_update', isset($modul) ? ['id' => $modul->id] : []) }}" enctype="multipart/form-data">
            @csrf

            <div class="row d-flex flex-column">
                <div class="col-5">
                    <label class="form-label text-black" for="nom">Nom</label>
                </div>
                <div class="col-5">
                    <input type="text" name="nom" id="nom" class="form-control" @if(isset($modul)) value="{{ $modul->nom }}" @endif required>
                </div>
            </div>

            <div class="row d-flex flex-column mt-3">
                <div class="col-5">
                    <label class="form-label text-black" for="hores">Hores</label>
                </div>
                <div class="col-5">
                    <input type="number" name="hores" id="hores" class="form-control" @if(isset($modul)) value="{{ $modul->hores }}" @endif required>
                </div>
            </div>

            <div class="row d-flex flex-column mt-3">
                <div class="col-5">
                    <label class="form-label text-black" for="professor_id">Professor</label>
                </div>
                <div class="col-5">
                    <select name="professor_id" id="professor_id" class="form-select">
                        <option value="">-- Selecciona un professor com a tutor de grup --</option>
                        @foreach ($professors as $p)
                            <option value="{{ $p->id }}" @selected(isset($modul) && $modul->professor_id === $p->id)>{{ $p->cognoms }}, {{ $p->nom }}</option>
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