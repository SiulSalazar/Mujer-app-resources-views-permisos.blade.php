@extends('index')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Formulario de Ingreso</h1>
    <p class="mb-4">En esta sección podrás ingresar créditos a la base de datos. Todos los campos deben estar llenos y es responsabilidad del usuario ingresar la información correctamente.</p>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Formulario</h6>
        </div>
        <div class="card-body">

            <form id="creditoForm" method="post">
                @csrf

                <div class="form-group">
                    <label for="Institucion">Ingresa la institución</label>
                    <input type="text" name="institucion" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="Nombre">Ingresa el nombre</label>
                    <input type="text" name="nombre" class="form-control" required>
                </div>

                <button type="button" class="btn btn-primary" id="submitForm">Subir Crédito</button>
            </form>
        </div>
    </div>
</div>

<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Créditos Ingresados</h1>
    <p class="mb-4">Lista de créditos.</p>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Créditos</h6>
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
                            <th>Institución</th>
                            <th>Nombre</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th>Institución</th>
                            <th>Nombre</th>
                            <th>Acciones</th>
                        </tr>
                    </tfoot>
                    <tbody id="creditos-table">
                        <!-- Aquí se llenarán los créditos con JavaScript -->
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
        var institucionInput = document.querySelector('input[name="institucion"]');
        var nombreInput = document.querySelector('input[name="nombre"]');

        // Verifica si los campos están llenos
        if (institucionInput.value.trim() === '' || nombreInput.value.trim() === '') {
            alert('Por favor, complete todos los campos antes de enviar el formulario.');
            return; // Detiene el proceso si los campos no están llenos
        }

        var formData = new FormData(document.getElementById('creditoForm'));

        axios.post(`{{ secure_url('/api/credito/' . auth()->user()->cedula) }}`, formData)
            .then(function(response) {
                if (response.data.result) {
                    alert('Crédito subido con éxito');
                    document.getElementById('creditoForm').reset();
                    actualizarTablaCreditos();
                }
            })
            .catch(function(error) {
                console.error(error);
                alert('Error al subir el crédito');
            });
    });
    agregarFuncionalidadBusqueda('searchInput', 'creditos-table');
    function actualizarTablaCreditos() {

        axios.get(`{{ secure_url('/api/creditos/' . auth()->user()->cedula) }}`)
            .then(function(response) {
                var creditos = response.data.result;
                var tableBody = document.getElementById('creditos-table');
                tableBody.innerHTML = '';

                creditos.forEach(function(credito) {
                    var row = document.createElement('tr');
                    row.id = `credito-${credito.id}`;

                    var institucionCell = document.createElement('td');
                    institucionCell.textContent = credito.institucion;
                    row.appendChild(institucionCell);

                    var nombreCell = document.createElement('td');
                    nombreCell.textContent = credito.nombre;
                    row.appendChild(nombreCell);

                    var eliminarCell = document.createElement('td');
                    var eliminarButton = document.createElement('button');
                    eliminarButton.className = 'btn btn-danger btn-sm';
                    eliminarButton.textContent = 'Eliminar';
                    eliminarButton.addEventListener('click', function() {
                        eliminarCredito(credito._id);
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

    function eliminarCredito(id) {
        if (confirm('¿Estás seguro de que deseas eliminar este crédito?')) {

            axios.delete(`{{ secure_url('/api/credito') }}/${id}/${userCedula}`)
                .then(function(response) {
                    if (response.data.message === "Deleted") {
                        alert('Crédito eliminado con éxito');
                        actualizarTablaCreditos();
                    }
                })
                .catch(function(error) {
                    console.error(error);
                    alert('Error al eliminar el crédito');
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
    actualizarTablaCreditos();
</script>
@endsection