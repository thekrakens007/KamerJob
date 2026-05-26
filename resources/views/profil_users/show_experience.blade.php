<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <!-- <div class=" flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100 dark:bg-gray-900">
                        <a href="/">
                            <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
                        </a>
                    </div> -->
                    <div class="container">
                        <div class="py-12">
                        <section id="breadcrumbs" class="breadcrumbs">
                                <div class="container">

                                    <div class="d-flex justify-content-between align-items-center">
                                            <h2>Details sur l'experience</h2>
                                           
                                        </div>

                                    </div>
                     </section>
                        <p><strong>Poste:</strong> {{ $experience->poste }}</p><br>

                        <p><strong>Nom de l'entreprise:</strong>{{$experience->entreprise}}</p><br>

                        <p><strong>Description:</strong> {{ $experience->description}}</p><br>

                        <p><strong>Date de Debut:</strong> {{ $experience->date_deb }}</p><br>

                        <p><strong>Date de fin:</strong> {{ $experience->date_fin}}</p><br>

                        <a href="{{ route('dashboard') }}" class="btn btn-secondary">Retour</a>
                    </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
