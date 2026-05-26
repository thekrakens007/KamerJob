<!DOCTYPE html>
<html lang="en">

@include('layouts.head')

<body>

    @include('layouts.header')


    <main id="main">

        <!-- ======= Breadcrumbs ======= -->
        <section id="breadcrumbs" class="breadcrumbs">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center">
                    <h2>Details offre</h2>
                    <ol>
                        <li><a href="/">Acceuil</a></li>
                        <li><a href="/offre-emplois">Liste des offres</a></li>
                        <li> {{ $offreEmploi->titre }} </li>
                    </ol>
                </div>

            </div>
        </section><!-- End Breadcrumbs -->

        <!-- ======= Portfolio Details Section ======= -->
        <section id="portfolio-details" class="portfolio-details">
            <div class="container" data-aos="fade-up">
                <div class="row gy-4">
                    <div class="col-lg-8">
                        <div class="portfolio-details-slider swiper">
                            <div class="swiper-wrapper align-items-center">

                                <div class="swiper-slide">

                                    <img src="{{ asset('offreimg/'.$offreEmploi->image) }}" alt="" class="img-fluid">
                                </div>

                                <div class="swiper-slide">
                                    <img src="{{ asset('offreimg/'.$offreEmploi->image) }}" alt="" class="img-fluid">
                                </div>

                                <div class="swiper-slide">
                                    <img src="{{ asset('offreimg/'.$offreEmploi->image) }}" alt="" class="img-fluid">
                                </div>
                            </div>
                        </div>
                        <div class="entry-meta">
                            <ul class="d-flex">
                            <div style="width: 55%;"><li class="d-flex align-items-center"><i class="bi bi-person"></i> <a href="">     {{ $offreEmploi->User->name  }}</a></li></div>
                            <div style="width: 40%;"><li class="d-flex align-items-center"><i class="bi bi-clock"></i><time datetime="2020-01-01">      {{ $offreEmploi->date_publication }}</time></li></div>
                            <div style="width: 35%;"><li class="d-flex align-items-center"> <a href="{{ route('messages.show', $offreEmploi->User->id) }}"><i class="bi bi-chat-dots"></i>    discuter avec l'employeur</a> </li></div>
                            
                            </ul>
                        </div>

                    </div>
                    <div class="col-lg-4">
                        <div class="portfolio-info">
                            <h3>Informations sur l'offre</h3>
                            <ul>
                                <li><strong>Categorie</strong>: {{ $offreEmploi->souscategories->categories->nom }}</li>
                                <li><strong>Titre</strong>:{{ $offreEmploi->titre }} </li>
                                <li><strong>Description</strong>: <p>{{ $offreEmploi->description }}</p>

                                </li>
                                <li><strong>Ville</strong>: {{ $offreEmploi->Localite->nom }}</li>
                                <li>
                                    <blockquote><strong>Region</strong>: {{ $offreEmploi->Localite->Region->nom }}</blockquote>
                                </li>

                            </ul>

                        </div>
                    </div>
                    @if(session()->get('usercourant'))
                    {{session()->get('usercourant')->Candidatures()->where('offre_emploi_id', session()->get('offrecourante')->id)->exists()}}
                    @if(session()->get('usercourant')->id==session()->get('offrecourante')->User->id)

                    <a href="{{ route('offre_emplois.edit', $offreEmploi->id) }}" class="btn btn-success">Modifier</a>
                    @elseif( session()->get('usercourant')->Candidatures()->where('offre_emploi_id', session()->get('offrecourante')->id)->exists())
                        <li class="d-flex align-items-center">
                            <div class="portfolio-info">
                            <h1>Vous avez deja postuler a cette offre </h1>
                            </div>
                        </li>
                    @else
                    <a href="{{ route('candidature.create') }}" class="btn btn-success">postuler </a>
                    @endif

                    @else
                    <a href="{{ route('candidature.create') }}" class="btn btn-success">postuler </a>
                    @endif

                    <!--
                    @if(session()->get('usercourant') )
                    @if(session()->get('usercourant')->id==session()->get('offrecourante')->User->id)
                    <a href="{{ route('offre_emplois.edit', $offreEmploi->id) }}" class="btn btn-success">Modifier</a>
                    @else
                    @forelse (session()->get('usercourant')->candidatures->pluck('offreEmploi') as $offreuser )
                    @if($offreuser->id==$offreEmploi->id)
                    <li class="d-flex align-items-center">
                        <div class="portfolio-info">
                            <h1>Vous avez deja postuler a cette offre </h1>
                        </div>
                    </li>
                    @endif
                    @empty
                    <a href="{{ route('candidature.create') }}" class="btn btn-success">postuler </a>
                    @endforelse
                    @endif
                    @else
                    <a href="{{ route('candidature.create') }}" class="btn btn-success">postuler </a>
                    @endif -->
                </div>


            </div>

        </section><!-- End Portfolio Details Section -->

    </main><!-- End #main -->

    @include('layouts.footer')
</body>

</html>
