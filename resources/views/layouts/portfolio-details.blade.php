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
                        <li>offreEmploi->titre</li>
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
                                    <img src="assets/img/blog/blog-1.jpg" alt="" class="img-fluid">
                                </div>

                                <div class="swiper-slide">
                                    <img src="assets/img/blog/blog-1.jpg" alt="" class="img-fluid">
                                </div>

                                <div class="swiper-slide">
                                    <img src="assets/img/blog/blog-1.jpg" alt="" class="img-fluid">
                                </div>


                            </div>

                        </div>
                        <div class="entry-meta">
    <ul class="d-flex">
        <li class="d-flex align-items-center"><i class="bi bi-person"></i> <a href="blog-single.html">offreEmploi->User->name </a></li>
        <li class="d-flex align-items-center"><i class="bi bi-clock"></i> <a href="blog-single.html"><time datetime="2020-01-01">offreEmploi->date_publication</time></a></li>
        <li class="d-flex align-items-center"><i class="bi bi-chat-dots"></i> <a href="blog-single.html">offreEmploi->Candidatures->count()</a></li>
    </ul>
</div>

                    </div>

                    <div class="col-lg-4">
                        <div class="portfolio-info">
                            <h3>Project information</h3>
                            <ul>
                                <li><strong>Category</strong>: Web design</li>
                                <li><strong>Client</strong>: ASU Company</li>
                                <li><strong>Project date</strong>: 01 March, 2020</li>
                                <li><strong>Project URL</strong>: <a href="#">www.example.com</a></li>
                            </ul>
                            <div class="row">

                                <div class="col-lg-8 entries">
                                        <h2 class="entry-title">
                                            <a href="blog-single.html">offreEmploi->titre</a>
                                        </h2>

                                        <div class="entry-content">
                                            <p>
                                                offreEmploi->description
                                            </p>

                                            <p>
                                                ville: offreEmploi->Localite->nom
                                            </p>

                                            <blockquote>
                                                <p>
                                                    region : offreEmploi->Localite->Region->nom
                                                </p>
                                            </blockquote>



                                        </div>
                                </div><!-- End blog entries list -->

                            </div>
                        </div>
                    </div>

                    <a href="{{ route('candidature.create') }}" class="btn btn-success">postuler </a>
                    <div class="reply-form" style="margin-top: 10%;">
                        <h4>Leave a Reply</h4>
                        <p>Your email address will not be published. Required fields are marked * </p>
                        <form action="">
                            <div class="row">
                                <div class="col-md-6 form-group" style="margin-top: 2%;">
                                    <input name="name" type="text" class="form-control" placeholder="Your Name*">
                                </div>
                                <div class="col-md-6 form-group" style="margin-top: 2%;">
                                    <input name="email" type="text" class="form-control" placeholder="Your Email*">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col form-group" style="margin-top: 2%;">
                                    <input name="website" type="text" class="form-control" placeholder="Your Website">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col form-group" style="margin-top: 2%;">
                                    <textarea name="comment" class="form-control" placeholder="Your Comment*"></textarea>
                                </div>
                            </div>
                            <div style="margin-top: 2%;">
                                <button type="submit" class="btn btn-primary">Post Comment</button>
                            </div>
                        </form>

                    </div>

                </div>

            </div>
        </section><!-- End Portfolio Details Section -->

    </main><!-- End #main -->

    @include('layouts.footer')


    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

    <!-- Vendor JS Files -->
    <script src="assets/vendor/aos/aos.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
    <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
    <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
    <script src="assets/vendor/waypoints/noframework.waypoints.js"></script>
    <script src="assets/vendor/php-email-form/validate.js"></script>

    <!-- Template Main JS File -->
    <script src="assets/js/main.js"></script>

</body>

</html>