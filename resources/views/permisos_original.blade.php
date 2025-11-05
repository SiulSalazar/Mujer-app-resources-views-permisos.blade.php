@extends('index')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Formulario de Ingreso</h1>
    <p class="mb-4">En esta sección podrás ingresar nuevas funciones a la base de datos. Ten en cuenta que todos los campos deben estar llenos y es completa responsabilidad del usuario que ingrese la información.</p>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Formulario</h6>
        </div>
        <div class="card-body">
            <form id="funcionesForm" method="post">
                @csrf

                <div class="form-group">
                    <label for="codigo">Código</label>
                    <input type="text" name="codigo" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="nombre">Nombre</label>
                    <input type="text" name="nombre" class="form-control" required>
                </div>

                <button type="button" class="btn btn-primary" id="submitForm">Subir Funcion</button>
            </form>
        </div>
    </div>
</div>

<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Funciones Ingresados</h1>
    <p class="mb-4">Lista de Funciones.</p>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Funciones</h6>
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
                            <th>Codigo</th>
                            <th>Nombre</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th>Codigo</th>
                            <th>Nombre</th>
                            <th>Acciones</th>
                        </tr>
                    </tfoot>
                    <tbody id="articulos-table">
                        <!-- Aquí se llenarán los artículos con JavaScript -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Formulario de Ingreso</h1>
    <p class="mb-4">En esta sección podrás ingresar permisos para usuarios a la base de datos. Ten en cuenta que todos los campos deben estar llenos y es completa responsabilidad del usuario que ingrese la información.</p>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Formulario</h6>
        </div>
        <div class="card-body">
            <form id="permisosForm" method="post">
                @csrf

                <div class="form-group">
                    <label for="codigo">Código</label>
                    <input type="text" name="codigo" class="form-control" id="codigo" required readonly>
                </div>

                <div class="form-group">
                    <label for="Funcion">Nombre de Función</label>
                    <select name="Funcion" class="form-control" id="funcionSelect" required>

                        <!-- Las opciones se llenarán dinámicamente con JavaScript -->
                    </select>
                </div>

                <div class="form-group">
                    <label for="user">Número de Cédula</label>
                    <input type="text" name="user" class="form-control" id="cedulaInput" required>
                </div>
                <button type="button" class="btn btn-secondary" id="buscarNombreBtn">Buscar Nombre</button>


                <div class="form-group">
                    <label for="UserName">Nombre del Usuario</label>
                    <input type="text" name="UserName" class="form-control" id="nombreUsuario" required readonly>
                </div>


                <div class="form-check">
                    <input type="checkbox" name="read" class="form-check-input">
                    <label class="form-check-label" for="read">Read</label>
                </div>

                <div class="form-check">
                    <input type="checkbox" name="write" class="form-check-input">
                    <label class="form-check-label" for="write">Write</label>
                </div>

                <div class="form-check">
                    <input type="checkbox" name="update" class="form-check-input">
                    <label class="form-check-label" for="update">Update</label>
                </div>

                <div class="form-check">
                    <input type="checkbox" name="delete" class="form-check-input">
                    <label class="form-check-label" for="delete">Delete</label>
                </div>

                <button type="button" class="btn btn-primary" id="submitForm1">Guardar Permisos</button>
            </form>
        </div>
    </div>
</div>
<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Permisos Ingresados</h1>
    <p class="mb-4">Lista de Permisos.</p>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Redes Sociales</h6>
        </div>
        <div class="card-body">
            <!-- Agregar barra de búsqueda -->
            <div class="row mb-3">
                <div class="col-lg-6">
                    <input type="text" class="form-control" id="searchInput1" placeholder="Buscar en la tabla...">
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Usuario</th>
                            <th>Read</th>
                            <th>Write</th>
                            <th>Update</th>
                            <th>Delete</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th>Código</th>
                            <th>Usuario</th>
                            <th>Read</th>
                            <th>Write</th>
                            <th>Update</th>
                            <th>Delete</th>
                            <th>Acciones</th>
                        </tr>
                    </tfoot>
                    <tbody id="permisos-table">
                        <!-- Aquí se llenarán los permisos con JavaScript -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script src="{{ secure_asset('public/js/axios.min.js') }}"></script>
<script>
    var userCedula = '{{ auth()->user()->cedula }}';

    document.addEventListener('DOMContentLoaded', function() {
        // Llama a las funciones después de que el DOM esté completamente cargado
        actualizarTablaDatos();
        actualizarTablaPermisos();
        actualizarselect1();
    });

    function actualizarTablaPermisos() {
        axios.get(`{{ secure_url('api/userpermises/' . auth()->user()->cedula) }}`)
            .then(function(response) {
                var permisos = response.data.result;
                permisos.sort(function(a, b) {
                    return a.codigo.localeCompare(b.codigo);
                });

                var tableBody = document.getElementById('permisos-table');
                tableBody.innerHTML = '';

                permisos.forEach(function(permiso) {
                    var row = document.createElement('tr');

                    var codigoCell = document.createElement('td');
                    codigoCell.textContent = permiso.codigo;
                    row.appendChild(codigoCell);

                    var usuarioCell = document.createElement('td');
                    usuarioCell.textContent = permiso.user;
                    row.appendChild(usuarioCell);

                    var readCell = document.createElement('td');
                    readCell.textContent = permiso.read ? 'Sí' : 'No';
                    row.appendChild(readCell);

                    var writeCell = document.createElement('td');
                    writeCell.textContent = permiso.write ? 'Sí' : 'No';
                    row.appendChild(writeCell);

                    var updateCell = document.createElement('td');
                    updateCell.textContent = permiso.update ? 'Sí' : 'No';
                    row.appendChild(updateCell);

                    var deleteCell = document.createElement('td');
                    deleteCell.textContent = permiso.delete ? 'Sí' : 'No';
                    row.appendChild(deleteCell);

                    var accionesCell = document.createElement('td');
                    var eliminarButton = document.createElement('button');
                    eliminarButton.className = 'btn btn-danger btn-sm';
                    eliminarButton.textContent = 'Eliminar';
                    eliminarButton.addEventListener('click', function() {
                        eliminarPermiso(permiso._id);
                    });
                    accionesCell.appendChild(eliminarButton);
                    row.appendChild(accionesCell);

                    tableBody.appendChild(row);
                });

                // Llama a la función de búsqueda después de llenar la tabla
                agregarFuncionalidadBusqueda('searchInput1', 'permisos-table');
            })
            .catch(function(error) {
                console.error(error);
            });
    }

    function actualizarTablaDatos() {
        axios.get(`{{ secure_url('api/servicesfun/' . auth()->user()->cedula) }}`)
            .then(function(response) {
                var datos = response.data.result;
                datos.sort(function(a, b) {
                    return a.codigo.localeCompare(b.codigo);
                });

                var tableBody = document.getElementById('articulos-table');
                tableBody.innerHTML = '';

                datos.forEach(function(dato) {
                    var row = document.createElement('tr');
                    row.id = `datos-${dato.id}`;

                    var codigoCell = document.createElement('td');
                    codigoCell.textContent = dato.codigo;
                    row.appendChild(codigoCell);

                    var nombreCell = document.createElement('td');
                    nombreCell.textContent = dato.nombre;
                    row.appendChild(nombreCell);

                    var eliminarCell = document.createElement('td');
                    var eliminarButton = document.createElement('button');
                    eliminarButton.className = 'btn btn-danger btn-sm';
                    eliminarButton.textContent = 'Eliminar';
                    eliminarButton.addEventListener('click', function() {
                        eliminarDato(dato.codigo);
                    });
                    eliminarCell.appendChild(eliminarButton);
                    row.appendChild(eliminarCell);

                    tableBody.appendChild(row);
                });

                // Llama a la función de búsqueda después de llenar la tabla
                agregarFuncionalidadBusqueda('searchInput', 'articulos-table');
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
                        break;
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

    function eliminarDato(codigo) {
        if (confirm('¿Estás seguro de que deseas eliminar estos datos?')) {
            axios.delete(`{{ secure_url('api/servicefun') }}/${codigo}/${userCedula}`)
                .then(function(response) {
                    if (response.data.message === "Deleted") {
                        alert('Datos eliminados con éxito');
                        actualizarTablaPermisos();
                        actualizarTablaDatos();
                    }
                })
                .catch(function(error) {
                    console.error(error);
                    alert('Error al eliminar los datos');
                });
        }
    }

    function eliminarPermiso(permisoId) {
        if (confirm('¿Estás seguro de que deseas eliminar este permiso?')) {
            axios.delete(`{{ secure_url('api/userpermis') }}/${permisoId}/${userCedula}`)
                .then(function(response) {
                    if (response.data.message === "Deleted") {
                        alert('Permiso eliminado con éxito');
                        actualizarTablaPermisos();
                    }
                })
                .catch(function(error) {
                    console.error(error);
                    alert('Error al eliminar el permiso');
                });
        }
    }

    document.getElementById('submitForm1').addEventListener('click', function() {
        var cedulaInput = document.querySelector('input[name="user"]');
        var nombreUsuarioInput = document.getElementById('nombreUsuario');
        var codigoInput1 = document.getElementById('codigo');
        var formData = new FormData(document.getElementById('permisosForm'));

        // Verificaciones de campos vacíos
        if (nombreUsuarioInput.value.trim() === '' || cedulaInput.value.trim() === '' || codigoInput1.value.trim() === '') {
            alert('Por favor, complete todos los campos antes de enviar el formulario.');
            return;
        }

        axios.post(`{{ secure_url('api/userpermis/' . auth()->user()->cedula) }}`, formData)
            .then(function(response) {
                if (response.data.result) {
                    alert('Permisos guardados con éxito');
                    document.getElementById('permisosForm').reset();
                    actualizarTablaPermisos();
                }
            })
            .catch(function(error) {
                console.error(error);
                alert('Error al guardar los permisos: Posiblemente el permiso ya existe');
            });
    });

    document.getElementById('buscarNombreBtn').addEventListener('click', function() {
        var cedulaInput = document.getElementById('cedulaInput');
        var nombreUsuarioInput = document.getElementById('nombreUsuario');

        axios.get(`{{ secure_url('api/usersystem/?cedula=') }}${cedulaInput.value}`)
            .then(function(response) {
                var users = response.data.result;
                if (users.length > 0) {
                    nombreUsuarioInput.value = users[0].name;
                } else {
                    alert('No se encontró un nombre asociado a esta cédula');
                    nombreUsuarioInput.value = '';
                }
            })
            .catch(function(error) {
                console.error(error);
            });
    });

    function actualizarselect1() {
        var select = document.getElementById('funcionSelect');
        select.innerHTML = '';

        axios.get(`{{ secure_url('api/servicesfun/' . auth()->user()->cedula) }}`)
            .then(function(response) {
                var funciones = response.data.result;
                var optionNone = document.createElement('option');
                optionNone.value = '';
                optionNone.textContent = 'Ninguna';
                select.appendChild(optionNone);

                funciones.forEach(function(funcion) {
                    var option = document.createElement('option');
                    option.value = funcion.nombre;
                    option.textContent = funcion.nombre;
                    select.appendChild(option);
                });

                select.addEventListener('change', function() {
                    var codigoInput = document.getElementById('codigo');
                    var selectedFuncion = funciones.find(function(funcion) {
                        return funcion.nombre === select.value;
                    });
                    codigoInput.value = selectedFuncion ? selectedFuncion.codigo : '';
                });
            })
            .catch(function(error) {
                console.error(error);
            });
    }

    document.getElementById('submitForm').addEventListener('click', function() {
        var codigoInput = document.querySelector('input[name="codigo"]');
        var nombreInput = document.querySelector('input[name="nombre"]');

        if (codigoInput.value.trim() === '' || nombreInput.value.trim() === '') {
            alert('Por favor, complete todos los campos antes de enviar el formulario.');
            return;
        }

        axios.post(`{{ secure_url('api/servicefun/' . auth()->user()->cedula) }}`, {
            codigo: codigoInput.value,
            nombre: nombreInput.value
        })
        .then(function(response) {
            if (response.data.result) {
                alert('Datos guardados con éxito');
                document.getElementById('form1').reset();
                actualizarTablaDatos();
            }
        })
        .catch(function(error) {
            console.error(error);
            alert('Error al guardar los datos');
        });
    });
</script>


@endsection