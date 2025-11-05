@extends('index')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Formulario de Ingreso</h1>
    <p class="mb-4">En esta sección podrás ingresar rutas a la base de datos. Todos los campos deben estar llenos, y es responsabilidad del usuario ingresar la información correctamente.</p>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Formulario</h6>
        </div>
        <div class="card-body">

            <form id="rutaForm" method="post">
                @csrf

                <div class="form-group">
                    <label for="Imagen">Selecciona una imagen</label>
                    <input type="file" name="Imagen" class="form-control-file" required>
                </div>
                <div class="form-group">
                    <label for="Nombre">Ingresa el nombre</label>
                    <input type="text" name="Nombre" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="Contacto">Ingresa el contacto</label>
                    <input type="text" name="Contacto" class="form-control" required>
                </div>

                <button type="button" class="btn btn-primary" id="submitForm">Subir Ruta</button>
            </form>
        </div>
    </div>
</div>
<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Rutas Ingresadas</h1>
    <p class="mb-4">Lista de rutas.</p>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Rutas</h6>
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
                            <th>Ruta</th>
                            <th>Contacto</th>
                            <th>Nombre</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th>Ruta</th>
                            <th>Contacto</th>
                            <th>Nombre</th>
                            <th>Acciones</th>
                        </tr>
                    </tfoot>
                    <tbody id="rutas-table">
                        <!-- Aquí se llenarán las rutas con JavaScript -->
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
        var imagenInput = document.querySelector('input[name="Imagen"]');
        var contactoInput = document.querySelector('input[name="Contacto"]');
        var nombreInput = document.querySelector('input[name="Nombre"]');

        if (imagenInput.files.length === 0 || contactoInput.value.trim() === ''|| nombreInput.value.trim() === '') {
            alert('Por favor, complete todos los campos antes de enviar el formulario.');
            return;
        }

        var formData = new FormData(document.getElementById('rutaForm'));

        axios.post(`{{ secure_url('api/ruta/' . auth()->user()->cedula) }}`, formData)
            .then(function(response) {
                if (response.data.result) {
                    alert('Ruta subida con éxito');
                    document.getElementById('rutaForm').reset();
                    cargarRutas();
                }
            })
            .catch(function(error) {
                console.error(error);
                alert('Error al subir la ruta');
            });
    });
    agregarFuncionalidadBusqueda('searchInput', 'rutas-table');

    function cargarRutas() {
        axios.get(`{{ secure_url('api/rutas/' . auth()->user()->cedula) }}`)
            .then(function(response) {
                var rutas = response.data.result;
                var tableBody = document.getElementById('rutas-table');
                tableBody.innerHTML = '';

                rutas.forEach(function(ruta) {
                    var row = document.createElement('tr');

                    var imagenCell = document.createElement('td');
                    var imagenLink = document.createElement('a');
                    var imagen = document.createElement('img');
                    // Ajusta la ruta a la ubicación de tu imagen
                    imagenLink.href = 'storage/app/public/'+ ruta.Imagen;
                    imagenLink.target = '_blank';
                    imagen.src = 'storage/app/public/' + ruta.Imagen;
                    imagen.alt = 'Ruta Image';
                    imagen.width = 100;
                    imagenLink.appendChild(imagen);
                    imagenCell.appendChild(imagenLink);
                    row.appendChild(imagenCell);

                    var contactoCell = document.createElement('td');
                    contactoCell.textContent = ruta.Contacto;
                    row.appendChild(contactoCell);

                    var nombreCell = document.createElement('td');
                    nombreCell.textContent = ruta.Nombre;
                    row.appendChild(nombreCell);

                    var accionesCell = document.createElement('td');
                    var eliminarButton = document.createElement('button');
                    eliminarButton.className = 'btn btn-danger btn-sm';
                    eliminarButton.textContent = 'Eliminar';
                    eliminarButton.addEventListener('click', function() {
                        eliminarRuta(ruta._id); // Cambia "_id" por "id" si usas "id" en lugar de "_id"
                    });
                    accionesCell.appendChild(eliminarButton);
                    row.appendChild(accionesCell);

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

    function eliminarRuta(id) {
        if (confirm('¿Estás seguro de que deseas eliminar esta ruta?')) {
            axios.delete(`{{ secure_url('api/ruta') }}/${id}/${userCedula}`)
                .then(function(response) {
                    if (response.data.message === 'Deleted') {
                        alert('Ruta eliminada con éxito');
                        cargarRutas();
                    }
                })
                .catch(function(error) {
                    console.error(error);
                    alert('Error al eliminar la ruta');
                });
        }
    }

    cargarRutas();
</script>
@endsection