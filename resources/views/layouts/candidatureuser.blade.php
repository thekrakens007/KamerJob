<x-app-layout>
    <div class="py-12" data-aos="fade-up">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <head>
                        <title>Gestion des candidatures</title>
                        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
                        <style>
                            .card {
                                margin-bottom: 20px;
                            }
                            .move {
                display: flex;
                align-items: center;
            }
                        </style>
                    </head>

                    <body>
                        <div class="container">
                            <h1 style="text-align: center;">Gestion des candidatures</h1>
                            <div class="row">
                                    @forelse($candidatures as $candidature)
                                    <div class="col-md-9">
                                        <div class="card">

                                            <div class="card-body">
                                                <p><strong>Date:</strong> {{ $candidature->date_candidature }}</p>
                                                <div class="form-group">
                                                    <label>Lettre de motivation:</label>
                                                    <textarea class="form-control" disabled>{{ $candidature->lettre_motivation }}</textarea>
                                                </div>
                                                <p><strong>Entreprise:</strong> {{ $candidature->OffreEmploi->User->name }}</p>
                                                <p><strong>Titre de l'offre:</strong> {{ $candidature->offreEmploi->titre }}</p>
                                                <p><strong>Statut:</strong> {{ $candidature->status }}</p>
                                                <a href="{{ route('candidature.show', $candidature->id) }}" class="btn btn-info">Voir</a>
                                                <a href="{{ route('candidature.edit', $candidature->id) }}" class="btn btn-successpu">Modifier</a>
                                                <form action="{{ route('candidature.destroy', $candidature->id) }}" method="POST" style="display: inline-block;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette candidature ?')">Supprimer</button>
                                                </form>
                                            </div>
                                        </div>

                                    </div>
                                    @empty
                                    <p> Aucune candidature pour le moment</p>

                                    @endforelse
                                </div>
                            </div>
                        </div>

                        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
                    </body>

                    </html>

                </div>
            </div>
        </div>
    </div>
    </div>
</x-app-layout>
