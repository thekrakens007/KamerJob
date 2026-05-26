<x-app-layout>
        <style>
            .size{
                width:900px
            }
            </style>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>
    <link href="{{asset('css_form.css')}}" rel="stylesheet">
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class=" flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100 dark:bg-gray-900">
                        <!-- <a href="/">
                            <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
                        </a> -->
                    </div>
                    <div class="container">
                    <section id="breadcrumbs" class="breadcrumbs">
                                <div class="container">

                                    <div class="d-flex justify-content-between align-items-center">
                                            <h2>Modifier cette experience</h2>
                                            
                                        </div>

                                    </div>
                     </section><br><br>
                        <form action="{{ route('experience.update', $experience->id) }}" method="POST" class="size" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label for="poste"><strong>poste</strong></label>
                                <input type="text" value="{{ $experience->poste}}" name="poste" required>

                                
                            </div>

                            <div class="form-group">
                                <label for="entreprise"><strong>Entreprise</strong></label>
                                <input type="text" id="entreprise" name="entreprise" value="{{ $experience->entreprise}}" required>
                            </div>

                            <div class="form-group">
                                <label for="Description"><strong>Description de l'experience</strong></label>
                                <textarea name="description" id="description" rows="10" required>
                                    {{ $experience->description }}
                                  </textarea>                            </div>

                            <div class="form-group">
                                <label for="date_deb"><strong>Date de debut de l'experience</strong></label>
                                <input type="date" value="{{ $experience->date_deb}}" name="date_deb" required>
                            </div>

                            <div class="form-group">
                                <label for="date_fin"><strong>Date de fin de l'experience</strong></label>
                                <input type="date" value="{{ $experience->date_fin}}" name="date_fin" required>
                            </div>

                            <button type="submit">Modifier l'experience</button>


                        </form>


                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
