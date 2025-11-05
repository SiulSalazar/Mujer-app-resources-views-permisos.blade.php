@extends('index')

@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-2 text-gray-800">Formulario de Ingreso</h1>
        <p class="mb-4">En esta sección podrás ingresar eventos de arte reciclaje. Asegúrate de completar todos los campos
            correctamente.</p>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Formulario</h6>
            </div>
            <div class="card-body">
                <form id="eventoForm" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="Imagen">Selecciona una imagen</label>
                        <input type="file" name="Imagen" class="form-control-file" required>
                    </div>

                    <div class="form-group">
                        <label for="FechaEvento">Selecciona la fecha del evento</label>
                        <input type="date" name="FechaEvento" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="Tipo">Tipo de evento</label>
                        <select name="Tipo" class="form-control" required>
                            <option value="">Seleccione una opción</option>
                            <option value="Noticias">Noticias</option>
                            <option value="Proyecto_Steam">Proyecto Steam</option>
                            <option value="Recoleccion">Recoleccion</option>
                            <option value="Voluminosos">Interfaz de Voluminosos</option>
                            <option value="Reciclables">Interfaz de Reciclables </option>
                        </select>
                    </div>

                    <button type="button" class="btn btn-primary" id="submitForm">Subir Evento</button>
                </form>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <h1 class="h3 mb-2 text-gray-800">Eventos de Arte Reciclaje</h1>
        <p class="mb-4">Lista de eventos de arte reciclaje.</p>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Eventos</h6>
            </div>
            <div class="card-body">
                <!-- Agregar barra de búsqueda -->
                <div class="row mb-3">
                    <div class="col-lg-6">
                        <input type="text" class="form-control" id="searchInput" placeholder="Buscar en la tabla...">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Imagen</th>
                                <th>Fecha del Evento</th>
                                <th>Tipo</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>Imagen</th>
                                <th>Fecha del Evento</th>
                                <th>Tipo</th>
                                <th>Acciones</th>
                            </tr>
                        </tfoot>
                        <tbody id="eventos-table">
                            <!-- Aquí se llenarán los eventos con JavaScript -->
                        </tbody>
                    </table>
                    <!-- Paginador -->
                <div id="pagination" class="mt-4"></div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ secure_asset('public/js/axios.min.js') }}"></script>
    <script>
       
        agregarFuncionalidadBusqueda('searchInput', 'eventos-table');
        let paginaActual = 1; // Página inicial
        const userCedula = '{{ auth()->user()->cedula }}';

        document.getElementById('submitForm').addEventListener('click', function() {
            var formData = new FormData(document.getElementById('eventoForm'));
            axios.post(`{{ secure_url('/api/artes-reciclaje/' . auth()->user()->cedula) }}`, formData)
                .then(function(response) {
                    if (response.data.result) {
                        alert('Evento de arte reciclaje subido con éxito');
                        document.getElementById('eventoForm').reset();
                        cargarEventos();
                    }
                })
                .catch(function(error) {
                    console.error(error);
                    alert('Error al subir el evento de arte reciclaje');
                });
        });

        function cargarEventos() {
            axios.get(`{{ secure_url('/api/artes-reciclaje/' . auth()->user()->cedula) }}?page=${paginaActual}`)
                .then(function(response) {
                    var eventos = response.data.result.data; // Eventos paginados
                    var totalPaginas = response.data.result.last_page; // Total de páginas
                    mostrarEventos(eventos);
                    crearPaginador(totalPaginas);
                })
                .catch(function(error) {
                    console.error(error);
                });
        }

        function mostrarEventos(eventos) {
            var tableBody = document.getElementById('eventos-table');
            tableBody.innerHTML = ''; // Limpiar la tabla antes de agregar datos

            eventos.forEach(function(evento) {
                var row = document.createElement('tr');
                
                // Celda de imagen
                var imagenCell = document.createElement('td');
                var imagenLink = document.createElement('a');
                var imagen = document.createElement('img');
                imagenLink.href = `{{ secure_url('/storage/app/public') }}/${evento.Imagen}`;
                imagenLink.target = '_blank';
                imagen.src = `{{ secure_url('/storage/app/public') }}/${evento.Imagen}`;
                imagen.alt = 'Imagen de Evento de Arte Reciclaje';
                imagen.width = 100;
                imagenLink.appendChild(imagen);
                imagenCell.appendChild(imagenLink);
                row.appendChild(imagenCell);

                // Celda de fecha del evento
                var fechaEventoCell = document.createElement('td');
                fechaEventoCell.textContent = evento.FechaEvento;
                row.appendChild(fechaEventoCell);

                // Celda de tipo de evento
                var tipoCell = document.createElement('td');
                tipoCell.textContent = evento.Tipo;
                row.appendChild(tipoCell);

                // Celda de acciones (Eliminar)
                var accionesCell = document.createElement('td');
                var eliminarButton = document.createElement('button');
                eliminarButton.className = 'btn btn-danger btn-sm';
                eliminarButton.textContent = 'Eliminar';
                eliminarButton.addEventListener('click', function() {
                    eliminarEvento(evento._id);
                });
                accionesCell.appendChild(eliminarButton);
                row.appendChild(accionesCell);

                tableBody.appendChild(row);
            });
        }

        function crearPaginador(totalPaginas) {
            var paginationDiv = document.getElementById('pagination');
            paginationDiv.innerHTML = ''; // Limpiar el paginador

            for (var i = 1; i <= totalPaginas; i++) {
                var button = document.createElement('button');
                button.textContent = i;
                button.className = 'btn btn-secondary btn-sm m-1';
                if (i === paginaActual) {
                    button.classList.add('active');
                }
                button.addEventListener('click', function() {
                    paginaActual = parseInt(this.textContent);
                    cargarEventos();
                });
                paginationDiv.appendChild(button);
            }
        }

        function eliminarEvento(id) {
            if (confirm('¿Estás seguro de que deseas eliminar este evento de arte reciclaje?')) {
                axios.delete(`{{ secure_url('/api/artes-reciclaje') }}/${id}/${userCedula}`)
                    .then(function(response) {
                        if (response.data.message === 'Arte reciclaje eliminado correctamente') {
                            alert('Evento de arte reciclaje eliminado con éxito');
                            cargarEventos();
                        }
                    })
                    .catch(function(error) {
                        console.error(error);
                        alert('Error al eliminar el evento de arte reciclaje');
                    });
            }
        }
        function agregarFuncionalidadBusqueda(inputId, tableId) {
            var searchInput = document.getElementById(inputId);
            searchInput.addEventListener('keyup', function() {
                var filter = searchInput.value.toUpperCase();
                var table = document.getElementById(tableId);
                var rows = table.getElementsByTagName('tr');

                for (var i = 0; i < rows.length; i++) {
                    var cells = rows[i].getElementsByTagName('td');
                    var rowMatches = false;

                    for (var j = 0; j < cells.length; j++) {
                        var txtValue = cells[j].textContent || cells[j].innerText;

                        if (txtValue.toUpperCase().indexOf(filter) > -1) {
                            rowMatches = true;
                            break; // Si al menos una celda coincide, no es necesario verificar las demás
                        }
                    }

                    if (rowMatches) {
                        rows[i].style.display = '';
                    } else {
                        rows[i].style.display = 'none';
                    }
                }
            });
        }
    
        cargarEventos();
    </script>
    
@endsection
