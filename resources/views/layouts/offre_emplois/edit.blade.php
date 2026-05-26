<x-app-layout>
    <title>Gestion des candidatures</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">

    <div class="py-2 move">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class=" flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100 dark:bg-gray-900">
                        <h1>Modifier l'offre</h1>
                    </div>

                    <form action="{{ route('user.offreuserupdate', $offreEmploi->id) }}" method="POST" id="#modifier-competence" enctype="multipart/form-data">

                        @csrf
                        <div class="form-group">
                            <label for="titre">Titre</label>
                            <input type="text" name="titre" id="titre" class="form-control" value="{{ $offreEmploi->titre }}">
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
                            <textarea name="description" id="description" class="form-control">{{ $offreEmploi->description }}</textarea>
                            @error('description')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="salaire">Salaire</label>
                            <input type="number" name="salaire" id="salaire" class="form-control" value="{{ $offreEmploi->salaire }}">
                            @error('salaire')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="lieu">Lieu</label>
                            <div class="form-control">
                                <select name="lieu" id="lieu">
                                    @foreach ($localites as $localite)
                                    <option value="{{ $localite->id }}" {{ old('lieu', $offreEmploi->localite_id) == $localite->id ? 'selected' : '' }}>{{ $localite->nom }}</option>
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
                                <select name="categorie" id="categorie">
                                    @foreach ($categories as $categorie)
                                    <option data-id="{{ $categorie->id }}" {{ $offreEmploi->sousCategories->Categories->id  == $categorie->id ? 'selected' : '' }}>{{ $categorie->nom }}</option>
                                    @endforeach
                                </select><br>
                            </div>
                        </div>
                        @error('categories')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                        <div class="form-group">
                            <label for="sous_categorie">Sous-categorie</label>
                            <div class="form-control">
                                <select name="sous_categorie_id" id="sous_categorie">
                                    @foreach ($offreEmploi->sousCategories->categories->sousCategories as $sous_categorie)
                                    <option data-id="{{ $sous_categorie->id }}" value="{{ $sous_categorie->id }} " {{old('sous_categorie', $offreEmploi->souscategorie_id) == $sous_categorie->id ? 'selected' : '' }}>{{ $sous_categorie->nom }}</option>
                                    @endforeach
                                </select><br>
                            </div>
                        </div>
                        @error('sous_categories')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror

                            <div class="form-group">
                                <label for="competences">Compétences</label>
                                <div class="form-control" id="competences">
                                    @foreach ($offreEmploi->sousCategories->Competences as $competence)
                                    <input type="checkbox" name="competence[]" value="{{ $competence->id }}" {{ in_array($competence->id, $offreEmploi->Competences->pluck('id')->toArray()) ? 'checked' : '' }}>
                                    <label for="competence-{{ $competence->id }}">{{ $competence->nom }}</label><br>
                                    @endforeach
                                </div>
                            </div>
                            <div style="margin-top: 15%; float:center;">

                                <button name="store" type="submit" class="btn btn-success">Modifier</button>
                            </div>
                    </form>


                </div>
            </div>
        </div>
    </div>

    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>

</x-app-layout>