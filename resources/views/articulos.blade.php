@extends('index')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Formulario de Ingreso</h1>
    <p class="mb-4">En esta seccion podras ingresar normativas a la base de datos, ten en cuenta que todos los campos deben estar llenos y es completa responsabilidad del usuario que ingrese la informacion.</p>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Formulario</h6>
        </div>
        <div class="card-body">

            <form id="articuloForm" method="post">
                @csrf

                <div class="form-group">
                    <label for="Articulo">Ingresa el nombre de la normativa</label>
                    <input type="text" name="Articulo" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="Descripcion">Ingresa el enlace de descarga perteneciente a la normativa que ingresaste arriba</label>
                    <textarea name="Descripcion" class="form-control" required></textarea>
                </div>

                <button type="button" class="btn btn-primary" id="submitForm">Subir Normativa</button>
            </form>
        </div>
    </div>
</div>




<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Normativas Ingresados</h1>
    <p class="mb-4">Lista de Normativas.</p>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Normativas</h6>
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
                            <th>Enlace</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th>Nombre</th>
                            <th>Enlace</th>
                            <th>Acciones</th>
                        </tr>
                    </tfoot>
                    <tbody id="articulos-table">
                        <!-- Aquí se llenarán las articulos con JavaScript -->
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
        var articuloInput = document.querySelector('input[name="Articulo"]');
        var descripcionInput = document.querySelector('textarea[name="Descripcion"]');

        // Verifica si los campos están llenos
        if (articuloInput.value.trim() === '' || descripcionInput.value.trim() === '') {
            alert('Por favor, complete todos los campos antes de enviar el formulario.');
            return; // Detiene el proceso si los campos no están llenos
        }

        var formData = new FormData(document.getElementById('articuloForm'));

        axios.post(`{{ secure_url('/api/articulo/' . auth()->user()->cedula) }}`, formData)
            .then(function(response) {
                if (response.data.result) {
                    alert('Artículo subido con éxito');
                    document.getElementById('articuloForm').reset();
                    actualizarTablaArticulos();
                }
            })
            .catch(function(error) {
                console.error(error);
                alert('Error al subir el artículo');
            });
    });

    function actualizarTablaArticulos() {
        axios.get(`{{ secure_url('/api/articulos/' . auth()->user()->cedula) }}`)
            .then(function(response) {
                var articulos = response.data.result;
                var tableBody = document.getElementById('articulos-table');
                tableBody.innerHTML = ''; // Limpia el contenido actual de la tabla

                articulos.forEach(function(articulo) {
                    var row = document.createElement('tr');
                    row.id = `articulo-${articulo._id}`; // Asigna un ID a la fila

                    var idCell = document.createElement('td');
                    idCell.textContent = articulo.Articulo;
                    row.appendChild(idCell);

                    var nombreCell = document.createElement('td');
                    nombreCell.textContent = articulo.Descripcion;
                    row.appendChild(nombreCell);

                    var eliminarCell = document.createElement('td');
                    var eliminarButton = document.createElement('button');
                    eliminarButton.className = 'btn btn-danger btn-sm';
                    eliminarButton.textContent = 'Eliminar';
                    eliminarButton.addEventListener('click', function() {
                        eliminarArticulo(articulo._id);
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

    agregarFuncionalidadBusqueda('searchInput', 'articulos-table');

    function eliminarArticulo(id) {
        if (confirm('¿Estás seguro de que deseas eliminar este artículo?')) {
            axios.delete(`{{ secure_url('/api/articulo') }}/${id}/${userCedula}`)
                .then(function(response) {
                    if (response.data.message === "Deleted") {
                        alert('Artículo eliminado con éxito');
                        actualizarTablaArticulos(); // Actualiza la tabla después de eliminar el artículo
                    }
                })
                .catch(function(error) {
                    console.error(error);
                    alert('Error al eliminar el artículo');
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

    // Llama a esta función al cargar la página para llenar la tabla inicialmente
    actualizarTablaArticulos();
</script>

@endsection