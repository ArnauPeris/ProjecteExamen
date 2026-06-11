<x-app-layout>
    <x-slot name="header">
        <div class="row justify-content-between">
            <div class="col">
                <h1 class="font-semibold text-black leading-tight">
                    @if(!isset($alumne)) Nou alumne @else Editar alumne @endif
                </h1>
            </div>

            <div class="col align-self-middle pt-2 text-end">
                <a href="{{ route('alumne_index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Torna al llistat</a>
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
        <form method="post" action="{{ route(!isset($alumne) ? 'alumne_store' : 'alumne_update', isset($alumne) ? ['id' => $alumne->id] : []) }}" enctype="multipart/form-data">
            @csrf

            <div class="row d-flex flex-column">
                <div class="col-5">
                    <label class="form-label text-black" for="nom">Nom</label>
                </div>
                <div class="col-5">
                    <input type="text" name="nom" id="nom" class="form-control" @if(isset($alumne)) value="{{ $alumne->nom }}" @endif required>
                </div>
            </div>

            <div class="row d-flex flex-column mt-3">
                <div class="col-5">
                    <label class="form-label text-black" for="cognoms">Cognoms</label>
                </div>
                <div class="col-5">
                    <input type="text" name="cognoms" id="cognoms" class="form-control" @if(isset($alumne)) value="{{ $alumne->cognoms }}" @endif required>
                </div>
            </div>

            <div class="row d-flex flex-column mt-3">
                <div class="col-5">
                    <label class="form-label text-black" for="dni">DNI</label>
                </div>
                <div class="col-5">
                    <input type="text" name="dni" id="dni" class="form-control" @if(isset($alumne)) value="{{ $alumne->dni }}" @endif required>
                </div>
            </div>

            <div class="row d-flex flex-column mt-3">
                <div class="col-5">
                    <label class="form-label text-black" for="naixement">Data de naixement</label>
                </div>
                <div class="col-5">
                    <input type="date" name="naixement" id="naixement" class="form-control" @if(isset($alumne)) value="{{ $alumne->data_naixement }}" @endif required>
                </div>
            </div>

            <div class="row d-flex flex-column mt-3">
                <div class="col-5">
                    <label class="form-label text-black" for="telefon">Telèfon</label>
                </div>
                <div class="col-5">
                    <input type="tel" name="telefon" id="telefon" class="form-control" @if(isset($alumne)) value="{{ $alumne->telefon }}" @endif>
                </div>
            </div>

            <div class="row d-flex flex-column mt-3">
                <div class="col-5">
                    <label class="form-label text-black" for="grup_id">Grup</label>
                </div>
                <div class="col-5">
                    <select name="grup_id" id="grup_id" class="form-select">
                        <option value="">-- Selecciona el grup al que pertany l'alumne --</option>
                        @foreach ($grups as $g)
                            <option value="{{ $g->id }}" @selected((isset($alumne) && $alumne->grup_id === $g->id) || isset($cookie_val) && $cookie_val == $g->id)>{{ $g->nom }}</option>
                        @endforeach
                    </select>
                </div>
                @if(!isset($alumne) && isset($cookie_val) && $cookie_val > 0)
                    <div class="col-5">
                        <label class="form-label text-black">Cookie detectada: Darrer grup seleccionat (id {{ $cookie_val }}). <a href="{{ route('alumne_del_cookie', ['cookie' => 'last_grup']) }}">Esborrar cookie</a></label>
                    </div>
                @endif
            </div>

            <div class="row d-flex flex-column mt-3">
                <div class="col-5">
                    <label class="form-label text-black">Matrícula (mòduls i notes)</label>
                </div>
                <div class="col-5">
                    @foreach ($moduls as $m)
                        <div class="card mb-2 p-3">
                            <div class="d-flex align-items-center gap-5">
                                <input type="checkbox" name="actiu[{{ $m->id }}]" id="actiu[{{ $m->id }}]" class="form-check-input" @checked(isset($alumne) && !empty($alumne->moduls()) && $alumne->moduls->contains($m->id))>

                                <label for="actiu[{{ $m->id }}]" class="flex-grow-1">
                                    {{ $m->nom }} ({{ $m->hores }} h)
                                </label>

                                <input type="number"name="nota[{{ $m->id }}]" class="form-control" style="width: 80px;" min="0" max="10" @if(isset($notes[$m->id])) value="{{ $notes[$m->id] }}" @endif>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-5">
                    <div class="form-check">
                        <input type="checkbox" name="test_err" id="test_err" class="form-check-input">
                        <label class="form-check-label text-black" for="test_err">Simular error (prova rollback)</label>
                    </div>
                </div>
            </div>

            <div class="row d-inline-flex mt-3">
                <div class="col-5">
                    <button type="submit" class="btn btn-primary">Desa</button>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>