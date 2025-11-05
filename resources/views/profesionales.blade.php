@extends('index')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Formulario de Ingreso</h1>
    <p class="mb-4">En esta sección podrás ingresar profesionales a la base de datos. Asegúrate de llenar todos los campos obligatorios y ten en cuenta que es responsabilidad del usuario ingresar la información correctamente.</p>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Formulario</h6>
        </div>
        <div class="card-body">
            <form id="profesionalForm" method="post" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label for="Nombre">Nombre del profesional</label>
                    <input type="text" name="Nombre" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="Profesion">Profesion</label>
                    <select name="Profesion" class="form-control">
                        <option value="Psicologia">Psicologia</option>
                        <option value="Obstetricia">Obstetricia</option>
                        <option value="Abogacia">Abogacia</option>
                        <option value="Ginecologia">Ginecologia</option>
                        
                        <!-- Agrega más opciones según sea necesario -->
                    </select>
                </div>

                <div class="form-group">
                    <label for="Geolocalizacion">Geolocalización</label>
                    <input type="text" name="Geolocalizacion" class="form-control">
                </div>

                <div class="form-group">
                    <label for="Whatssap">Número de WhatsApp</label>
                    <input type="text" name="Whatssap" class="form-control">
                </div>

                <div class="form-group">
                    <label for="Correo">Correo Electrónico</label>
                    <input type="email" name="Correo" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="Imagen">Imagen</label>
                    <input type="file" name="Imagen" class="form-control-file">
                </div>

                <button type="button" class="btn btn-primary" id="submitForm">Subir Profesional</button>
            </form>
        </div>
    </div>
</div>

<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Profesionales Ingresados</h1>
    <p class="mb-4">Lista de profesionales.</p>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Profesionales</h6>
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
                            <th>Profesion</th>
                            <th>Geolocalización</th>
                            <th>WhatsApp</th>
                            <th>Correo</th>
                            <th>Imagen</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th>Nombre</th>
                            <th>Profesion</th>
                            <th>Geolocalización</th>
                            <th>WhatsApp</th>
                            <th>Correo</th>
                            <th>Imagen</th>
                            <th>Acciones</th>
                        </tr>
                    </tfoot>
                    <tbody id="profesionales-table">
                        <!-- Aquí se llenarán los profesionales con JavaScript -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="{{ secure_asset('public/js/axios.min.js') }}"></script>
<script>
    var userCedula = '{{ auth()->user()->cedula }}';
    document.getElementById('submitForm').addEventListener('click', function() {
        var nombreInput = document.querySelector('input[name="Nombre"]');
        var geolocalizacionInput = document.querySelector('input[name="Geolocalizacion"]');
        var whatssapInput = document.querySelector('input[name="Whatssap"]');
        var correoInput = document.querySelector('input[name="Correo"]');

        // Verifica si los campos obligatorios están llenos
        if (nombreInput.value.trim() === '' || correoInput.value.trim() === '') {
            alert('Por favor, complete todos los campos obligatorios antes de enviar el formulario.');
            return; // Detiene el proceso si los campos obligatorios no están llenos
        }

        var formData = new FormData(document.getElementById('profesionalForm'));

        axios.post(`{{ secure_url('api/profesional/' . auth()->user()->cedula) }}`, formData)
            .then(function(response) {
                if (response.data.result) {
                    alert('Profesional subido con éxito');
                    document.getElementById('profesionalForm').reset();
                    actualizarTablaProfesionales();
                }
            })
            .catch(function(error) {
                console.error(error);
                alert('Error al subir el profesional');
            });
    });
    agregarFuncionalidadBusqueda('searchInput', 'profesionales-table');
    function actualizarTablaProfesionales() {
        axios.get(`{{ secure_url('api/profesionales/' . auth()->user()->cedula) }}`)
            .then(function(response) {
                var profesionales = response.data.result;
                var tableBody = document.getElementById('profesionales-table');
                tableBody.innerHTML = ''; // Limpia el contenido actual de la tabla

                profesionales.forEach(function(profesional) {
                    var row = document.createElement('tr');
                    row.id = `profesional-${profesional.id}`; // Asigna un ID a la fila

                    var nombreCell = document.createElement('td');
                    nombreCell.textContent = profesional.Nombre;
                    row.appendChild(nombreCell);
                    var profesionCell = document.createElement('td');
                    profesionCell.textContent = profesional.Profesion;
                    row.appendChild(profesionCell);

                    var geolocalizacionCell = document.createElement('td');
                    geolocalizacionCell.textContent = profesional.Geolocalizacion;
                    row.appendChild(geolocalizacionCell);

                    var whatssapCell = document.createElement('td');
                    whatssapCell.textContent = profesional.Whatsapp;
                    row.appendChild(whatssapCell);

                    var correoCell = document.createElement('td');
                    correoCell.textContent = profesional.Correo;
                    row.appendChild(correoCell);

                    var imagenCell = document.createElement('td');
                    if (profesional.Imagen) {
                        var imagenLink = document.createElement('a');
                        imagenLink.href = `storage/app/public/${profesional.Imagen}`;
                        imagenLink.target = '_blank'; // Abre en una nueva pestaña
                        var imagen = document.createElement('img');
                        imagen.src = `storage/app/public/${profesional.Imagen}`;
                        imagen.alt = 'Imagen del profesional';
                        imagen.width = 100;
                        imagenLink.appendChild(imagen);
                        imagenCell.appendChild(imagenLink);
                    }
                    row.appendChild(imagenCell);

                    var eliminarCell = document.createElement('td');
                    var eliminarButton = document.createElement('button');
                    eliminarButton.className = 'btn btn-danger btn-sm';
                    eliminarButton.textContent = 'Eliminar';
                    eliminarButton.addEventListener('click', function() {
                        eliminarProfesional(profesional._id);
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

    function eliminarProfesional(id) {
        if (confirm('¿Estás seguro de que deseas eliminar este profesional?')) {
            axios.delete(`{{ secure_url('api/profesional') }}/${id}/${userCedula}`)
                .then(function(response) {
                    if (response.data.message === "Deleted") {
                        alert('Profesional eliminado con éxito');
                        actualizarTablaProfesionales(); // Actualiza la tabla después de eliminar el profesional
                    }
                })
                .catch(function(error) {
                    console.error(error);
                    alert('Error al eliminar el profesional');
                });
        }
    }

    // Llama a esta función al cargar la página para llenar la tabla inicialmente
    actualizarTablaProfesionales();
</script>
@endsection