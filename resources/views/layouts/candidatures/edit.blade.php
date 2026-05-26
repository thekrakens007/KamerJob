<x-app-layout>
        <title>Gestion des candidatures</title>
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
   
    <div class="py-2 move">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class=" flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100 dark:bg-gray-900">
                        <h1>Modifier la candidature</h1>
                    </div>

                    <form action="{{ route('candidature.update', $candidature->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="lettre_motivation">Lettre de motivation</label>
                            <textarea name="lettre_motivation" id="lettre_motivation" class="form-control" rows="4" required>
                            {{ $candidature->lettre_motivation }}
                            </textarea>
                        </div>

                        <div class="form-group">
                            <label for="cv">CV</label>
                            <input type="file" class="form-control-file" id="cv" name="cv" value="{{ $candidature->cv}}">
                        </div>

                        <div class="form-group">
                            <label for="chercheur_emploi_id">nom du candidat</label>
                            <input value="{{ $user->name }}" class="form-control" name="user" disabled>
                        </div>

                        <div class="form-group">
                            <label for="status">status de la candidature</label>
                            <input value="{{ $candidature->status}}" class="form-control" name="status" >
                        </div>

                        <div class="form-group">
                            <label for="offre_emploi_id">Titre de l'offre</label>
                            <input value="{{ $candidature->OffreEmploi->titre }}" class="form-control" name="offre_emploi" disabled>
                        </div>

                        <button type="submit" class="btn btn-success">Modifier la candidature</button>


                    </form>

                </div>
            </div>
        </div>
    </div>

    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>

</x-app-layout>
