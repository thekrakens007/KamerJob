<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
                    <style>
                        .card {
                            margin-bottom: 20px;
                        }

                        .entry-img {
                            width: 50%;
                            float: right;
                        }

                    </style>
                    <div class="container">
                        <h1 style="text-align: center;">Details de l'offre</h1>
                        <div class="row">
                            <div class="col-md-9">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="entry-img">
                                            <img src="{{ asset('offreimg/'.$offreEmploi->image) }}" alt="{{ $offreEmploi->nom }}" class="img-fluid">
                                        </div>
                                        <p><strong>Titre:</strong> {{ $offreEmploi->titre }}</p>
                                        <p><strong>Description:</strong> <br><textarea name="" id="" cols="30" rows="3">{{ $offreEmploi->description }}</textarea></p>

                                        <p><strong>Salaire:</strong> {{ $offreEmploi->salaire }}</p>
                                        <p><strong>Lieu:</strong> {{ $offreEmploi->Localite->nom }}</p>
                                        <p><strong>Date publication:</strong> {{ $offreEmploi->date_publication }}</p>
                                        <p><strong>Emlpoyeur:</strong> {{ $offreEmploi->user->username }}</p>
                                        <p><strong>Sous catégorie:</strong> {{ $offreEmploi->sousCategories->nom }}</p>
                                        <p><strong>Catégorie:</strong> {{ $offreEmploi->sousCategories->Categories->nom }}</p>
                                        <p><strong>compétences:</strong>
                                            @if ($offreEmploi->Competences->isNotEmpty())
                                            <table>
                                                @foreach ($offreEmploi->Competences as $competence)
                                                <tr>
                                                    <td>{{ $competence->nom }}</td>
                                                </tr>
                                                @endforeach
                                            </table>
                                            @else
                                            Aucune competence selectioner pour cette offre
                                            @endif
                                        </p>
                                        <button onclick="window.history.back()" class="btn btn-secondary">Retour</button>
                                        <a href="{{ route('offre_emplois.edit', $offreEmploi->id) }}" class="btn btn-success">Modifier cette offre</a>
                                        <button class="btn btn-danger" data-toggle="modal" data-target="#confirmDeleteModal">
                                            <i class="fa fa-trash"></i> Supprimer
                                        </button>

                                        <div class="modal fade" id="confirmDeleteModal" tabindex="-1" role="dialog" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="confirmDeleteModalLabel">Confirmation de suppression</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Fermer">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p>Êtes-vous sûr de vouloir supprimer cette offre ?</p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                                                        <form action="{{ route('offre_emplois.destroy', $offreEmploi->id) }}" method="POST" style="display: inline-block;">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit">Supprimer cette offre</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <script>
                                            $(document).ready(function() {
                                                $('#confirmDeleteModal').on('show.bs.modal', function(e) {
                                                    $(this).find('.btn-danger').attr('data-href', $(e.relatedTarget).data('href'));
                                                });

                                                $('#confirmDeleteModal').on('click', '.btn-danger', function() {
                                                    var url = $(this).attr('data-href');
                                                    // Ici, vous pouvez effectuer une requête AJAX pour supprimer l'élément avec l'URL spécifiée ou effectuer toute autre action de suppression requise.
                                                    console.log('Supprimer :', url);
                                                    $('#confirmDeleteModal').modal('hide');
                                                });
                                            });
                                        </script>

                                    </div>
                                </div>

                            </div>

                        </div>
                    </div>
                    <h1>Liste des candidatures pour cette offre</h1>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th>Nom du candidat</th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th>Statut</th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($offreEmploi->Candidatures as $candidature)
                            <tr>
                                <td>{{ $candidature->date_candidature }}</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>{{ $candidature->User->name }}</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>{{ $candidature->status }}</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>
                                    <a href="{{ route('candidature.status', $candidature->id) }}" class="btn btn-success">voir où modifier le status</a>



                                    <button class="btn btn-danger" data-toggle="modal" data-target="#confirmDeleteModal">
                                        <i class="fa fa-trash"></i> Supprimer
                                    </button>
                                    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" role="dialog" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="confirmDeleteModalLabel">Confirmation de suppression</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Fermer">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <p>Êtes-vous sûr de vouloir supprimer cette candidature ?</p>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                                                    <form action="{{ route('candidature.destroy', $candidature->id) }}" method="POST" style="display: inline-block;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger">Supprimer</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4">
                                    <h2> liste vide </h2>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>

                </div>
            </div>


        </div>

        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
        </body>
    </div>

</x-app-layout>

