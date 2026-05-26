 <!-- ======= Footer ======= -->
 <footer id="footer" >

    <div class="footer-top">
        <div class="container">
            <div class="row">

                <div class="col-lg-3 col-md-6 footer-contact">
                    <h3>KamerJob</h3>
                    <p>
                        <br>
                        Dschang<br>
                        Cameroun <br><br>
                        <br>
                        <strong>Phone:</strong> +237 654544565<br>
                        <strong>Email:</strong> kamerjob@gmail.com<br>
                    </p>
                </div>

                <div class="col-lg-2 col-md-6 footer-links">
                    <h4>Liens utiles</h4>
                    <ul>
                        <li><i class="bx bx-chevron-right"></i> <a href="#">Acceuil</a></li>
                        <li><i class="bx bx-chevron-right"></i> <a href="#">A prapos de nous</a></li>
                        <li><i class="bx bx-chevron-right"></i> <a href="#">Services</a></li>
                        <li><i class="bx bx-chevron-right"></i> <a href="#">Conditions d'utilisation</a></li>
                        <li><i class="bx bx-chevron-right"></i> <a href="#">Politique de confidentialité</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6 footer-links">
                    <h4>Categories</h4>
                    <ul>
                        <li><i class="bx bx-chevron-right"></i> <a href="#">Informatique</a></li>
                        <li><i class="bx bx-chevron-right"></i> <a href="#">Marketing</a></li>
                        <li><i class="bx bx-chevron-right"></i> <a href="#">Agriculture</a></li>
                        <li><i class="bx bx-chevron-right"></i> <a href="#">Transport</a></li>
                        <li><i class="bx bx-chevron-right"></i> <a href="#">Construction</a></li>
                    </ul>
                </div>

                <div class="col-lg-4 col-md-6 footer-newsletter">
                    <h4>Rejoignez notre newsletter.</h4>
                    <p>Ne manquez pas cette incroyable opportunité de faire partie d'une communauté dynamique qui valorise la connaissance et la croissance. Inscrivez-vous à notre newsletter aujourd'hui et embarquons ensemble pour ce voyage passionnant !</p>
                    <form action="" method="post">
                        <input type="email" name="email"><input type="submit" value="S'abonner">
                    </form>
                </div>

            </div>
        </div>
    </div>

    <div class="container d-md-flex py-4">

        <div class="me-md-auto text-center text-md-start">
            <div class="copyright">
                &copy; Copyright <strong><span>KamerJob</span></strong>. Tous droits réservés
            </div>

        </div>
        <div class="social-links text-center text-md-right pt-3 pt-md-0">
            <a href="#" class="twitter"><i class="bx bxl-twitter"></i></a>
            <a href="#" class="facebook"><i class="bx bxl-facebook"></i></a>
            <a href="#" class="instagram"><i class="bx bxl-instagram"></i></a>
            <a href="#" class="google-plus"><i class="bx bxl-skype"></i></a>
            <a href="#" class="linkedin"><i class="bx bxl-linkedin"></i></a>
        </div>
    </div>
</footer><!-- End Footer -->
<a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
    class="bi bi-arrow-up-short"></i></a>

<!-- Vendor JS Files -->
<script src="{{url('assets/vendor/aos/aos.js')}}"></script>
<script src="{{url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<script src="{{url('assets/vendor/glightbox/js/glightbox.min.js')}}"></script>
<script src="{{url('assets/vendor/isotope-layout/isotope.pkgd.min.js')}}"></script>
<script src="{{url('assets/vendor/swiper/swiper-bundle.min.js')}}"></script>
<script src="{{url('assets/vendor/waypoints/noframework.waypoints.js')}}"></script>
<script src="{{url('assets/vendor/php-email-form/validate.js')}}"></script>

<!-- Template Main JS File -->
<script src="{{url('assets/js/main.js')}}"></script>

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

 <!-- Template Main JS File -->
 <script src="{{url('assets/js/main.js')}}"></script>