<x-app-layout>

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

    <div class="py-2">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="container">
                <section id="breadcrumbs" class="breadcrumbs">
                    <div class="container">

                        <div class="d-flex justify-content-between align-items-center">
                            <h2>Ajouter une experience</h2>

                        </div>

                    </div>
                </section><br><br>
                <div>
                    <form action="{{ route('experience.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                       
                        <div class="form-group">
                            <label for="poste">poste</label>
                            <input type="text" class="form-control" name="poste" required>
                        </div>

                        <div class="form-group">
                            <label for="entreprise">Entreprise</label>
                            <input type="text" class="form-control-file" id="entreprise" name="entreprise" required>
                        </div>

                        <div class="form-group">
                            <label for="Description">Description de l'experience</label>
                            <textarea name="description" id="description" class="form-control" rows="4" required>

                                                            </textarea>
                        </div>

                        <div class="form-group">
                            <label for="date_deb">Date de debut de l'experience</label>
                            <input type="date" class="form-control" name="date_deb" required>
                        </div>

                        <div class="form-group">
                            <label for="date_fin">Date de fin de l'experience</label>
                            <input type="date" class="form-control" name="date_fin" required>
                        </div>

                        <button type="submit" class="btn btn-success">Ajouter l'experience</button>
                        <a href="{{route('dashboard')}}" class="btn btn-danger">retour</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
    

    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>


</x-app-layout>