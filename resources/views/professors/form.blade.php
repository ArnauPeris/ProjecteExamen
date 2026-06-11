<x-app-layout>
    <x-slot name="header">
        <div class="row justify-content-between">
            <div class="col">
                <h1 class="font-semibold text-black leading-tight">
                    @if(!isset($professor)) Nou professor @else Editar professor @endif
                </h1>
            </div>
            
            <div class="col align-self-middle pt-2 text-end">
                <a href="{{ route('professor_index') }}" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Torna al llistat</a>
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
        <form method="post" action="{{ route(!isset($professor) ? 'professor_store' : 'professor_update', isset($professor) ? ['id' => $professor->id] : []) }}" enctype="multipart/form-data">
            @csrf

            <div class="row d-flex flex-column">
                <div class="col-5">
                    <label class="form-label text-black" for="nom">Nom</label>
                </div>
                <div class="col-5">
                    <input type="text" name="nom" id="nom" class="form-control" @if(isset($professor)) value="{{ $professor->nom }}" @endif required>
                </div>
            </div>

            <div class="row d-flex flex-column mt-3">
                <div class="col-5">
                    <label class="form-label text-black" for="cognoms">Cognoms</label>
                </div>
                <div class="col-5">
                    <input type="text" name="cognoms" id="cognoms" class="form-control" @if(isset($professor)) value="{{ $professor->cognoms }}" @endif required>
                </div>
            </div>

            <div class="row d-flex flex-column mt-3">
                <div class="col-5">
                    <label class="form-label text-black" for="email">Email</label>
                </div>
                <div class="col-5">
                    <input type="email" name="email" id="email" class="form-control" @if(isset($professor)) value="{{ $professor->email }}" @endif required>
                </div>
            </div>

            <div class="row d-flex flex-column mt-3">
                <div class="col-5">
                    <label class="form-label text-black" for="foto">Foto (opcional)</label>
                </div>
                <div class="col-5">
                    <input type="file" name="foto" id="foto" class="form-control">
                </div>
            </div>

            @if(isset($professor))
                @if($professor->foto)
                    <div class="row d-flex flex-column mt-3">
                        <div class="col-5">
                            <label class="form-label text-black">Foto actual:</label>
                        </div>
                        <figure class="col-5">
                            <img src="{{ asset(env('RUTA_FOTOS') . '/' . $professor->foto) }}" alt="Foto actual del professor" width="46">
                        </figure>
                    </div>

                    <div class="row d-inline-block">
                        <input type="checkbox" name="del_foto" id="del_foto" class="form-check-input"> 
                        <label class="form-label text-black" for="del_foto">Esborrar foto actual</label>
                    </div>
                @endif
            @endif

            <div class="row d-flex flex-column mt-3">
                <div class="col-5">
                    <button type="submit" class="btn btn-primary">Desa</button>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>