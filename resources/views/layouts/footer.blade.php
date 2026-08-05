<footer class="bg-dark text-white pt-4">
    <div class="container mb-4 border-bottom pb-3">
        <div class="row align-items-center">
            <div class="col-md-6 mb-2 mb-md-0">
                <strong>Suscríbete a nuestro boletín y conoce las promociones que tenemos</strong>
            </div>
            <div class="col-md-6">
                <form method="POST" action="{{ route('subscribe') }}" class="d-flex" id="subscribe-form">
                    @csrf
                    <input type="email" name="email" class="form-control rounded-0 @error('email') is-invaid @enderror" placeholder="Ingresa tu Email">
                    @error('email')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                    <button class="btn btn-danger rounded-0 ms-2" type="submit">Suscribirme</button>
                </form>

                <div id="subscribe-feedback" class="small mt-2" style="display:none;"></div>
            </div>
        </div>
    </div>

    <div class="container" id="contact">
        <div class="row text-start">
            <div class="col-12 col-md-3 mb-3">
                <h6 class="text-uppercase fw-bold">Contáctanos</h6>
                <p class="mb-0">Av. Cruz del Sur 2540,<br>Guadalajara, México</p>
                <p class="mb-0 mt-2">Comunícate al<br>333 309 90 76</p>
            </div>

            <div class="col-12 col-md-3 mb-3">
                <h6 class="text-uppercase fw-bold">Links</h6>
                <ul class="list-unstyled mb-0">
                    <li><a href="#" class="text-white text-decoration-none">Acerca de Nosotros</a></li>
                    <li><a href="#" class="text-white text-decoration-none">Envíos</a></li>
                    <li><a href="#" class="text-white text-decoration-none">Métodos de Pago</a></li>
                </ul>
            </div>

            <div class="col-12 col-md-2 mb-3">
                <h6 class="text-uppercase fw-bold">Síguenos en</h6>
                <ul class="list-unstyled mb-0">
                    <li><a href="#" class="text-white text-decoration-none">Facebook</a></li>
                    <li><a href="#" class="text-white text-decoration-none">Instagram</a></li>
                </ul>
            </div>

            <div class="col-12 col-md-4 mb-3">
                <div class="bg-secondary text-white d-flex align-items-center justify-content-center"
                    style="height: 300px;">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3733.5482105513606!2d-103.38137402384972!3d20.64726418090833!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8428ade90b128b5b%3A0x52429954675db782!2sAv.%20Cruz%20del%20Sur%202540%2C%20Jardines%20de%20La%20Cruz%2C%2044950%20Guadalajara%2C%20Jal.!5e0!3m2!1ses!2smx!4v1754155920698!5m2!1ses!2smx"
                        width="420" height="300" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-6">
                <small><a href="#" class="text-white text-decoration-none">Aviso de privacidad</a> |
                    <a href="#" class="text-white text-decoration-none">Términos y condiciones</a>
                </small>
            </div>
            <div class="col-md-6 text-md-end">
                <small>Fayplos ©2025 Derechos Reservados</small>
            </div>
        </div>
        <br><br>
    </div>
</footer>
