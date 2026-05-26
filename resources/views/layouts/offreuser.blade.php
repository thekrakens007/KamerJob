<x-app-layout>

    <head>
        <title>Liste des offres d'emploi</title>
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
        <style>
            .card {
                margin-bottom: 20px;
            }
        </style>
    </head>
    <div class="py-12" data-aos="fade-up">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <h1 style="text-align: center;">Liste des offres d'emploi</h1>
                <section id="blog" class="blog">
                    <div class="container" data-aos="fade-up">
                        <div class="row">
                            <div class="col-lg-8 entries">
                                <a href="{{ route('offre_emplois.create') }}" class="btn btn-success">Ajouter une offre</a><br><br>

                                @forelse ($offreEmplois as $offreEmploi)

                                <article style="width: 90%;" class="entry">

                                    <div style="width: 90%;" class="entry-img">
                                        <img src="/offreimg/{{ $offreEmploi->image }}" alt="" class="img-fluid">
                                    </div>

                                    <h2 class="entry-title">
                                        <a href="{{ route('user.offreusershow',$offreEmploi->id) }}">{{ $offreEmploi->titre }}</a>
                                    </h2>
                                    <h2 class="entry-title">
                                    </h4> nombre de candidature :  {{ $offreEmploi->candidatures->count() }}</h4>
                                    </h2>

                                    <div class="entry-content">
                                        <p>
                                            {{ $offreEmploi->description }}
                                        </p>
                                        <div class="read-more">
                                            <a href="{{ route('user.offreusershow',$offreEmploi->id) }}">Voir</a>
                                            <a href="{{ route('offre_emplois.edit', $offreEmploi->id) }}">Modifier</a>
                                            <form action="{{ route('offre_emplois.destroy', $offreEmploi->id) }}" method="POST" style="display: inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette offre ?')">Supprimer</button>
                                            </form>


                                        </div>
                                    </div>

                                </article><!-- End blog entry -->

                                @empty
                                <tr>
                                    <td colspan="6"> Aucun emploi pour le moment </td>
                                </tr>
                                @endforelse
                                <div class="blog-pagination">
                                    <ul class="justify-content-center">
                                        {{-- {{ $offreEmplois->links() }} --}}
                                    </ul>
                                </div>
                            </div>

                            <div class="col-lg-4">

                                <div class="sidebar">

                                    <h3 class="sidebar-title">Search</h3>
                                    <div class="sidebar-item search-form">
                                        <form action="">
                                            <input type="text">
                                            <button type="submit"><i class="bi bi-search"></i></button>
                                        </form>
                                    </div><!-- End sidebar search formn-->

                                    <h3 class="sidebar-title">Categories</h3>
                                    <div class="sidebar-item categories">
                                        <ul>
                                            @foreach ($categories as $categorie )
                                            <li><a href="{{ route('offre_emplois.offrecatuser',$categorie->id) }}">{{ $categorie->nom }}<span>
                                                        ({{ $categorie->offreEmploi->where('user_id',session()->get('usercourant')->id)->count() }})
                                                    </span></a></li>
                                            @endforeach
                                        </ul>

                                    </div><!-- End sidebar categories-->

                                    <h3 class="sidebar-title">Offres recentes</h3>
                                    <div class="sidebar-item recent-posts">
                                        @forelse ($offreRecentes as $offrerecente)
                                        <div class="post-item clearfix">
                                            <img src="{{ asset('offreimg/' . $offrerecente->image) }}" alt="{{ $offrerecente->nom }}" class="img-fluid">
                                            <h4><a href="{{ route('offre_emplois.show',$offrerecente->id) }}">{{ $offrerecente->titre  }}</a></h4>
                                            @if(session()->get('usercourant') )
                                            @if( session()->get('usercourant')->Candidatures()->where('offre_emploi_id', $offrerecente->id)->exists())
                                            <li class="d-flex align-items-center">
                                                <div class="portfolio-info">
                                                    <h4><small>Vous avez deja postuler a cette offre </small></h4>
                                                </div>
                                            </li>
                                            @endif
                                            @endif
                                            <time datetime="2020-01-01">{{ $offrerecente->date_publication }}</time>
                                        </div>
                                        @empty
                                        <p>aucune offre recente pour le moment</p>
                                        @endforelse

                                    </div><!-- End sidebar recent posts-->
                                    <h3 class="sidebar-title">sous catégories</h3>
                                    <div class="sidebar-item tags">
                                        <ul>
                                            @foreach ($sousCategories as $souscategorie)
                                            <li><a href="{{ route('offre_emplois.souscatuser',$souscategorie->id) }}">{{ $souscategorie->nom }}</a></li>
                                            @endforeach

                                        </ul>
                                    </div><!-- End sidebar tags-->

                                </div><!-- End sidebar -->

                            </div><!-- End blog sidebar -->

                        </div>

                        </div>


                </section><!-- End Blog Section -->
            </div>
        </div>


    </div>


    </main><!-- End #main -->


</x-app-layout>
