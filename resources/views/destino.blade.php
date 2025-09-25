<x-layouts.public :title="__('Principal')">


    <style>
        /* Asegura que el iframe se ajuste al ratio de Bootstrap */
        .mapa-responsive iframe {
            width: 100% !important;
            height: 100% !important;
            border: 0;
        }

        /* Ajustes para que las imágenes no estiren la card */
       .destino-card .img-half {
    width: 100%;
    height: 100px;     /* altura fija */
    object-fit: cover; /* recorta la imagen y evita deformación */
    border-radius: 10px; /* opcional para estética */
}

    </style>
    <div class="container my-5">
        <h2 class="mb-4 text-center fw-bold">🚕 Rutas Locales</h2>
        <p class="text-center text-muted">Estimado, las tarifas locales son las siguientes:</p>

        <div class="row g-4">

            <!-- Card San Cristóbal -->
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0 rounded-4">
                    <img src="https://www.oxigeno.bo/sites/default/files/styles/standar_640x480/public/field/image/con-esta-opcion-de-google-maps-podrias-saber-si-tu-pareja-es-infiel-imagen-captura-pantallamoda-042c1.jpg?itok=69oHI8-e" class="card-img-top rounded-top-4" alt="San Cristóbal">
                    <div class="card-body text-center">
                        <h5 class="card-title text-primary">Carrera dentro de San Cristóbal</h5>
                        <p class="card-text mb-1">💲 Día: <strong>3 Bs</strong></p>
                        <p class="card-text">🌙 Noche: <strong>5 Bs</strong></p>
                    </div>
                </div>
            </div>

            <!-- Card Cementerio -->
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0 rounded-4">
                    <img src="https://www.oxigeno.bo/sites/default/files/styles/standar_640x480/public/field/image/con-esta-opcion-de-google-maps-podrias-saber-si-tu-pareja-es-infiel-imagen-captura-pantallamoda-042c1.jpg?itok=69oHI8-e" class="card-img-top rounded-top-4" alt="Cementerio">
                    <div class="card-body text-center">
                        <h5 class="card-title text-success">Cementerio de San Cristóbal</h5>
                        <p class="card-text mb-1">💲 Día: <strong>6 Bs</strong></p>
                        <p class="card-text">🌙 Noche: <strong>8 Bs</strong></p>
                    </div>
                </div>
            </div>

            <!-- Card Delivery -->
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0 rounded-4">
                    <img src="https://www.oxigeno.bo/sites/default/files/styles/standar_640x480/public/field/image/con-esta-opcion-de-google-maps-podrias-saber-si-tu-pareja-es-infiel-imagen-captura-pantallamoda-042c1.jpg?itok=69oHI8-e" class="card-img-top rounded-top-4" alt="Delivery">
                    <div class="card-body text-center">
                        <h5 class="card-title text-danger">Delivery en San Cristóbal</h5>
                        <p class="card-text mb-1">💲 Día: <strong>5 Bs</strong></p>
                        <p class="card-text">🌙 Noche: <strong>7 Bs</strong></p>
                    </div>
                </div>
            </div>

        </div>

        <!-- Horarios -->
        <div class="mt-5 text-center">
            <h5 class="fw-bold">🕒 Horarios</h5>
            <p class="mb-1">☀️ <strong>Diurno:</strong> 6:00 am – 10:00 pm</p>
            <p>🌙 <strong>Nocturno:</strong> 10:00 pm – 6:00 am</p>
        </div>
    </div>


    <div class="container my-5">
        <h2 class="mb-4 text-center">Otras Rutas Disponibles</h2>
        <div class="input-group mb-4">
            <input type="text" id="buscador" class="form-control" placeholder="Buscar por salida o llegada">
            <button class="btn btn-outline-secondary" id="clearBtn" type="button">Limpiar</button>
        </div>
        <div class="row g-4" id="lista-destinos">
            @foreach ($destinos as $item)
                <div class="col-md-6 col-lg-4 destino-item" data-salida="{{ $item->lugar_salida }}"
                    data-llegada="{{ $item->lugar_llegada }}">
                    <div class="card destino-card shadow-sm h-100 border-0 rounded-4">
                        <div class="card-body p-3">

                            <!-- SALIDA -->
                            <div class="row align-items-center mb-3">
                                <div class="col-7">
                                    <h6 class="text-primary mb-1">Salida</h6>
                                    <p class="mb-0"><strong>{{ $item->lugar_salida }}</strong></p>
                                </div>
                                <div class="col-5 text-center">
                                    @if ($item->foto_salida)
                                        <img src="{{ asset('storage/' . $item->foto_salida) }} " alt="Foto salida"
                                            class="img-fluid rounded img-half">
                                    @else
                                        <img src="https://img.freepik.com/vector-premium/vector-diseno-caracteres-mascota-carpeta-archivos_166742-4413.jpg?semt=ais_incoming&w=740&q=80" alt="Sin imagen"
                                            class="img-fluid rounded img-half">
                                    @endif
                                </div>
                            </div>

                            <!-- LLEGADA -->
                            <div class="row align-items-center mb-3">
                                <div class="col-7">
                                    <h6 class="text-success mb-1">Destino</h6>
                                    <p class="mb-0"><strong>{{ $item->lugar_llegada }}</strong></p>
                                </div>
                                <div class="col-5 text-center">
                                    @if ($item->foto_llegada)
                                        <img src="{{ asset('storage/' . $item->foto_llegada) }}" alt="Foto llegada"
                                            class="img-fluid rounded img-half">
                                    @else
                                        <img src="https://img.freepik.com/vector-premium/vector-diseno-caracteres-mascota-carpeta-archivos_166742-4413.jpg?semt=ais_incoming&w=740&q=80" alt="Sin imagen"
                                            class="img-fluid rounded img-half">
                                    @endif
                                </div>
                            </div>

                            <!-- INFO -->
                            <div class="mb-3">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item px-0"><strong>Tiempo estimado:</strong>
                                        {{ $item->tiempoestimado ?? 'No especificado' }}</li>
                                    <li class="list-group-item px-0"><strong>Precio diurno:</strong>
                                        {{ $item->preciodiurno ? $item->preciodiurno . ' Bs' : 'N/D' }}</li>
                                    <li class="list-group-item px-0"><strong>Precio nocturno:</strong>
                                        {{ $item->precionocturno ? $item->precionocturno . ' Bs' : 'N/D' }}</li>
                                    <li class="list-group-item px-0"><strong>Precio delivery:</strong>
                                        {{ $item->preciodelivery ? $item->preciodelivery . ' Bs' : 'N/D' }}</li>
                                </ul>
                            </div>

                            <!-- MAPA -->
                            @if ($item->mapa)
                                <div class="mb-2">
                                    <h6 class="mb-2">Ubicación</h6>
                                    <div class="ratio ratio-16x9 mapa-responsive rounded">
                                        {!! $item->mapa !!}
                                    </div>
                                </div>
                            @endif

                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div id="no-results" class="text-center mt-4" style="display:none;">
            No se encontraron resultados.
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const buscador = document.getElementById('buscador');
            const items = document.querySelectorAll('.destino-item');
            const noResults = document.getElementById('no-results');
            const clearBtn = document.getElementById('clearBtn');

            // Normaliza texto: minúsculas + quita acentos
            function normalizeText(str) {
                if (!str) return '';
                return String(str)
                    .toLowerCase()
                    .normalize('NFD')
                    .replace(/[\u0300-\u036f]/g, ''); // elimina diacríticos
            }

            function search(value) {
                const q = normalizeText(value.trim());
                let visibleCount = 0;

                items.forEach(item => {
                    // Preferimos los data-attrs, si no existen leemos el texto dentro de los spans
                    const salida = normalizeText(item.dataset.salida || (item.querySelector('.salida-text')
                        ?.textContent || ''));
                    const llegada = normalizeText(item.dataset.llegada || (item.querySelector(
                        '.llegada-text')?.textContent || ''));
                    const combined = (salida + ' ' + llegada);

                    if (!q || combined.includes(q)) {
                        item.style.display = '';
                        visibleCount++;
                    } else {
                        item.style.display = 'none';
                    }
                });

                noResults.style.display = (visibleCount === 0) ? '' : 'none';
            }

            // Debounce simple
            function debounce(fn, delay = 200) {
                let t;
                return function(...args) {
                    clearTimeout(t);
                    t = setTimeout(() => fn.apply(this, args), delay);
                }
            }

            buscador.addEventListener('input', debounce(function(e) {
                search(e.target.value);
            }, 150));

            if (clearBtn) {
                clearBtn.addEventListener('click', function() {
                    buscador.value = '';
                    search('');
                    buscador.focus();
                });
            }
        });
    </script>

</x-layouts.public>
