<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>
    <div class="py-12" data-aos="fade-up">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class=" flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100 dark:bg-gray-900">
                        <a href="/">
                            <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
                        </a>
                    </div>
                    <div class="container">
                        <h1>Modifier la candidature</h1>

                        <form action="{{ route('candidature.update', $candidature->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label for="lettre_motivation">Lettre de motivation</label>
                                <textarea name="lettre_motivation" id="lettre_motivation" class="form-control" rows="10" disabled>
                                    {{ $candidature->lettre_motivation }}
                                  </textarea>
                            </div>

                            <div class="form-group">
                                <label for="chercheur_emploi_id">nom du candidat</label>
                                <input value="{{ $user->name }}" name="user" disabled>
                            </div>

                            <div class="form-group">
                                <label for="status">Statut</label>
                                <select id="status" name="status" required>
                                  <option value="Accepted">Accepter</option>
                                  <option value="pending">En attente</option>
                                  <option value="Rejected">Rejeter</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="offre_emploi_id">Offre d'emploi</label>
                                <input value="{{ $candidature->OffreEmploi->titre }}" name="offre_emploi" disabled>
                            </div>

                            <button type="submit" class="btn btn-success">Modifier la candidature</button>


                        </form>


                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>


