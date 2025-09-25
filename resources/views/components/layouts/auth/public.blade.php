<!DOCTYPE html>
<html lang="en">

<head>
    @include('partials.headpublic')
</head>

<body>

    <!-- Spinner Start -->
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->

    <!-- Topbar Start -->
    <div class="container-fluid topbar bg-secondary d-none d-xl-block w-100">
        <div class="container">
            <div class="row gx-0 align-items-center" style="height: 45px;">
                <div class="col-lg-6 text-center text-lg-start mb-lg-0">
                    <div class="d-flex flex-wrap">
                        <a href="#" class="text-muted me-4"><i
                                class="fas fa-map-marker-alt text-primary me-2"></i>Ubicación</a>
                        <a href="tel:+01234567890" class="text-muted me-4"><i
                                class="fas fa-phone-alt text-primary me-2"></i>74555455 </a>
                        <a href="mailto:example@gmail.com" class="text-muted me-0"><i
                                class="fas fa-envelope text-primary me-2"></i>Ejemplo@gmail.com</a>
                    </div>
                </div>
                <div class="col-lg-6 text-center text-lg-end">
                    <div class="d-flex align-items-center justify-content-end">
                        <a href="#" class="btn btn-light btn-sm-square rounded-circle me-3"><i
                                class="fab fa-facebook-f"></i></a>
                        <a href="#" class="btn btn-light btn-sm-square rounded-circle me-3"><i
                                class="fab fa-twitter"></i></a>
                        <a href="#" class="btn btn-light btn-sm-square rounded-circle me-3"><i
                                class="fab fa-instagram"></i></a>
                        <a href="#" class="btn btn-light btn-sm-square rounded-circle me-0"><i
                                class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar End -->
    <nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0">
        <a href="index.html" class="navbar-brand d-flex align-items-center px-4 px-lg-5">
            <h2 class="m-0 text-primary"><img src="img/taxijayula.png" width="70" alt="Logo"></i>Taxi Jayula</h2>
        </a>
        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-0">
                <a href="{{ route('home') }}" class="nav-item nav-link active">Principal</a>
                <a href="{{ route('destino') }}" class="nav-item nav-link">Destinos</a>
                <a href="{{ route('equipo') }}" class="nav-item nav-link">Equipo</a>
                <a href="{{ route('otros') }}" class="nav-item nav-link">Otros servicios</a>
                <a href="{{ route('contacto') }}" class="nav-item nav-link">Contacto</a>
            </div>
            <a href="" class="btn btn-primary py-4 px-lg-5 d-none d-lg-block">Comenzar<i
                    class="fa fa-arrow-right ms-3"></i></a>
        </div>
    </nav>
    <!-- Navbar & Hero Start -->




    {{ $slot }}









    <!-- Footer Start -->
    <div class="container-fluid footer py-5 wow fadeIn" data-wow-delay="0.2s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-md-6 col-lg-6 col-xl-3">
                    <div class="footer-item d-flex flex-column">
                        <div class="footer-item">
                            <h4 class="text-white mb-4">Sobre nosotros</h4>
                            <p class="mb-3">Taxi Jayula se consolidó como una empresa que fomenta la independencia,
                                la colaboración y la atención personalizada a sus clientes.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-3">
                    <div class="footer-item d-flex flex-column">
                        <h4 class="text-white mb-4">Enlaces</h4>
                        <a href="{{ route('nosotros') }}"><i class="fas fa-angle-right me-2"></i> Nosotros</a>
                        <a href="{{ route('destino') }}"><i class="fas fa-angle-right me-2"></i> Destinos</a>
                        <a href="{{ route('equipo') }}"><i class="fas fa-angle-right me-2"></i> Equipo</a>
                        <a href="{{ route('contacto') }}"><i class="fas fa-angle-right me-2"></i> Contáctanos</a>
                        <a href="{{ route('otros') }}"><i class="fas fa-angle-right me-2"></i> Otros servicios</a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-3">
                    <div class="footer-item d-flex flex-column">
                        <h4 class="text-white mb-4">Horas de trabajo</h4>
                        <div class="mb-3">
                            <h6 class="text-muted mb-0">Lunes - Viernes:</h6>
                            <p class="text-white mb-0">05.00 am to 10.00 pm</p>
                        </div>
                        <div class="mb-3">
                            <h6 class="text-muted mb-0">Sábado:</h6>
                            <p class="text-white mb-0">05.00 am to 10.00 pm</p>
                        </div>
                        <div class="mb-3">
                            <h6 class="text-muted mb-0">Vacaciones:</h6>
                            <p class="text-white mb-0">Todos los domingos son nuestras vacaciones</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-3">
                    <div class="footer-item d-flex flex-column">
                        <h4 class="text-white mb-4">Contactos
                        </h4>
                        <a href=""><i class="fa fa-map-marker-alt me-2"></i> Calle Miraflores - Potosi, San
                            Cristobal</a>
                        <a href="tel:+012 345 67890"><i class="fas fa-phone me-2"></i>74593541</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->

    <!-- Copyright Start -->
    <div class="container-fluid copyright py-4 bg-dark">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-md-6 text-center text-md-start mb-md-0">
                    <span class="text-body">
                        <a href="#" class="border-bottom text-white">
                            <i class="fas fa-copyright"></i><a class="text-light me-2"
                                href="https://techserviceweb.com">TechService</a>
                        </a>, Todos los derechos reservados.
                    </span>
                </div>
                <div class="col-md-6 text-center text-md-end text-body small">
                    <span class="text-muted">
                        Basado en recursos de
                        <a class="text-muted border-0" href="https://htmlcodex.com" target="_blank">HTML Codex</a>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Copyright End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-secondary btn-lg-square rounded-circle back-to-top"><i
            class="fa fa-arrow-up"></i></a>



    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>
