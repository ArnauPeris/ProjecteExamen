<x-app-layout>
    <x-slot name="header">
        <h1 class="font-semibold text-black leading-tight">
            {{ __('Llistats') }}
        </h1>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-black">
                    <div class="container mt-4">
                        <div class="row g-3 justify-content-center">
                            <div class="col-12 col-md-3">
                                <a href="{{ route('professor_index') }}" class="btn btn-primary w-100 py-3 shadow">
                                    <i class="fa-solid fa-chalkboard-user fa-lg me-2"></i>
                                    Professors
                                </a>
                            </div>

                            <div class="col-12 col-md-3">
                                <a href="{{ route('grup_index') }}" class="btn btn-success w-100 py-3 shadow">
                                    <i class="fa-solid fa-users fa-lg me-2"></i>
                                    Grups
                                </a>
                            </div>

                            <div class="col-12 col-md-3">
                                <a href="{{ route('modul_index') }}" class="btn btn-warning w-100 py-3 shadow text-white">
                                    <i class="fa-solid fa-book fa-lg me-2"></i>
                                    Mòduls
                                </a>
                            </div>

                            <div class="col-12 col-md-3">
                                <a href="{{ route('alumne_index') }}" class="btn btn-danger w-100 py-3 shadow">
                                    <i class="fa-solid fa-user-graduate fa-lg me-2"></i>
                                    Alumnes
                                </a>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>