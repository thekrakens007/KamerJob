<!DOCTYPE html>
<html lang="en">

@include('layouts.head')

<body>

    @include('layouts.header')


    <main id="main">

        <div>
            <p>Bienvenue sur notre plateforme d'emploi en ligne ! Explorez dès maintenant nos offres d'emploi et trouvez la carrière de vos rêves.</p>
        </div>

        <!-- ======= Breadcrumbs ======= -->
        <section id="breadcrumbs" class="breadcrumbs">
            <div class="container">

                <div class="d-flex justify-content-between align-items-center">
                    <h2>liste des offre</h2>
                    <ol>
                        <li><a href="/">Acceuil</a></li>
                        <li>liste des offres</li>
                    </ol>
                </div>
            </div>
        </section><!-- End Breadcrumbs -->

        <!-- ======= Blog Section ======= -->
        <section id="blog" class="blog">
            <div class="container" data-aos="fade-up">
                <div class="row">
                    <div class="row">
                        <div class="col-lg-8 entries">
                            @forelse ($offreEmplois as $offreEmploi)

                            <article class="entry">

                                <h2 class="entry-title">
                                    <img src="{{ asset('offreimg/' . $offreEmploi->image) }}" alt="{{ $offreEmploi->nom }}" class="img-fluid">
                                </h2>

                                <div class="entry-meta">
                                    <ul>
                                        <li class="d-flex align-items-center"><i class="bi bi-person"></i> <a href="{{ route('offre_emplois.show',$offreEmploi->id) }}">{{ $offreEmploi->User->name }}</a></li>
                                        <li class="d-flex align-items-center"><i class="bi bi-clock"></i> <a href="{{ route('offre_emplois.show',$offreEmploi->id) }}"><time datetime="2020-01-01">{{ $offreEmploi->date_publication }}</time></a></li>
                                        @if(session()->get('usercourant'))
                                        <div style="width: 35%;">
                                            <li class="d-flex align-items-center"> <a href="{{ route('messages.show', $offreEmploi->User->id) }}"><i class="bi bi-chat-dots"></i>{{ $messages->where('sender_id', $offreEmploi->user->id)->where('receiver_id', session()->get('usercourant')->id)->count() }}</a> </li>
                                        </div>
                                        @else
                                        <div style="width: 35%;">
                                            <li class="d-flex align-items-center"> <a href="{{ route('messages.show',$offreEmploi->User->id) }}"><i class="bi bi-chat-dots"></i> auccun message </a> </li>
                                        </div>
                                        @endif
                                        @if(session()->get('usercourant') )

                                        @if( session()->get('usercourant')->Candidatures()->where('offre_emploi_id', $offreEmploi->id)->exists())
                                        <li class="d-flex align-items-center">
                                            <h1>Vous avez deja postuler a cette offre </h1>
                                        </li>
                                        @endif
                                        @endif
                                    </ul>
                                </div>
                                <div class="entry-content">
                                    <p>
                                        {{ $offreEmploi->description }}
                                    </p>
                                    <div class="read-more">
                                        <a href="{{ route('offre_emplois.show',$offreEmploi->id) }}">Plus de details</a>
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
                                    {{ $offreEmplois->links() }}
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
                                        <li><a href="{{ route('offre_emplois.offrecat',$categorie->id) }}">{{ $categorie->nom }}<span>
                                                    ({{ $categorie->offreEmploi->count() }})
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
                                        <li><a href="{{ route('offre_emplois.souscat',$souscategorie->id) }}">{{ $souscategorie->nom }}  ({{ $souscategorie->offreEmplois->count() }})</a></li>
                                        @endforeach

                                    </ul>
                                </div>
                                <h3 class="sidebar-title">competences</h3>

                                <div class="sidebar-item tags">
                                    <ul>
                                        @foreach ($competences as $competence)
                                        <li><a href="{{ route('offre_emplois.competence',$competence->id) }}">{{ $competence->nom }}  ({{ $competence->offreEmplois->count() }})</a></li>
                                        @endforeach

                                    </ul>
                                </div>
                                <h3 class="sidebar-title">Regions</h3>

                                <div class="sidebar-item tags">
                                    <ul>
                                        @foreach ($regions as $region)
                                        <li><a href="{{ route('offre_emplois.region',$region->id) }}">{{ $region->nom }}  ({{ $region->offreEmplois->count() }})</a></li>
                                        @endforeach

                                    </ul>
                                </div><
                                <h3 class="sidebar-title">villes</h3>

                                <div class="sidebar-item tags">
                                    <ul>
                                        @foreach ($localites as $localite)
                                        <li><a href="{{ route('offre_emplois.localite',$localite->id) }}">{{ $localite->nom }}  ({{ $localite->offreEmplois->count() }})</a></li>
                                        @endforeach

                                    </ul>
                                </div><<!-- End sidebar tags-->

                            </div><!-- End sidebar -->

                        </div><!-- End blog sidebar -->

                    </div>

                </div>
            </div>

        </section>

    </main><!-- End #main -->

    @include('layouts.footer')


</body>

</html>

