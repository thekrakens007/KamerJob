<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Autres balises d'en-tête -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
    <style>
        .image {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 20%;

            /* Autres styles */
        }

        .category {
            position: relative;
            background-color: rgba(0, 255, 0, 0.2);
            /* Vert clair avec une transparence de 0.2 */
            /* Autres styles */
        }

        .category:hover {
            background-color: rgba(0, 255, 0, 0.3);
            /* Vert clair avec une transparence de 0.5 */
            /* Autres styles */
        }

        .offer-card {
            width: 25%;
            /* 4 div par ligne */
            padding: 10px;
            position: relative;
            overflow: hidden;
            box-sizing: border-box;
        }

        .offer-image {
            position: relative;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }

        .offer-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: opacity 0.3s;
        }

        .offer-card:hover .offer-details {
            opacity: 1;
        }

        .offer-details {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .offer-title {
            font-weight: bold;
            font-size: 20px;
            margin-bottom: 10px;
        }

        .offer-container {
            display: flex;
            flex-wrap: wrap;
        }


        .offer-description {
            font-size: 16px;
            text-align: center;
            margin: 0 20px;
        }

        .offer-link-icon {
            font-size: 24px;
            margin-top: 10px;
        }
    </style>
</head>




@include('layouts.head')

<body>

    @include('layouts.header')

    <!-- ======= Hero Section ======= -->
    <section id="hero">
        <div id="heroCarousel" data-bs-interval="5000" class="carousel slide carousel-fade" data-bs-ride="carousel">

            <div class="carousel-inner" role="listbox">

                <!-- Slide 1 -->
                <div class="carousel-item active" style="background-image: url('/assets/img/slide/slide-1.jpg');">
                    <div class="carousel-container">
                        <div class="carousel-content animate__animated animate__fadeInUp">
                            <h2>Welcome to <span>KamerJob</span></h2>
                            <p>Un emploi n'est pas seulement un travail, c'est une opportunité de se réaliser, de grandir et de contribuer. Notre site d'emploi vous connecte avec les opportunités qui correspondent à vos aspirations, où vous pouvez trouver votre passion et façonner votre avenir professionnel. Ensemble, nous construisons des chemins vers le succès et l'épanouissement professionnel</p>
                            <div class="text-center"><a href="" class="btn-get-started">Read More</a></div>
                        </div>
                    </div>
                </div>

                <!-- Slide 2 -->
                <div class="carousel-item" style="background-image: url(assets/img/slide/slide-2.jpg);">
                    <div class="carousel-container">
                        <div class="carousel-content animate__animated animate__fadeInUp">
                            <h2>KamerJob</h2>
                            <p> "Trouve un travail que tu aimes et tu n'auras jamais à travailler un seul jour de ta vie."</p>
                            <div class="text-center"><a href="" class="btn-get-started">Read More</a></div>
                        </div>
                    </div>
                </div>

                <!-- Slide 3 -->
                <div class="carousel-item" style="background-image: url(assets/img/slide/slide-3.jpg);">
                    <div class="carousel-container">
                        <div class="carousel-content animate__animated animate__fadeInUp">
                            <h2>KamerJob</h2>
                            <p>La clé de la réussite professionnelle réside dans la découverte de l'emploi parfaitement adapté à vos compétences, vos intérêts et vos ambitions. Notre site d'emploi vous ouvre les portes vers un monde de possibilités, où chaque poste est une occasion de croissance, d'épanouissement et de succès.</p>
                            <div class="text-center"><a href="" class="btn-get-started">Read More</a></div>
                        </div>
                    </div>
                </div>

            </div>

            <a class="carousel-control-prev" href="#heroCarousel" role="button" data-bs-slide="prev">
                <span class="carousel-control-prev-icon bi bi-chevron-left" aria-hidden="true"></span>
            </a>

            <a class="carousel-control-next" href="#heroCarousel" role="button" data-bs-slide="next">
                <span class="carousel-control-next-icon bi bi-chevron-right" aria-hidden="true"></span>
            </a>

            <ol class="carousel-indicators" id="hero-carousel-indicators"></ol>

        </div>
    </section><!-- End Hero -->

    <main id="main">

        <!-- ======= About Us Section ======= -->
        <section id="about-us" class="about-us">
            <div class="container" data-aos="fade-up">

                <div class="row content">
                    <div class="col-lg-6" data-aos="fade-right">
                        <h2>Votre prochaine <br>
                            grande opportunité
                            <br> commence ici
                        </h2>
                        <h4>Rejoignez-nous dès maintenant et découvrez comment notre site d'offres d'emploi en ligne peut vous aider à trouver votre prochaine opportunité professionnelle. Naviguez à travers les annonces, créez votre profil et commencez à bâtir votre carrière dès aujourd'hui.</h4>
                    </div>
                    <div class="col-lg-6 pt-4 pt-lg-0" data-aos="fade-left">
                        <p>
                            Notre site offre une gamme de fonctionnalités puissantes pour vous aider à trouver le poste idéal et faciliter le processus de recrutement pour les employeurs</p>
                        <ul>
                            <li><i class="ri-check-double-line"></i>Confidentialité des données </li>
                            <li><i class="ri-check-double-line"></i>Recherche d'emploi avancée </li>
                            <li><i class="ri-check-double-line"></i>Gestion du processus de candidature </li>
                            <li><i class="ri-check-double-line"></i>Messagerie interne</li>
                            <li><i class="ri-check-double-line"></i>Candidature en ligne</li>
                            <li><i class="ri-check-double-line"></i>Annonces d'emploi </li>



                        </ul>

                    </div>
                </div>

            </div>
        </section><!-- End About Us Section -->

        <!-- ======= Services Section ======= -->
        <!-- ======= Services = categories ======= -->


        <section id="services" class="services section-bg">
            <div class="row category">

                @foreach ($categories as $category)
                <div class="col-lg-4 col-md-6 d-flex align-items-stretch mt-4" data-aos="zoom-in" data-aos-delay="200">
                    <div class="icon-box iconbox-red">
                        <div class="image">
                            <a href="{{ route('offre_emplois.offrecat',$category->id) }}"><img width="300" height="300" style="border-radius:10%" src="{{ $category->image }}" alt="{{ $category->nom }}"></a>
                        </div>
                        <div class="imgs">
                            <h4><a href="{{ route('offre_emplois.offrecat',$category->id) }}">{{ $category->nom }}</a></h4>
                            <p>{{ $category->description }}</p>
                        </div>
                    </div>
                </div>

                @endforeach
            </div>
        </section>
        <!-- End Services Section -->
        <br><br>



        <section>

            <style>
                .text-container {
                    text-align: center;
                }

                .large-text {
                    font-size: 30px;
                    font-weight: bold;
                    color: #333;
                    margin-bottom: 20px;
                }

                .styled-text {
                    font-size: 20px;
                    color: #666;
                    line-height: 1.5;
                }
            </style>

            <div class="text-container">
                <div class="large-text">Trouvez votre prochaine opportunité professionnelle parmis nos offres exceptionnelles !</div>
                <div class="styled-text">Notre site d'emploi en ligne regroupe une sélection diversifiée d'offres provenant d'entreprises renommées et en pleine croissance. Que vous soyez à la recherche d'un emploi dans le domaine de la technologie, des finances, du marketing ou d'autres secteurs passionnants, nous avons ce qu'il vous faut. Découvrez dès maintenant quelques-unes de nos offres phares et prenez le premier pas vers votre réussite professionnelle. Explorez notre site et trouvez l'emploi de vos rêves !</div>
            </div>
                <br><br>


            <div class="offer-container">
                @forelse ($offreEmplois as $offreEmploi)
                <div class="offer-card">
                    <div class="offer-image">
                        <img src="/offreimg/{{ $offreEmploi->image }}" alt="Offre d'emploi">
                    </div>
                    <div class="offer-details">
                        <h3 class="offer-title">{{ $offreEmploi->titre }}</h3>
                        <p class="offer-description">{{ $offreEmploi->description }}</p>
                        <a href="/offreimg/{{ $offreEmploi->image }}" data-gallery="portfolioGallery" class="portfolio-lightbox preview-link" title="App 1"><i class="bx bx-plus"></i></a>

                        <a href="{{route('offre_emplois.show',$offreEmploi->id)}}"><i class="fas fa-link offer-link-icon"></i></a>
                    </div>
                </div>
                @empty
                <p>aucune offre pour le moment</p>
                @endforelse
            </div>
        </section>

        <!-- ======= Our Clients Section ======= -->
        <section id="clients" class="clients">
            <div class="container" data-aos="fade-up">

                <div class="section-title">
                    <h2>Les entreprises qui recrutent</h2>
                </div>

                <div class="row no-gutters clients-wrap clearfix" data-aos="fade-up">

                    <div class="col-lg-3 col-md-4 col-6">
                        <div class="client-logo">
                            <img src="assets/img/clients/client2.png" class="img-fluid" alt="">
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-4 col-6">
                        <div class="client-logo">
                            <img src="assets/img/clients/client1.png" class="img-fluid" alt="">
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-4 col-6">
                        <div class="client-logo">
                            <img src="assets/img/clients/client3.jpeg" class="img-fluid" alt="">
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-4 col-6">
                        <div class="client-logo">
                            <img src="assets/img/clients/client4.png" class="img-fluid" alt="">
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-4 col-6">
                        <div class="client-logo">
                            <img src="assets/img/clients/client-5.png" class="img-fluid" alt="">
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-4 col-6">
                        <div class="client-logo">
                            <img src="assets/img/clients/client-6.png" class="img-fluid" alt="">
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-4 col-6">
                        <div class="client-logo">
                            <img src="assets/img/clients/client-7.png" class="img-fluid" alt="">
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-4 col-6">
                        <div class="client-logo">
                            <img src="assets/img/clients/client-8.png" class="img-fluid" alt="">
                        </div>
                    </div>

                </div>

            </div>
        </section><!-- End Our Clients Section -->

    </main><!-- End #main -->

    <!-- ======= Footer ======= -->
    @include('layouts.footer')




</body>

</html>