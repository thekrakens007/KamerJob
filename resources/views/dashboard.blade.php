<x-app-layout>

    <style>
        .parent {
            display: flex;
        }

        img {
            width: 250px;
            height: 250px;
        }

        .size {
            width: 450px;
            height: 300px;
        }

        .align {
            text-align: left;
        }
    </style>
    <!-- Outer Row -->
    <div class="row justify-content-center">

        <div class="col-xl-10 col-lg-30 col-md-9">

            <div class="card o-hidden border-0 shadow-lg my-4">
                <div class="card-body p-0">
                    <div class="text-center">
                        <div class="py-1">
                            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                                    <div id="alert-message" class="p-6 text-gray-900 dark:text-gray-100">
                                        {{ __('vous etes connecté!') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <head>
                        <meta charset="utf-8">


                        <meta name="viewport" content="width=device-width, initial-scale=1">
                        <link href="/css/bootstrap.min.css" rel="stylesheet">
                        <style type="text/css">
                            body {
                                margin-top: 20px;
                            }


                            /* User Cards */
                            .user-box {
                                width: 110px;
                                margin: auto;
                                margin-bottom: 20px;

                            }

                            .image-container {
                                margin-top: 40px;
                                margin-left: 50px;

                                display: flex;
                                justify-content: center;
                                align-items: center;
                                width: 200px;
                                /* Ajustez la largeur selon vos besoins */
                                height: 200px;
                                /* Ajustez la hauteur selon vos besoins */
                                border-radius: 50%;
                                /* Donne une forme ronde à la div */
                                overflow: hidden;
                                /* Masque le contenu dépassant de la div */
                            }

                            .image-container img {
                                max-width: 100%;
                                max-height: 100%;

                                background: #fff;
                                -webkit-box-shadow: 0px 5px 25px 0px rgba(0, 0, 0, 0.2);
                                -moz-box-shadow: 0px 5px 25px 0px rgba(0, 0, 0, 0.2);
                                -ms-box-shadow: 0px 5px 25px 0px rgba(0, 0, 0, 0.2);
                                box-shadow: 0px 5px 25px 0px rgba(0, 0, 0, 0.2);
                            }




                            .profile-card-2 .card {
                                position: relative;
                            }

                            .profile-card-2 .card .card-body {
                                z-index: 1;
                            }

                            .profile-card-2 .card::before {
                                content: "";
                                position: absolute;
                                top: 0px;
                                right: 0px;
                                left: 0px;
                                border-top-left-radius: .25rem;
                                border-top-right-radius: .25rem;
                                height: 112px;
                                background-color: #e6e6e6;
                            }

                            .profile-card-2 .card.profile-primary::before {
                                background-color: #008cff;
                            }

                            .profile-card-2 .card.profile-success::before {
                                background-color: #15ca20;
                            }

                            .profile-card-2 .card.profile-danger::before {
                                background-color: #fd3550;
                            }

                            .profile-card-2 .card.profile-warning::before {
                                background-color: #ff9700;
                            }

                            .profile-card-2 .user-box {
                                margin-top: 30px;
                            }

                            .profile-card-3 .user-fullimage {
                                position: relative;
                            }

                            .profile-card-3 .user-fullimage .details {
                                position: absolute;
                                bottom: 0;
                                left: 0px;
                                width: 100%;
                            }

                            .profile-card-4 .user-box {
                                width: 110px;
                                margin: auto;
                                margin-bottom: 10px;
                                margin-top: 15px;
                            }

                            .profile-card-4 .list-icon {
                                display: table-cell;
                                font-size: 30px;
                                padding-right: 20px;
                                vertical-align: middle;
                                color: #223035;
                            }

                            .profile-card-4 .list-details {
                                display: table-cell;
                                vertical-align: middle;
                                font-weight: 600;
                                color: #223035;
                                font-size: 15px;
                                line-height: 15px;
                            }

                            .profile-card-4 .list-details small {
                                display: table-cell;
                                vertical-align: middle;
                                font-size: 12px;
                                font-weight: 400;
                                color: #808080;
                            }

                            /*Nav Tabs & Pills */
                            .nav-tabs .nav-link {
                                color: #223035;
                                font-size: 12px;
                                text-align: center;
                                letter-spacing: 1px;
                                font-weight: 600;
                                margin: 2px;
                                margin-bottom: 0;
                                padding: 12px 20px;
                                text-transform: uppercase;
                                border: 1px solid transparent;
                                border-top-left-radius: .25rem;
                                border-top-right-radius: .25rem;

                            }

                            .nav-tabs .nav-link:hover {
                                border: 1px solid transparent;
                            }

                            .nav-tabs .nav-link i {
                                margin-right: 2px;
                                font-weight: 600;
                            }

                            .top-icon.nav-tabs .nav-link i {
                                margin: 0px;
                                font-weight: 500;
                                display: block;
                                font-size: 20px;
                                padding: 5px 0;
                            }

                            .nav-tabs-primary.nav-tabs {
                                border-bottom: 1px solid #008cff;
                            }

                            .nav-tabs-primary .nav-link.active,
                            .nav-tabs-primary .nav-item.show>.nav-link {
                                color: #008cff;
                                background-color: #fff;
                                border-color: #008cff #008cff #fff;
                                border-top: 3px solid #008cff;
                            }

                            .nav-tabs-success.nav-tabs {
                                border-bottom: 1px solid #15ca20;
                            }

                            .nav-tabs-success .nav-link.active,
                            .nav-tabs-success .nav-item.show>.nav-link {
                                color: #15ca20;
                                background-color: #fff;
                                border-color: #15ca20 #15ca20 #fff;
                                border-top: 3px solid #15ca20;
                            }

                            .nav-tabs-info.nav-tabs {
                                border-bottom: 1px solid #0dceec;
                            }

                            .nav-tabs-info .nav-link.active,
                            .nav-tabs-info .nav-item.show>.nav-link {
                                color: #0dceec;
                                background-color: #fff;
                                border-color: #0dceec #0dceec #fff;
                                border-top: 3px solid #0dceec;
                            }

                            .nav-tabs-danger.nav-tabs {
                                border-bottom: 1px solid #fd3550;
                            }

                            .nav-tabs-danger .nav-link.active,
                            .nav-tabs-danger .nav-item.show>.nav-link {
                                color: #fd3550;
                                background-color: #fff;
                                border-color: #fd3550 #fd3550 #fff;
                                border-top: 3px solid #fd3550;
                            }

                            .nav-tabs-warning.nav-tabs {
                                border-bottom: 1px solid #ff9700;
                            }

                            .nav-tabs-warning .nav-link.active,
                            .nav-tabs-warning .nav-item.show>.nav-link {
                                color: #ff9700;
                                background-color: #fff;
                                border-color: #ff9700 #ff9700 #fff;
                                border-top: 3px solid #ff9700;
                            }

                            .nav-tabs-dark.nav-tabs {
                                border-bottom: 1px solid #223035;
                            }

                            .nav-tabs-dark .nav-link.active,
                            .nav-tabs-dark .nav-item.show>.nav-link {
                                color: #223035;
                                background-color: #fff;
                                border-color: #223035 #223035 #fff;
                                border-top: 3px solid #223035;
                            }

                            .nav-tabs-secondary.nav-tabs {
                                border-bottom: 1px solid #75808a;
                            }

                            .nav-tabs-secondary .nav-link.active,
                            .nav-tabs-secondary .nav-item.show>.nav-link {
                                color: #75808a;
                                background-color: #fff;
                                border-color: #75808a #75808a #fff;
                                border-top: 3px solid #75808a;
                            }

                            .tabs-vertical .nav-tabs .nav-link {
                                color: #223035;
                                font-size: 12px;
                                text-align: center;
                                letter-spacing: 1px;
                                font-weight: 600;
                                margin: 2px;
                                margin-right: -1px;
                                padding: 12px 1px;
                                text-transform: uppercase;
                                border: 1px solid transparent;
                                border-radius: 0;
                                border-top-left-radius: .25rem;
                                border-bottom-left-radius: .25rem;
                            }

                            .tabs-vertical .nav-tabs {
                                border: 0;
                                border-right: 1px solid #dee2e6;
                            }

                            .tabs-vertical .nav-tabs .nav-item.show .nav-link,
                            .tabs-vertical .nav-tabs .nav-link.active {
                                color: #495057;
                                background-color: #fff;
                                border-color: #dee2e6 #dee2e6 #fff;
                                border-bottom: 1px solid #dee2e6;
                                border-right: 0;
                                border-left: 1px solid #dee2e6;
                            }

                            .tabs-vertical-primary.tabs-vertical .nav-tabs {
                                border: 0;
                                border-right: 1px solid #008cff;
                            }

                            .tabs-vertical-primary.tabs-vertical .nav-tabs .nav-item.show .nav-link,
                            .tabs-vertical-primary.tabs-vertical .nav-tabs .nav-link.active {
                                color: #008cff;
                                background-color: #fff;
                                border-color: #008cff #008cff #fff;
                                border-bottom: 1px solid #008cff;
                                border-right: 0;
                                border-left: 3px solid #008cff;
                            }

                            .tabs-vertical-success.tabs-vertical .nav-tabs {
                                border: 0;
                                border-right: 1px solid #15ca20;
                            }

                            .tabs-vertical-success.tabs-vertical .nav-tabs .nav-item.show .nav-link,
                            .tabs-vertical-success.tabs-vertical .nav-tabs .nav-link.active {
                                color: #15ca20;
                                background-color: #fff;
                                border-color: #15ca20 #15ca20 #fff;
                                border-bottom: 1px solid #15ca20;
                                border-right: 0;
                                border-left: 3px solid #15ca20;
                            }

                            .tabs-vertical-info.tabs-vertical .nav-tabs {
                                border: 0;
                                border-right: 1px solid #0dceec;
                            }

                            .tabs-vertical-info.tabs-vertical .nav-tabs .nav-item.show .nav-link,
                            .tabs-vertical-info.tabs-vertical .nav-tabs .nav-link.active {
                                color: #0dceec;
                                background-color: #fff;
                                border-color: #0dceec #0dceec #fff;
                                border-bottom: 1px solid #0dceec;
                                border-right: 0;
                                border-left: 3px solid #0dceec;
                            }

                            .tabs-vertical-danger.tabs-vertical .nav-tabs {
                                border: 0;
                                border-right: 1px solid #fd3550;
                            }

                            .tabs-vertical-danger.tabs-vertical .nav-tabs .nav-item.show .nav-link,
                            .tabs-vertical-danger.tabs-vertical .nav-tabs .nav-link.active {
                                color: #fd3550;
                                background-color: #fff;
                                border-color: #fd3550 #fd3550 #fff;
                                border-bottom: 1px solid #fd3550;
                                border-right: 0;
                                border-left: 3px solid #fd3550;
                            }

                            .tabs-vertical-warning.tabs-vertical .nav-tabs {
                                border: 0;
                                border-right: 1px solid #ff9700;
                            }

                            .tabs-vertical-warning.tabs-vertical .nav-tabs .nav-item.show .nav-link,
                            .tabs-vertical-warning.tabs-vertical .nav-tabs .nav-link.active {
                                color: #ff9700;
                                background-color: #fff;
                                border-color: #ff9700 #ff9700 #fff;
                                border-bottom: 1px solid #ff9700;
                                border-right: 0;
                                border-left: 3px solid #ff9700;
                            }

                            .tabs-vertical-dark.tabs-vertical .nav-tabs {
                                border: 0;
                                border-right: 1px solid #223035;
                            }

                            .tabs-vertical-dark.tabs-vertical .nav-tabs .nav-item.show .nav-link,
                            .tabs-vertical-dark.tabs-vertical .nav-tabs .nav-link.active {
                                color: #223035;
                                background-color: #fff;
                                border-color: #223035 #223035 #fff;
                                border-bottom: 1px solid #223035;
                                border-right: 0;
                                border-left: 3px solid #223035;
                            }

                            .tabs-vertical-secondary.tabs-vertical .nav-tabs {
                                border: 0;
                                border-right: 1px solid #75808a;
                            }

                            .tabs-vertical-secondary.tabs-vertical .nav-tabs .nav-item.show .nav-link,
                            .tabs-vertical-secondary.tabs-vertical .nav-tabs .nav-link.active {
                                color: #75808a;
                                background-color: #fff;
                                border-color: #75808a #75808a #fff;
                                border-bottom: 1px solid #75808a;
                                border-right: 0;
                                border-left: 3px solid #75808a;
                            }

                            .nav-pills .nav-link {
                                border-radius: .25rem;
                                color: #223035;
                                font-size: 12px;
                                text-align: center;
                                letter-spacing: 1px;
                                font-weight: 600;
                                text-transform: uppercase;
                                margin: 3px;
                                padding: 12px 20px;
                                -webkit-transition: all 0.3s ease;
                                -moz-transition: all 0.3s ease;
                                -o-transition: all 0.3s ease;
                                transition: all 0.3s ease;

                            }

                            .nav-pills .nav-link:hover {
                                background-color: #f4f5fa;
                            }

                            .nav-pills .nav-link i {
                                margin-right: 2px;
                                font-weight: 600;
                            }

                            .top-icon.nav-pills .nav-link i {
                                margin: 0px;
                                font-weight: 500;
                                display: block;
                                font-size: 20px;
                                padding: 5px 0;
                            }

                            .nav-pills .nav-link.active,
                            .nav-pills .show>.nav-link {
                                color: #fff;
                                background-color: #008cff;
                                box-shadow: 0 4px 20px 0 rgba(0, 0, 0, .14), 0 7px 10px -5px rgba(0, 140, 255, 0.5);
                            }

                            .nav-pills-success .nav-link.active,
                            .nav-pills-success .show>.nav-link {
                                color: #fff;
                                background-color: #15ca20;
                                box-shadow: 0 4px 20px 0 rgba(0, 0, 0, .14), 0 7px 10px -5px rgba(21, 202, 32, .5);
                            }

                            .nav-pills-info .nav-link.active,
                            .nav-pills-info .show>.nav-link {
                                color: #fff;
                                background-color: #0dceec;
                                box-shadow: 0 4px 20px 0 rgba(0, 0, 0, .14), 0 7px 10px -5px rgba(13, 206, 236, 0.5);
                            }

                            .nav-pills-danger .nav-link.active,
                            .nav-pills-danger .show>.nav-link {
                                color: #fff;
                                background-color: #fd3550;
                                box-shadow: 0 4px 20px 0 rgba(0, 0, 0, .14), 0 7px 10px -5px rgba(253, 53, 80, .5);
                            }

                            .nav-pills-warning .nav-link.active,
                            .nav-pills-warning .show>.nav-link {
                                color: #fff;
                                background-color: #ff9700;
                                box-shadow: 0 4px 20px 0 rgba(0, 0, 0, .14), 0 7px 10px -5px rgba(255, 151, 0, .5);
                            }

                            .nav-pills-dark .nav-link.active,
                            .nav-pills-dark .show>.nav-link {
                                color: #fff;
                                background-color: #223035;
                                box-shadow: 0 4px 20px 0 rgba(0, 0, 0, .14), 0 7px 10px -5px rgba(34, 48, 53, .5);
                            }

                            .nav-pills-secondary .nav-link.active,
                            .nav-pills-secondary .show>.nav-link {
                                color: #fff;
                                background-color: #75808a;
                                box-shadow: 0 4px 20px 0 rgba(0, 0, 0, .14), 0 7px 10px -5px rgba(117, 128, 138, .5);
                            }

                            .card .tab-content {
                                padding: 1rem 0 0 0;
                            }

                            .z-depth-3 {
                                -webkit-box-shadow: 0 11px 7px 0 rgba(0, 0, 0, 0.19), 0 13px 25px 0 rgba(0, 0, 0, 0.3);
                                box-shadow: 0 11px 7px 0 rgba(0, 0, 0, 0.19), 0 13px 25px 0 rgba(0, 0, 0, 0.3);
                            }
                        </style>
                    </head>

                    <body>
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="profile-card-4 z-depth-3">
                                        <div class="card">
                                            <div class="card-body text-center bg-primary rounded-top">
                                                <div class="image-container">
                                                    <a href="{{ route('photo.profil') }}">
                                                        <img src="{{ asset('images_profil/' .Auth::user()->profile->image) }}">
                                                    </a>
                                                </div>
                                                <h5 class="mb-1 text-white">{{ Auth::user()->profile->first_name }}</h5>
                                                <h6 class="text-light"> {{ Auth::user()->profile->last_name }}</h6>
                                            </div>
                                            <div class="card-body">
                                                <ul class="list-group shadow-none">
                                                    <li class="list-group-item">
                                                        <div class="list-icon">
                                                            <i class="fa fa-phone-square"></i>
                                                        </div>
                                                        <div class="list-details">
                                                            <span>{{ Auth::user()->profile->phone }}</span>
                                                            <small>Numero telephone</small>
                                                        </div>
                                                    </li>
                                                    <li class="list-group-item">
                                                        <div class="list-icon">
                                                            <i class="fa fa-envelope"></i>
                                                        </div>
                                                        <div class="list-details">
                                                            <span class="__cf_email__" data-cfemail="8ee7e0e8e1ceebf6efe3fee2eba0ede1e3">{{ Auth::user()->email }}</span>
                                                            <small>adresse email</small>
                                                        </div>
                                                    </li>
                                                    <li class="list-group-item">
                                                        <div class="list-icon">
                                                            <i class="fa fa-globe"></i>
                                                        </div>
                                                        <div class="list-details">
                                                            <span class="__cf_email__" data-cfemail="8ee7e0e8e1ceebf6efe3fee2eba0ede1e3">{{ Auth::user()->profile->dateNaissance}}</span>
                                                            <small>date naissance</small>
                                                        </div>
                                                    </li>
                                                    <li class="list-group-item">
                                                        <div class="list-icon">
                                                            <i class="fa fa-globe"></i>
                                                        </div>
                                                        <div class="list-details">
                                                            <span>{{ Auth::user()->profile->sexe }}</span>
                                                            <small>Sexe</small>
                                                        </div>
                                                    </li>
                                                </ul>
                                                <div class="row text-center mt-4">
                                                    <div class="col p-2">
                                                        <h4 class="mb-1 line-height-5">154</h4>
                                                        <small class="mb-0 font-weight-bold">Projects</small>
                                                    </div>
                                                    <div class="col p-2">
                                                        <h4 class="mb-1 line-height-5">2.2k</h4>
                                                        <small class="mb-0 font-weight-bold">Followers</small>
                                                    </div>
                                                    <div class="col p-2">
                                                        <h4 class="mb-1 line-height-5">9.1k</h4>
                                                        <small class="mb-0 font-weight-bold">Views</small>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-8">
                                    <div class="card z-depth-3">
                                        <div class="card-body">
                                            <ul class="nav nav-pills nav-pills-primary nav-justified">
                                                <li class="nav-item">
                                                    <a href="javascript:void();" data-target="#profile" data-toggle="pill" class="nav-link active show"><i class="icon-user"></i> <span class="hidden-xs">Profil</span></a>
                                                </li>
                                                <li class="nav-item">
                                                    <a href="javascript:void();" data-target="#messages" data-toggle="pill" class="nav-link"><i class="icon-envelope-open"></i> <span class="hidden-xs">Experiences</span></a>
                                                </li>
                                                <li class="nav-item">
                                                    <a href="javascript:void();" data-target="#edit" data-toggle="pill" class="nav-link"><i class="icon-note"></i> <span class="hidden-xs">Editer profil</span></a>
                                                </li>
                                            </ul>
                                            <div class="tab-content p-3">
                                                <div class="tab-pane active show" id="profile">
                                                    <h5 class="mb-3">PRofil utilisateur</h5>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <h6>About</h6>
                                                            <p>
                                                                Web Designer, UI/UX Engineer
                                                            </p>
                                                            <h6>Hobbies</h6>
                                                            <p>
                                                                Indie music, skiing and hiking. I love the great outdoors.
                                                            </p>

                                                        </div>
                                                        <div class="col-md-6">
                                                            <h6>Mes competences</h6>
                                                            @foreach (Auth::user()->competences as $competence)
                                                            <a href="javascript:void();" class="badge badge-dark badge-pill">{{ $competence->nom }}</a>
                                                            @endforeach
                                                            <hr>
                                                            <span class="badge badge-primary"><i class="fa fa-user"></i>900 Followers</span>
                                                            <span class="badge badge-success"><i class="fa fa-cog"></i> 43 Forks</span>
                                                            <span class="badge badge-danger"><i class="fa fa-eye"></i> 245 Views</span>
                                                        </div>
                                                        <div class="col-md-12">
                                                            <!-- 
                                                            <a href="#" id="ajouter-competence" class="btn btn-success">Modifier mes compétence</a>
                                                            
                                                            <div id="formulaire-competence" style="display: none;">
                                                            {{--{{!! $competences->links() !!}}--}}
                                                                <form action="{{ route('competence.store') }}" method="POST">
                                                                    @csrf
                                                                    <div class="form-group">
                                                                        <label for="competences">Compétences</label>
                                                                        <div class="form-control" id="competences">
                                                                            @foreach ($competences as $competence)
                                                                            <div>
                                                                                <input type="checkbox" name="competence[]" value="{{ $competence->id }}" {{ in_array($competence->id, Auth::user()->competences->pluck('id')->toArray()) ? 'checked' : '' }}>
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
                                                            <script>
                                                                document.getElementById('ajouter-competence').addEventListener('click', function(event) {
                                                                    event.preventDefault();
                                                                    document.getElementById('formulaire-competence').style.display = 'block';
                                                                });
                                                            </script>
                                                            -->
                                                            <a href="#" id="ajouter-competence" class="btn btn-success">Ajouter une nouvelle compétence</a>

                                                        </div>

                                                        <!-- Modal -->
                                                        <div class="modal fade" id="modal-competence" tabindex="-1" role="dialog" aria-labelledby="modal-competence-label" aria-hidden="true">
                                                            <div class="modal-dialog" role="document">
                                                                <div class="modal-content">
                                                                    <form action="{{ route('competence.store') }}" method="POST">
                                                                        @csrf
                                                                        <div class="modal-header">
                                                                            <h5 class="modal-title" id="modal-competence-label">Modifier les compétences</h5>
                                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                <span aria-hidden="true">&times;</span>
                                                                            </button>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            <div class="form-group">
                                                                                <label for="competences">Compétences</label>
                                                                                <div class="form-control" id="competences">
                                                                                    @foreach ($competences as $competence)
                                                                                    <div>
                                                                                        <input type="checkbox" name="competence[]" value="{{ $competence->id }}" {{ in_array($competence->id, Auth::user()->competences->pluck('id')->toArray()) ? 'checked' : '' }}>
                                                                                        <label>{{ $competence->nom }}</label>
                                                                                    </div>
                                                                                    @endforeach
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <button name="store" type="submit" class="btn btn-info">Ajouter</button>
                                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>

                                                </div>
                                                <div class="tab-pane" id="messages">
                                                    <div class="alert alert-info alert-dismissible" role="alert">
                                                        <button type="button" class="close" data-dismiss="alert">×</button>
                                                        <div class="alert-icon">
                                                            <i class="icon-info"></i>
                                                        </div>
                                                        <div class="alert-message">
                                                            <a href="{{ route('experience.add') }}" class="btn btn-success">Ajouter une nouvelle experience</a>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <h5 class="mt-2 mb-3"><span class="fa fa-clock-o ion-clock float-right"></span>Mes experiences</h5>
                                                        <table class="table table-hover table-striped">
                                                            <thead>
                                                                <tr>
                                                                    <th>Poste</th>
                                                                    <th>Nom de l'entreprise</th>
                                                                    <!-- <th>Description </th>
                                                                        <th>Date de Debut</th>
                                                                        <th>Date de fin</th> -->
                                                                    <th>Actions</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @forelse (Auth::user()->experiences as $experience)
                                                                <tr>
                                                                    <td>{{ $experience->poste }}</td>
                                                                    <td>{{ $experience->entreprise }}</td>
                                                                    <!-- <td>
                                                                            @if (strlen($experience->description) > 15)
                                                                            {{ substr($experience->description, 0, 15) }}...
                                                                            @else
                                                                            <p>{{ $experience->description }}</p>
                                                                            @endif
                                                                        </td> -->
                                                                    <!-- <td>{{ $experience->date_deb }}</td>
                                                                        <td>{{ $experience->date_fin }}</td> -->
                                                                    <td>
                                                                        <a href="{{ route('experience.show', ['experience' => $experience]) }}" class="btn btn-info">Voir</a>
                                                                        <a href="{{ route('experience.edit', ['experience' => $experience]) }}" class="btn btn-success">Modifier</a>
                                                                        <form action="{{ route('experience.destroy', ['experience' => $experience]) }}" method="POST" style="display: inline-block;">
                                                                            @csrf
                                                                            @method('DELETE')
                                                                            <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette experience ?')">Supprimer</button>
                                                                        </form>
                                                                    </td>
                                                                </tr>
                                                                @empty
                                                                <p>vous n'avez ajouter aucune experience</p>
                                                                @endforelse

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="tab-pane" id="edit">
                                                    <ul>
                                                        @foreach($errors->all() as $error)
                                                        <li style="font-size: red;">{{ $error }}</li>
                                                        @endforeach
                                                    </ul>
                                                    <form action="{{route('update.profil', Auth::user()->profile->id)}}" method="POST" enctype="multipart/form-data">
                                                        @csrf
                                                        <div class="form-group row">
                                                            <label class="col-lg-3 col-form-label form-control-label">Nom</label>
                                                            <div class="col-lg-9">
                                                                <input class="form-control" name="first_name" type="text" value="{{Auth::user()->profile->first_name}}" required>

                                                            </div>
                                                        </div>
                                                        <div class="form-group row">
                                                            <label class="col-lg-3 col-form-label form-control-label">Prenom</label>
                                                            <div class="col-lg-9">
                                                                <input class="form-control" type="text" name="last_name" value="{{Auth::user()->profile->last_name}}" required>

                                                            </div>
                                                        </div>
                                                        <div class="form-group row">

                                                            <label class="col-lg-3 col-form-label form-control-label">Telephone</label>
                                                            <div class="col-lg-9">
                                                                <input class="form-control" type="tel" name="phone" value="{{Auth::user()->profile->phone}}" required>
                                                            </div>
                                                        </div>
                                                        <div class="form-group row">
                                                            <label class="col-lg-3 col-form-label form-control-label">Pseudo</label>
                                                            <div class="col-lg-9">
                                                                <input class="form-control" type="text" name="pseudo" value="{{Auth::user()->profile->pseudo}}" required>
                                                            </div>
                                                        </div>
                                                        <div class="form-group row">
                                                            <label class="col-lg-3 col-form-label form-control-label">Change profile</label>
                                                            <div class="col-lg-9">
                                                                <input class="form-control" type="file" name="image">

                                                            </div>
                                                        </div>
                                                        <div class="form-group row">
                                                            <label class="col-lg-3 col-form-label form-control-label">date naissance</label>
                                                            <div class="col-lg-9">
                                                                <input class="form-control" type="date" name="date" value="{{Auth::user()->profile->dateNaissance}}">
                                                            </div>
                                                        </div>
                                                        <div class="form-group row">
                                                            <label class="col-lg-3 col-form-label form-control-label">Sexe</label>
                                                            <div class="col-lg-9">
                                                                <select name="sexe">
                                                                    <option value="M" {{ Auth::user()->profile->sexe == 'M' ? 'selected' : '' }}>Homme</option>
                                                                    <option value="F" {{ Auth::user()->profile->sexe == 'F' ? 'selected' : '' }}>Femme</option>
                                                                </select>
                                                            </div>
                                                        </div>


                                                        <div class="form-group row">
                                                            <label class="col-lg-3 col-form-label form-control-label"></label>
                                                            <div class="col-lg-9">
                                                                <input type="reset" class="btn btn-secondary" value="Annuler">
                                                                <input type="submit" class="btn btn-primary" value="Enregistrer">
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
                            <script src="https://code.jquery.com/jquery-1.10.2.min.js"></script>
                            <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.1/dist/js/bootstrap.bundle.min.js"></script>
                            <script type="text/javascript"></script>
                            <script>
                                document.getElementById('ajouter-competence').addEventListener('click', function(event) {
                                    event.preventDefault();
                                    $('#modal-competence').modal('show');
                                });
                            </script>
                    



                </div>
            </div>




</x-app-layout>