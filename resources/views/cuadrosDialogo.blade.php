@extends('index')

@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-2 text-gray-800">Formulario de Ingreso</h1>
        <p class="mb-4">En esta sección podrás ingresar los mensajes que deseen mostrar en cada interfaz del app a la base de datos. Ten
            en cuenta que todos los campos deben estar llenos y deben cumplir con las validaciones correspondientes.</p>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Formulario</h6>
            </div>
            <div class="card-body">
                <form id="registroForm" method="post">
                    @csrf

                    <div class="form-group">
                        <label for="Nombre">Nombre</label>
                        <input type="text" name="Nombre" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="Descripcion">Descripción</label>
                        <input type="text" name="Descripcion" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="Interfaz">Interfaz</label>
                        <input type="text" name="Interfaz" class="form-control" required>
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
                                <th>Nombre</th>
                                <th>Descripción</th>
                                <th>Interfaz</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>Nombre</th>
                                <th>Descripción</th>
                                <th>Interfaz</th>
                                <th>Acciones</th>
                            </tr>
                        </tfoot>
                        <tbody id="registros-table">
                            <!-- Aquí se llenarán los registros con JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="{{ secure_asset('public/js/axios.min.js') }}"></script>
    <script>
        var userCedula = '{{ auth()->user()->cedula }}';
        document.getElementById('registroForm').addEventListener('submit', function(event) {
            event.preventDefault(); // Previene la sumisión predeterminada del formulario

            var nombreInput = document.querySelector('input[name="Nombre"]');
            var descripcionInput = document.querySelector('input[name="Descripcion"]');
            var interfazInput = document.querySelector('input[name="Interfaz"]');

            // Verifica si los campos están llenos
            if (nombreInput.value.trim() === '' || descripcionInput.value.trim() === '' || interfazInput.value.trim() === '') {
                alert('Por favor, complete todos los campos antes de enviar el formulario.');
                return;
            }

            var formData = new FormData();
            formData.append('Nombre', nombreInput.value.trim());
            formData.append('Descripcion', descripcionInput.value.trim());
            formData.append('Interfaz', interfazInput.value.trim());

            axios.post(`{{ secure_url('api/cuadros-dialogo/' . auth()->user()->cedula) }}`, formData)
                .then(function(response) {
                    if (response.status === 201) {
                        alert('Registro creado con éxito');
                        document.getElementById('registroForm').reset();
                        actualizarTablaRegistros();
                    }
                })
                .catch(function(error) {
                    console.error(error);
                    alert('Error al crear el registro');
                });
        });

        function actualizarTablaRegistros() {
            axios.get(`{{ secure_url('api/cuadros-dialogo/' . auth()->user()->cedula) }}`)
                .then(function(response) {
                    var registros = response.data;
                    var tableBody = document.getElementById('registros-table');
                    tableBody.innerHTML = ''; // Limpia el contenido actual de la tabla

                    registros.forEach(function(registro) {
                        var row = document.createElement('tr');
                        row.id = `registro-${registro.id}`; // Asigna un ID a la fila

                        var nombreCell = document.createElement('td');
                        nombreCell.textContent = registro.Nombre;
                        row.appendChild(nombreCell);

                        var descripcionCell = document.createElement('td');
                        descripcionCell.textContent = registro.Descripcion;
                        row.appendChild(descripcionCell);

                        var interfazCell = document.createElement('td');
                        interfazCell.textContent = registro.Interfaz;
                        row.appendChild(interfazCell);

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
                })
                .catch(function(error) {
                    console.error(error);
                });
        }

        function eliminarRegistro(id) {
            if (confirm('¿Estás seguro de que deseas eliminar este registro?')) {
                axios.delete(`{{ secure_url('api/cuadros-dialogo')}}/${id}/${userCedula}`)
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

        // Agregar funcionalidad de búsqueda
        var searchInput = document.getElementById('searchInput');
        searchInput.addEventListener('keyup', function() {
            var filter = searchInput.value.toUpperCase();
            var table = document.getElementById('dataTable');
            var rows = table.getElementsByTagName('tr');

            for (var i = 0; i < rows.length; i++) {
                var nombreCol = rows[i].getElementsByTagName('td')[0];
                var descripcionCol = rows[i].getElementsByTagName('td')[1];
                var interfazCol = rows[i].getElementsByTagName('td')[2];

                if (nombreCol || descripcionCol || interfazCol) {
                    var txtValueNombre = nombreCol.textContent || nombreCol.innerText;
                    var txtValueDescripcion = descripcionCol.textContent || descripcionCol.innerText;
                    var txtValueInterfaz = interfazCol.textContent || interfazCol.innerText;

                    if (txtValueNombre.toUpperCase().indexOf(filter) > -1 || txtValueDescripcion.toUpperCase().indexOf(filter) > -1 || txtValueInterfaz.toUpperCase().indexOf(filter) > -1) {
                        rows[i].style.display = '';
                    } else {
                        rows[i].style.display = 'none';
                    }
                }
            }
        });

        // Llama a esta función al cargar la página para llenar la tabla inicialmente
        actualizarTablaRegistros();
    </script>
@endsection