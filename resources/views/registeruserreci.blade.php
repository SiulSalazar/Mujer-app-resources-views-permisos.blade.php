@extends('index')

@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-2 text-gray-800">Formulario de Ingreso</h1>
        <p class="mb-4">En esta sección podrás registrar ususarios institucionales para el app a la base de datos. Ten
            en cuenta que todos los campos deben estar llenos y deben cumplir con las validaciones correspondientes.</p>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Formulario</h6>
            </div>
            <div class="card-body">
                <form id="registroForm" method="post" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group">
                        <label for="CI">CI</label>
                        <input type="text" name="CI" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="Correo">Correo Electrónico</label>
                        <input type="email" name="Correo" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="Nombres">Nombres</label>
                        <input type="text" name="Nombres" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="Password">Contraseña</label>
                        <input type="password" name="Password" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="Tipo">Tipo</label>
                        <select name="Tipo" class="form-control" required>
                            <!-- Grandes Generadores -->
                            <option value="Grandes hoteles y resorts">Grandes hoteles y resorts</option>
                            <option value="Grandes centros comerciales">Grandes centros comerciales</option>
                            <option value="Grandes industrias manufactureras">Grandes industrias manufactureras</option>
                            <option value="Hospitales grandes">Hospitales grandes</option>
                            <option value="Grandes eventos públicos">Grandes eventos públicos</option>
                            <option value="Grandes restaurantes y cadenas de comida rápida">Grandes restaurantes y cadenas
                                de comida rápida</option>
                            <option value="Grandes instituciones educativas como universidades">Grandes instituciones
                                educativas como universidades</option>
                            <option value="Grandes complejos residenciales o condominios">Grandes complejos residenciales o
                                condominios</option>
                            <option value="Grandes construcciones o proyectos de infraestructura">Grandes construcciones o
                                proyectos de infraestructura</option>
                            <option value="Grandes eventos deportivos">Grandes eventos deportivos</option>

                            <!-- Medianos Generadores -->
                            <option value="Restaurantes y cafeterías de tamaño mediano">Restaurantes y cafeterías de tamaño
                                mediano</option>
                            <option value="Tiendas minoristas y supermercados de tamaño mediano">Tiendas minoristas y
                                supermercados de tamaño mediano</option>
                            <option value="Pequeñas industrias manufactureras">Pequeñas industrias manufactureras</option>
                            <option value="Clínicas y consultorios médicos medianos">Clínicas y consultorios médicos
                                medianos</option>
                            <option value="Eventos sociales como bodas o fiestas privadas">Eventos sociales como bodas o
                                fiestas privadas</option>
                            <option value="Escuelas y colegios">Escuelas y colegios</option>
                            <option value="Complejos residenciales de tamaño mediano">Complejos residenciales de tamaño
                                mediano</option>
                            <option value="Pequeñas instituciones gubernamentales o municipales">Pequeñas instituciones
                                gubernamentales o municipales</option>
                            <option value="Talleres mecánicos y de reparación de automóviles de tamaño mediano">Talleres
                                mecánicos y de reparación de automóviles de tamaño mediano</option>
                            <option value="Eventos culturales y artísticos de tamaño mediano">Eventos culturales y
                                artísticos de tamaño mediano</option>

                            <!-- Pequeños Generadores -->
                            <option value="Pequeñas cafeterías y panaderías">Pequeñas cafeterías y panaderías</option>
                            <option value="Tiendas de conveniencia y minimercados">Tiendas de conveniencia y minimercados
                            </option>
                            <option value="Taller de manualidades y arte">Taller de manualidades y arte</option>
                            <option value="Consultorios médicos y dentales pequeños">Consultorios médicos y dentales
                                pequeños</option>
                            <option value="Eventos familiares como cumpleaños o reuniones">Eventos familiares como
                                cumpleaños o reuniones</option>
                            <option value="Pequeñas oficinas y empresas locales">Pequeñas oficinas y empresas locales
                            </option>
                            <option value="Hogares individuales">Hogares individuales</option>
                            <option value="Pequeños talleres de carpintería y herrería">Pequeños talleres de carpintería y
                                herrería</option>
                            <option value="Salones de belleza y barberías pequeñas">Salones de belleza y barberías pequeñas
                            </option>
                            <option value="Eventos deportivos locales y torneos comunitarios">Eventos deportivos locales y
                                torneos comunitarios</option>

                            <!-- Generadores Especiales -->
                            <option value="Laboratorios de investigación científica">Laboratorios de investigación
                                científica</option>
                            <option value="Industrias de fabricación de productos electrónicos">Industrias de fabricación de
                                productos electrónicos</option>
                            <option value="Plantas de tratamiento de aguas residuales">Plantas de tratamiento de aguas
                                residuales</option>
                            <option value="Empresas de limpieza y saneamiento">Empresas de limpieza y saneamiento</option>
                            <option value="Instalaciones de almacenamiento y eliminación de desechos tóxicos y peligrosos">
                                Instalaciones de almacenamiento y eliminación de desechos tóxicos y peligrosos</option>
                            <option value="Laboratorios clínicos">Laboratorios clínicos</option>
                            <option value="Industrias de la construcción">Industrias de la construcción</option>
                            <option value="Granjas y ranchos">Granjas y ranchos</option>
                            <option value="Plantas de energía y centrales eléctricas">Plantas de energía y centrales
                                eléctricas</option>
                            <option value="Aeropuertos y puertos">Aeropuertos y puertos</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="Foto">Foto</label>
                        <input type="file" name="Foto" class="form-control-file">
                    </div>

                    <button type="submit" class="btn btn-primary" id="submitForm">Registrar</button>
                </form>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <h1 class="h3 mb-2 text-gray-800">Registros Ingresados</h1>
        <p class="mb-4">Lista de registros.</p>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Registros</h6>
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
                                <th>CI</th>
                                <th>Correo Electrónico</th>
                                <th>Nombres</th>
                                <th>Puntos</th>
                                <th>Foto</th>
                                <th>Estado</th>
                                <th>Tipo</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>CI</th>
                                <th>Correo Electrónico</th>
                                <th>Nombres</th>
                                <th>Puntos</th>
                                <th>Foto</th>
                                <th>Estado</th>
                                <th>Tipo</th>
                                <th>Acciones</th>
                            </tr>
                        </tfoot>
                        <tbody id="registros-table">
                            <!-- Aquí se llenarán los registros con JavaScript -->
                        </tbody>
                    </table>
                    <!-- Paginador -->
                    <div id="paginador" class="mt-4"></div>
                </div>
            </div>
        </div>
    </div>
    <script src="{{ secure_asset('public/js/axios.min.js') }}"></script>
    <script>
        let paginaActual = 1; // Página inicial
        var userCedula = '{{ auth()->user()->cedula }}';

        // Función para manejar el envío del formulario
        document.getElementById('submitForm').addEventListener('click', function(event) {
            event.preventDefault(); // Evitar el envío del formulario por defecto

            var formData = new FormData(document.getElementById('registroForm'));
            axios.post(`{{ secure_url('api/UserRCal/' . auth()->user()->cedula) }}`, formData)
                .then(function(response) {
                    if (response.data.CI) {
                        alert('Registro creado con éxito');
                        document.getElementById('registroForm').reset(); // Restablecer el formulario
                        cargarRegistros(); // Cargar registros después de crear
                    }
                })
                .catch(function(error) {
                    console.error('Error al crear el registro:', error);
                    if (error.response) {
                        alert('Error al crear el registro: ' + error.response.data.message);
                    } else {
                        alert('Error al procesar la solicitud: ' + error.message);
                    }
                });
        });

        // Función para cargar registros
        function cargarRegistros() {
            axios.get(`{{ secure_url('api/UserRCall/' . auth()->user()->cedula) }}?page=${paginaActual}`)
                .then(function(response) {
                    var registros = response.data.data.data; // Registros paginados
                    var totalPaginas = response.data.data.last_page; // Total de páginas
                    mostrarRegistros(registros);
                    crearPaginador(totalPaginas);
                })
                .catch(function(error) {
                    console.error(error);
                });
        }

        // Función para mostrar registros en la tabla
        function mostrarRegistros(registros) {
            var tableBody = document.getElementById('registros-table');
            tableBody.innerHTML = ''; // Limpiar la tabla antes de agregar datos

            registros.forEach(function(registro) {
                var row = document.createElement('tr');
                row.id = `registro-${registro._id}`; // Asigna un ID a la fila

                // Celdas de datos
                var ciCell = document.createElement('td');
                ciCell.textContent = registro.CI;
                row.appendChild(ciCell);

                var correoCell = document.createElement('td');
                correoCell.textContent = registro.Correo;
                row.appendChild(correoCell);

                var nombresCell = document.createElement('td');
                nombresCell.textContent = registro.Nombres;
                row.appendChild(nombresCell);

                var puntosCell = document.createElement('td');
                puntosCell.textContent = registro.Puntos;
                row.appendChild(puntosCell);

                var fotoCell = document.createElement('td');
                var fotoLink = document.createElement('a');
                var foto = document.createElement('img');
                fotoLink.href = 'storage/app/public/' + registro.Foto;
                fotoLink.target = '_blank';
                foto.src = 'storage/app/public/' + registro.Foto;
                foto.alt = 'Imagen de usuario';
                foto.width = 100;
                fotoLink.appendChild(foto);
                fotoCell.appendChild(fotoLink);
                row.appendChild(fotoCell);

                var estadoCell = document.createElement('td');
                estadoCell.textContent = registro.Estado;
                row.appendChild(estadoCell);

                var tipoCell = document.createElement('td');
                tipoCell.textContent = registro.Tipo;
                row.appendChild(tipoCell);

                var eliminarCell = document.createElement('td');
                var eliminarButton = document.createElement('button');
                eliminarButton.className = 'btn btn-danger btn-sm';
                eliminarButton.textContent = 'Eliminar';
                eliminarButton.addEventListener('click', function() {
                    eliminarRegistro(registro._id);
                });
                eliminarCell.appendChild(eliminarButton);
                row.appendChild(eliminarCell);

                tableBody.appendChild(row);
            });
        }

        // Función para crear el paginador
        function crearPaginador(totalPaginas) {
            var paginador = document.getElementById('paginador');
            paginador.innerHTML = ''; // Limpiar paginador

            for (let i = 1; i <= totalPaginas; i++) {
                let button = document.createElement('button');
                button.textContent = i;
                button.className = 'btn btn-secondary btn-sm m-1';
                if (i === paginaActual) {
                    button.classList.add('active');
                }
                button.addEventListener('click', function() {
                    paginaActual = i; // Actualiza la página actual
                    cargarRegistros(); // Carga los registros de la nueva página
                });
                paginador.appendChild(button);
            }
        }

        // Función para manejar la búsqueda
        function agregarFuncionalidadBusqueda(inputId, tableId) {
            const searchInput = document.getElementById(inputId);
            searchInput.addEventListener('input', function() {
                const filter = searchInput.value.toLowerCase();
                const table = document.getElementById(tableId);
                const rows = table.getElementsByTagName('tr');

                Array.from(rows).forEach(row => {
                    const cells = row.getElementsByTagName('td');
                    let found = false;
                    Array.from(cells).forEach(cell => {
                        if (cell.textContent.toLowerCase().includes(filter)) {
                            found = true;
                        }
                    });
                    row.style.display = found ? '' : 'none'; // Muestra u oculta la fila
                });
            });
        }
        // Llama a la función de búsqueda al cargar
        agregarFuncionalidadBusqueda('searchInput', 'registros-table');

        // Cargar registros inicialmente
        cargarRegistros();

        function eliminarRegistro(id) {
            if (confirm('¿Estás seguro de que deseas eliminar este registro?')) {
                axios.delete(`{{ secure_url('api/UserRC') }}/${id}/${userCedula}`)
                    .then(function(response) {
                        if (response.status === 200) {
                            alert('Registro eliminado con éxito');
                            actualizarTablaRegistros(); // Actualiza la tabla después de eliminar el registro
                        }
                    })
                    .catch(function(error) {
                        console.error(error);
                        alert('Error al eliminar el registro');
                    });
            }
        }
    </script>
@endsection
