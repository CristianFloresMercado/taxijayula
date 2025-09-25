<x-layouts.app :title="__('Dashboard')">

    <!--end breadcrumb-->
    <h6 class="mb-0 text-uppercase">Tabla de Destinos</h6>
    <hr />
    <div class="d-flex justify-content-between align-items-center mb-3">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal"
            data-bs-target="#exampleVerticallycenteredModal">Nuevo Destino</button>
        <!-- Modal nuevo destino -->
        <div class="modal fade" id="exampleVerticallycenteredModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <form action="{{ route('destinos.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title">Nuevo Destino</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            {{-- Inputs --}}
                            <div class="row">
                                <div class="col-4">
                                    <div class="mb-3">
                                        <label>Salida</label>
                                        <input type="text" name="lugar_salida" class="form-control"
                                            placeholder="Ingrese lugar de salida">
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="mb-3">
                                        <label>Destino</label>
                                        <input type="text" name="lugar_llegada" class="form-control"
                                            placeholder="Ingrese lugar de llegada">
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="mb-3">
                                        <label>Tiempo estimado</label>
                                        <input type="time" name="tiempoestimado" class="form-control">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-4">
                                    <div class="mb-3">
                                        <label>Precio diurno</label>
                                        <input type="number" step="0.01" name="preciodiurno" class="form-control"
                                            placeholder="Ingrese precio diurno">
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="mb-3">
                                        <label>Precio nocturno</label>
                                        <input type="number" step="0.01" name="precionocturno" class="form-control"
                                            placeholder="Ingrese precio nocturno">
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="mb-3">
                                        <label>Precio delivery</label>
                                        <input type="number" step="0.01" name="preciodelivery" class="form-control"
                                            placeholder="Ingrese precio delivery">
                                    </div>
                                </div>
                            </div>

                            {{-- Galería --}}
                            <div class="row">
                                <div class="col-4">
                                    <div class="mb-3">
                                        <label>Foto salida</label>
                                        <input type="file" name="foto_salida" class="form-control"
                                            onchange="previewImage(event, 'fotoSalida')">
                                    </div>
                                    <img id="fotoSalida" src="{{ asset('img/error.png') }}" alt="Preview"
                                        width="100" class="mt-2">
                                </div>
                                <div class="col-4">
                                    <div class="mb-3">
                                        <label>Foto llegada</label>
                                        <input type="file" name="foto_llegada" class="form-control"
                                            onchange="previewImage(event, 'fotoLlegada')">
                                    </div>
                                    <img id="fotoLlegada" src="{{ asset('img/error.png') }}" alt="Preview"
                                        width="100" class="mt-2">
                                </div>
                                <div class="col-4">
                                    <div class="mb-3">
                                        <label>Mapa</label>
                                        <input class="form-control" type="text" placeholder="Ingrese la URL"
                                            name="mapa">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                            <button type="submit" class="btn btn-primary">Guardar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- Fin Modal nuevo destino -->
    </div>
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="example" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Salida</th>
                            <th>Destino</th>
                            <th>Tiempo</th>
                            <th>Precio</th>
                            <th>Precio Nocturno</th>
                            <th>Delivery</th>
                            <th>Foto Salida</th>
                            <th>Mapa</th>
                            <th>Foto Llegada</th>
                            <th>Editar</th>
                            <th>Eliminar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($destino as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>{{ $item->lugar_salida ?: 'Vacio' }}</td>
                                <td>{{ $item->lugar_llegada ?: 'Vacio' }}</td>
                                <td>{{ $item->tiempoestimado ?: 'Vacio' }}</td>
                                <td>{{ $item->preciodiurno ? 'Bs. ' . $item->preciodiurno : 'Vacio' }}</td>
                                <td>{{ $item->precionocturno ? 'Bs. ' . $item->precionocturno : 'Vacio' }}</td>
                                <td>{{ $item->preciodelivery ? 'Bs. ' . $item->preciodelivery : 'Vacio' }}</td>
                                <td>
                                    <img src="{{ $item->foto_salida ? Storage::url($item->foto_salida) : asset('img/error.png') }}"
                                        alt="Foto Salida" width="70">
                                </td>

                                <td>
                                    {!! $item->mapa ??
                                        '<img src="https://www.oxigeno.bo/sites/default/files/styles/standar_640x480/public/field/image/con-esta-opcion-de-google-maps-podrias-saber-si-tu-pareja-es-infiel-imagen-captura-pantallamoda-042c1.jpg?itok=69oHI8-e" alt="100" width="100">' !!}
                                </td>




                                <td>
                                    <img src="{{ $item->foto_llegada ? Storage::url($item->foto_llegada) : 'img/error.png' }}"
                                        alt="Foto Llegada" width="70">
                                </td>

                                {{-- Botón Editar --}}
                                <td>
                                    <button type="button" class="btn btn-warning" data-bs-toggle="modal"
                                        data-bs-target="#modalEditar{{ $item->id }}">Editar</button>

                                    {{-- Modal Editar --}}
                                    <div class="modal fade" id="modalEditar{{ $item->id }}" tabindex="-1"
                                        aria-hidden="true">
                                        <div class="modal-dialog modal-lg modal-dialog-centered">
                                            <div class="modal-content">
                                                <form action="{{ route('destinos.update', $item->id) }}"
                                                    method="POST" enctype="multipart/form-data">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Editar Destino:
                                                            {{ $item->lugar_salida }} → {{ $item->lugar_llegada }}
                                                        </h5>
                                                        <button type="button" class="btn-close"
                                                            data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        {{-- Inputs --}}
                                                        <div class="row">
                                                            <div class="col-4">
                                                                <div class="mb-3">
                                                                    <label>Salida</label>
                                                                    <input type="text" name="lugar_salida"
                                                                        class="form-control"
                                                                        value="{{ $item->lugar_salida }}">
                                                                </div>
                                                            </div>
                                                            <div class="col-4">
                                                                <div class="mb-3">
                                                                    <label>Destino</label>
                                                                    <input type="text" name="lugar_llegada"
                                                                        class="form-control"
                                                                        value="{{ $item->lugar_llegada }}">
                                                                </div>
                                                            </div>
                                                            <div class="col-4">
                                                                <div class="mb-3">
                                                                    <label>Tiempo estimado</label>
                                                                    <input type="time" name="tiempoestimado"
                                                                        class="form-control"
                                                                        value="{{ $item->tiempoestimado }}">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-4">
                                                                <div class="mb-3">
                                                                    <label>Precio diurno</label>
                                                                    <input type="number" step="0.01"
                                                                        name="preciodiurno" class="form-control"
                                                                        value="{{ $item->preciodiurno }}">
                                                                </div>
                                                            </div>
                                                            <div class="col-4">
                                                                <div class="mb-3">
                                                                    <label>Precio nocturno</label>
                                                                    <input type="number" step="0.01"
                                                                        name="precionocturno" class="form-control"
                                                                        value="{{ $item->precionocturno }}">
                                                                </div>
                                                            </div>
                                                            <div class="col-4">
                                                                <div class="mb-3">
                                                                    <label>Precio delivery</label>
                                                                    <input type="number" step="0.01"
                                                                        name="preciodelivery" class="form-control"
                                                                        value="{{ $item->preciodelivery }}">
                                                                </div>
                                                            </div>
                                                        </div>



                                                        {{-- Galería --}}
                                                        <div class="row">
                                                            <div class="col-4">
                                                                <div class="mb-3">
                                                                    <label>Foto salida</label>
                                                                    <input type="file" name="foto_salida"
                                                                        class="form-control"
                                                                        onchange="previewImage(event, 'fotoSalida{{ $item->id }}')">
                                                                </div>
                                                                <img id="fotoSalida{{ $item->id }}"
                                                                    src="{{ Storage::url($item->foto_salida) ?: 'img/error.png' }}"
                                                                    alt="Preview" width="100" class="mt-2">
                                                            </div>
                                                            <div class="col-4">
                                                                <div class="mb-3">
                                                                    <label>Foto llegada</label>
                                                                    <input type="file" name="foto_llegada"
                                                                        class="form-control"
                                                                        onchange="previewImage(event, 'fotoLlegada{{ $item->id }}')">
                                                                </div>
                                                                <img id="fotoLlegada{{ $item->id }}"
                                                                    src="{{ Storage::url($item->foto_llegada) ?: 'img/error.png' }}"
                                                                    alt="Preview" width="100" class="mt-2">

                                                            </div>
                                                            <div class="col-4">
                                                                <div class="mb-3">
                                                                    <label>Mapa</label>
                                                                    <input class="form-control" type="text"
                                                                        placeholder="Ingrese la URL"
                                                                        value="{{ $item->mapa }}" name="mapa">
                                                                </div>

                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Cerrar</button>
                                                        <button type="submit" class="btn btn-primary">Guardar
                                                            cambios</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                {{-- Botón Eliminar --}}
                                <td>
                                    <form action="{{ route('destinos.destroy', $item->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger"
                                            onclick="return confirm('¿Estás seguro de eliminar este destino?')">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>

    <script src="Backend/assets/js/bootstrap.bundle.min.js"></script>
    <!--plugins-->
    <script src="Backend/assets/js/jquery.min.js"></script>
    <script src="Backend/assets/plugins/simplebar/js/simplebar.min.js"></script>
    <script src="Backend/assets/plugins/metismenu/js/metisMenu.min.js"></script>
    <script src="Backend/assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
    <script src="Backend/assets/plugins/datatable/js/jquery.dataTables.min.js"></script>
    <script src="Backend/assets/plugins/datatable/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#example').DataTable();
        });
    </script>
    <script>
        function previewImage(event, id) {
            const reader = new FileReader();
            reader.onload = function() {
                const output = document.getElementById(id);
                output.src = reader.result;
            }
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>


    <!--app JS-->
    <script src="Backend/assets/js/app.js"></script>
</x-layouts.app>
