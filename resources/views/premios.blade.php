@extends('index')

@section('content')

<!-- Modal para Editar Premio -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">Editar Premio</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editForm">
                    @csrf
                    <input type="hidden" id="edit-id">
                    <div class="form-group">
                        <label for="edit-nombre">Nombre</label>
                        <input type="text" class="form-control" id="edit-nombre" name="edit-nombre" required>
                    </div>
                    <div class="form-group">
                        <label for="edit-descripcion">Descripción</label>
                        <input type="text" class="form-control" id="edit-descripcion" name="edit-descripcion">
                    </div>
                    <div class="form-group">
                        <label for="edit-puntos">Puntos</label>
                        <input type="number" class="form-control" id="edit-puntos" name="edit-puntos" required>
                    </div>
                    <div class="form-group">
                        <label for="edit-cant">Cantidad</label>
                        <input type="number" class="form-control" id="edit-cant" name="edit-cant" required>
                    </div>
                    <div class="form-group">
                        <label for="edit-categoria">Categoría</label>
                        <select class="form-control" id="edit-categoria" name="edit-categoria" required>
                            <option value="">Selecciona una categoría</option>
                            <option value="Pequeños generadores">Pequeños generadores</option>
                            <option value="Medianos generadores">Medianos generadores</option>
                            <option value="Grandes generadores">Grandes generadores</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary" id="saveChanges">Guardar Cambios</button>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Formulario de Ingreso de Premios</h1>
    <p class="mb-4">En esta sección podrás ingresar premios a la base de datos. Todos los campos deben estar llenos y es responsabilidad del usuario ingresar la información correctamente.</p>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Formulario</h6>
        </div>
        <div class="card-body">

            <form id="premioForm" method="post">
                @csrf

                <div class="form-group">
                    <label for="nombre">Nombre del premio</label>
                    <input type="text" name="nombre" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="descripcion">Descripción</label>
                    <input type="text" name="descripcion" class="form-control">
                </div>

                <div class="form-group">
                    <label for="puntos">Puntos</label>
                    <input type="number" name="puntos" class="form-control" required step="1">
                </div>

                <div class="form-group">
                    <label for="cant">Cantidad</label>
                    <input type="number" name="cant" class="form-control" required step="1">
                </div>

                <div class="form-group">
                    <label for="categoria">Categoría</label>
                    <select name="categoria" class="form-control" required>
                        <option value="">Selecciona una categoría</option>
                        <option value="Pequeños generadores">Pequeños generadores</option>
                        <option value="Medianos generadores">Medianos generadores</option>
                        <option value="Grandes generadores">Grandes generadores</option>
                    </select>
                </div>

                <button type="button" class="btn btn-primary" id="submitForm">Agregar Premio</button>
            </form>
        </div>
    </div>
</div>

<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Premios Ingresados</h1>
    <p class="mb-4">Lista de premios.</p>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Premios</h6>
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
                            <th>Puntos</th>
                            <th>Cantidad</th>
                            <th>Categoría</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th>Puntos</th>
                            <th>Cantidad</th>
                            <th>Categoría</th>
                            <th>Acciones</th>
                        </tr>
                    </tfoot>
                    <tbody id="premios-table">
                        <!-- Aquí se llenarán los premios con JavaScript -->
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
        var nombreInput = document.querySelector('input[name="nombre"]');
        var descriptInput = document.querySelector('input[name="descripcion"]');
        var puntosInput = document.querySelector('input[name="puntos"]');
        var cantInput = document.querySelector('input[name="cant"]');
        var categoriaInput = document.querySelector('select[name="categoria"]');

        // Verifica si los campos están llenos
        if (nombreInput.value.trim() === '' || puntosInput.value.trim() === '' || cantInput.value.trim() === '' || categoriaInput.value.trim() === '' || descriptInput.value.trim() === '') {
            alert('Por favor, complete todos los campos antes de enviar el formulario.');
            return; // Detiene el proceso si los campos no están llenos
        }

        var formData = new FormData(document.getElementById('premioForm'));

        axios.post(`{{ secure_url('api/primel/' . auth()->user()->cedula) }}`, formData)
            .then(function(response) {
                if (response.data) {
                    alert('Premio agregado con éxito');
                    document.getElementById('premioForm').reset();
                    actualizarTablaPremios();
                }
            })
            .catch(function(error) {
                console.error(error);
                alert('Error al agregar el premio');
            });
    });

    agregarFuncionalidadBusqueda('searchInput', 'premios-table');

    function actualizarTablaPremios() {
        axios.get('{{ secure_url('api/prime') }}/' + userCedula)
            .then(function(response) {
                var premios = response.data;
                var tableBody = document.getElementById('premios-table');
                tableBody.innerHTML = '';

                premios.forEach(function(premio) {
                    var row = document.createElement('tr');
                    row.id = `premio-${premio.id}`;

                    var nombreCell = document.createElement('td');
                    nombreCell.textContent = premio.nombre;
                    row.appendChild(nombreCell);

                    var descripcionCell = document.createElement('td');
                    descripcionCell.textContent = premio.descripcion;
                    row.appendChild(descripcionCell);

                    var puntosCell = document.createElement('td');
                    puntosCell.textContent = premio.puntos;
                    row.appendChild(puntosCell);

                    var cantCell = document.createElement('td');
                    cantCell.textContent = premio.cant;
                    row.appendChild(cantCell);

                    var categoriaCell = document.createElement('td');
                    categoriaCell.textContent = premio.categoria;
                    row.appendChild(categoriaCell);

                    var accionesCell = document.createElement('td');
                    
                    var eliminarButton = document.createElement('button');
                    eliminarButton.className = 'btn btn-danger btn-sm';
                    eliminarButton.innerHTML = '<i class="fas fa-trash"></i>';
                    eliminarButton.addEventListener('click', function() {
                        eliminarPremio(premio._id);
                    });
                    accionesCell.appendChild(eliminarButton);
                    
                    var editarButton = document.createElement('button');
                    editarButton.className = 'btn btn-warning btn-sm';
                    editarButton.innerHTML = '<i class="fas fa-edit"></i>';
                    editarButton.addEventListener('click', function() {
                        editarPremio(premio);
                    });
                    
                    accionesCell.appendChild(editarButton);

                    row.appendChild(accionesCell);

                    tableBody.appendChild(row);
                });
            })
            .catch(function(error) {
                console.error(error);
            }); 
        
    }

    function editarPremio(premio) {
        $('#editModal').modal('show');

        document.getElementById('edit-id').value = premio._id;
        document.getElementById('edit-nombre').value = premio.nombre;
        document.getElementById('edit-descripcion').value = premio.descripcion;
        document.getElementById('edit-puntos').value = premio.puntos;
        document.getElementById('edit-cant').value = premio.cant;
        document.getElementById('edit-categoria').value = premio.categoria;
    }

    document.getElementById('saveChanges').addEventListener('click', function() {
        var id = document.getElementById('edit-id').value;
        var nombre = document.getElementById('edit-nombre').value;
        var descripcion = document.getElementById('edit-descripcion').value;
        var puntos = document.getElementById('edit-puntos').value;
        var cant = document.getElementById('edit-cant').value;
        var categoria = document.getElementById('edit-categoria').value;

        axios.put('{{ secure_url('api/primes') }}/' + id + '/' + userCedula, {
            nombre: nombre,
            descripcion: descripcion,
            puntos: puntos,
            cant: cant,
            categoria: categoria
        })
        .then(function(response) {
            $('#editModal').modal('hide');
            actualizarTablaPremios();
        })
        .catch(function(error) {
            console.error(error);
        });
    });

    function eliminarPremio(id) {
        if (confirm('¿Estás seguro de que deseas eliminar este premio?')) {
            axios.delete('{{ secure_url('api/primel') }}/' + id + '/' + userCedula)
                .then(function(response) {
                    if (response.data.message === "Premio eliminado correctamente") {
                        alert('Premio eliminado con éxito');
                        actualizarTablaPremios();
                    }
                })
                .catch(function(error) {
                    console.error(error);
                    alert('Error al eliminar el premio');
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
    actualizarTablaPremios();
</script>

@endsection
