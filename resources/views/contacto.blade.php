<x-layouts.public :title="__('contacto')">

    <div class="container my-5">
        <h2 class="text-center mb-4">📞 Contáctanos</h2>

        <div class="row g-4">
            <!-- Información principal -->
            <div class="col-md-6">
                <div class="card shadow-lg border-0 h-100">
                    <div class="card-body text-center">
                        <img src="https://img.freepik.com/free-vector/contact-us-concept-landing-page_52683-18526.jpg?w=740"
                            alt="Contacto" class="img-fluid rounded mb-3" style="max-height:200px; object-fit:cover;">
                        <h4 class="mb-3">Estamos aquí para ayudarte</h4>
                        <p><i class="bi bi-envelope-fill text-primary"></i> contacto@tusitio.com</p>
                        <p><i class="bi bi-telephone-fill text-success"></i> +591 71234567</p>
                        <p><i class="bi bi-geo-alt-fill text-danger"></i> San Cristóbal, Potosí - Bolivia</p>
                    </div>
                </div>
            </div>

            <!-- Mapa -->
            <div class="col-md-6">
                <div class="card shadow-lg border-0 h-100">
                    <div class="card-body p-0">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3865.0293765160727!2d-67.16684523036258!3d-21.15306294804205!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94000fd8ea8653f1%3A0x7a48c9c14faf931a!2sTechService!5e1!3m2!1ses!2sbo!4v1758837204751!5m2!1ses!2sbo" width="100%"  
                            height="300" style="border:0;" allowfullscreen="" loading="lazy">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>

        <!-- Redes sociales -->
        <div class="text-center my-4">
            <h5>Síguenos en redes</h5>
            <a href="#" class="btn btn-outline-primary btn-sm mx-1"><i class="bi bi-facebook"></i></a>
            <a href="#" class="btn btn-outline-info btn-sm mx-1"><i class="bi bi-tiktok-x"></i></a>
            <a href="#" class="btn btn-outline-danger btn-sm mx-1"><i class="bi bi-instagram"></i></a>
            <a href="#" class="btn btn-outline-success btn-sm mx-1"><i class="bi bi-whatsapp"></i></a>
        </div>

        <!-- Formulario de contacto 
        <div class="card shadow-lg border-0">
            <div class="card-body">
                <h5 class="text-center mb-3">Envíanos un mensaje</h5>
                <form>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <input type="text" class="form-control" placeholder="Tu nombre" required>
                        </div>
                        <div class="col-md-6">
                            <input type="email" class="form-control" placeholder="Tu correo" required>
                        </div>
                        <div class="col-12">
                            <textarea class="form-control" rows="4" placeholder="Tu mensaje..." required></textarea>
                        </div>
                        <div class="col-12 text-center">
                            <button type="submit" class="btn btn-primary px-4">Enviar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>-->
    </div>

</x-layouts.public>
