<x-app-layout>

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
                                    <h2>Ajouter des compétences</h2>

                                </div>

                            </div>
                        </section><br><br>

                        <form action="{{ route('competence.store') }}" method="POST">

                        @csrf
                        <div class="form-group">
                            <label for="competences">Compétences</label>
                            <div class="form-control" id="competences">
                                @foreach ($competences as $competence)
                                <div>
                                <input type="checkbox" name="competence[]" value="{{ $competence->id }}" {{ in_array($competence->id, $user->competences->pluck('id')->toArray()) ? 'checked' : '' }}>
                                <label>{{ $competence->nom }}</label>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        <br>
                        <button name="store" type="submit" class="btn btn-info">Ajouter</button>
                        <a href="{{route('dashboard')}}" class="btn btn-secondary">retour</a>

                        
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

