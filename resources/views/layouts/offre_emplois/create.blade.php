<x-app-layout>

    <head>

        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
        <style>
            .card {
                margin-bottom: 20px;
            }

            .move {
                display: flex;
                justify-content: center;
                align-items: center;
            }
        </style>
    </head>
    <div class="move">

        <div class="p-6 text-gray-900 dark:text-gray-100">
            <div class=" flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100 dark:bg-gray-900">
                <h1>Créer une offre </h1>
            </div>
            <div>
                <form action="{{ route('user.offreuserstore') }}" method="POST" id="#ajouter-competence" enctype="multipart/form-data">


                    @csrf
                    <div class="form-group">
                        <label for="titre">Titre</label>
                        <input type="text" name="titre" required data-val-required="ce champ est olbligatoire" id="titre" class="form-control" value="{{ old('titre') }}">
                        @error('titre')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="image">Image</label>
                        <input type="file" class="form-control" id="image" name="image">
                    </div>
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea name="description" required id="description" class="form-control">{{ old('description') }}</textarea>
                        @error('description')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="salaire">Salaire</label>
                        <input type="number" name="salaire" required id="salaire" class="form-control" value="{{ old('salaire') }}">
                        @error('salaire')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="lieu">Lieu</label>
                        <div class="form-control">

                            <select name="lieu" id="lieu" required>
                                @foreach ($localites as $localite)
                                <option value="{{ $localite->id }}">{{ $localite->nom }}</option>
                                @endforeach

                            </select><br>
                        </div>
                        @error('lieu')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="categorie">Categorie</label>
                        <div class="form-control">
                            <select name="categorie" id="categorie" required>
                                @foreach ($categories as $categorie)
                                <option data-id="{{ $categorie->id }} ">{{ $categorie->nom }}</option>
                                @endforeach
                            </select><br>
                        </div>
                    </div>


                    <div class="form-group">
                        <label for="sous_categorie">Sous-categorie</label>
                        <div class="form-control">
                            <select name="sous_categorie" required id="sous_categorie">
                            </select><br>
                        </div>
                    </div>


                    <div class="form-group">
                        <label for="competences">Compétences</label>
                        <div id="competences">
                            <!-- Les cases à cocher seront créées ici -->
                        </div>

                        @error('competences')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <button name="store" type="submit" class="btn btn-info">Enregistrer</button>

                </form>
            </div>
        </div>
    </div>
    </div>
    </div>

    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>

</x-app-layout>