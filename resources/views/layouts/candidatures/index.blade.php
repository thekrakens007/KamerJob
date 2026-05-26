<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>
    <div class="py-2" data-aos="fade-up">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class=" flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100 dark:bg-gray-900">
                        <a href="/">
                            <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
                        </a>
                    </div>
                    <div class="container">
                        <h1>Liste des candidatures</h1>
                        <a href="{{ route('candidature.create') }}" class="btn btn-primary">Créer une nouvelle candidature</a>
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Lettre de motivation</th>
                                    <th>Chercheur d'emploi</th>
                                    <th>Offre d'emploi</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($candidatures as $candidature)
                                <tr>
                                    <td>{{ $candidature->date_candidature }}</td>
                                    <td>{{ $candidature->lettre_motivation }}</td>
                                    <td>{{ $candidature->user->name }}</td>
                                    <td>{{ $candidature->offreEmploi->titre }}</td>
                                    <td>{{ $candidature->status }}</td>
                                    <td>
                                        <a href="{{ route('candidature.show', $candidature->id) }}" class="btn btn-info">Voir</a>
                                        <a href="{{ route('candidature.edit', $candidature->id) }}" class="btn btn-warning">Modifier</a>
                                        <form action="{{ route('candidature.destroy', $candidature->id) }}" method="POST" style="display: inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette candidature ?')">Supprimer</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

