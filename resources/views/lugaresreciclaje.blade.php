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
                        <label for="edit-tipo">Tipo</label>
                        <input type="text" class="form-control" id="edit-tipo" name="edit-tipo" required>
                    </div>
                    <div class="form-group">
                        <label for="edit-ubicacionx">Ubicacion X</label>
                        <input type="text" class="form-control" id="edit-ubicacionx" name="edit-ubicacionx">
                    </div>
                    <div class="form-group">
                        <label for="edit-ubicaciony">Ubicacion Y</label>
                        <input type="text" class="form-control" id="edit-ubicaciony" name="edit-ubicaciony" required>
                    </div>
                    <div class="form-group">
                        <label for="edit-nombre">Nombre</label>
                        <input type="text" class="form-control" id="edit-nombre" name="edit-nombre" required>
                    </div>
                    <div class="form-group">
                        <label for="edit-descripcion">Descripción</label>
                        <textarea class="form-control" id="edit-descripcion" name="edit-descripcion" rows="5" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="edit-url">Url</label>
                        <input type="text" class="form-control" id="edit-url" name="edit-url" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary" id="saveChanges">Guardar Cambios</button>|
            </div>
        </div>
    </div>
</div>

    <div class="container-fluid">
        <h1 class="h3 mb-2 text-gray-800">Formulario de Registro de Lugares de Reciclaje</h1>
        <p class="mb-4">En esta sección podrás registrar nuevos lugares de reciclaje. Todos los campos son obligatorios.
        </p>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Formulario</h6>
            </div>
            <div class="card-body">
                <form id="lugarReciclajeForm" method="post">
                    @csrf

                    <div class="form-group">
                        <label for="tipo">Tipo de Lugar</label>
                        <select name="tipo" class="form-control" required>
                            <option value="">Seleccione una opción</option>
                            <option value="Puntos Verdes">Puntos Verdes</option>
                            <option value="Puntos Limpios">Puntos Limpios</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="foto">Selecciona una imagen</label>
                        <input type="file" name="foto" class="form-control-file" required>
                    </div>

                    <div class="form-group">
                        <label for="ubicacionx">Ubicación X</label>
                        <input type="text" name="ubicacionx" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="ubicaciony">Ubicación Y</label>
                        <input type="text" name="ubicaciony" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="nombre">Nombre</label>
                        <input type="text" name="nombre" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="descripcion">Descripción</label>
                        <textarea name="descripcion" class="form-control" rows="3" required></textarea>
                    </div>

                    <button type="button" class="btn btn-primary" id="submitLugarReciclajeForm">Registrar Lugar de
                        Reciclaje</button>
                </form>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <h1 class="h3 mb-2 text-gray-800">Lugares de Reciclaje Registrados</h1>
        <p class="mb-4">Lista de lugares de reciclaje registrados.</p>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Lugares de Reciclaje</h6>
            </div>
            <div class="card-body">
                <!-- Agregar barra de búsqueda -->
                <div class="row mb-3">
                    <div class="col-lg-6">
                        <input type="text" class="form-control" id="searchInput" placeholder="Buscar en la tabla...">
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered" id="lugaresReciclajeTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Tipo</th>
                                <th>Foto</th>
                                <th>Ubicación X</th>
                                <th>Ubicación Y</th>
                                <th>Nombre</th>
                                <th>Descripción</th>
                                <th>Url</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="lugaresReciclajeBody">
                            <!-- Aquí se llenarán los lugares de reciclaje con JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <h1 class="h3 mb-2 text-gray-800">Formulario de Registro de Información de Lugares de Reciclaje</h1>
        <p class="mb-4">En esta sección podrás registrar nueva información relacionada con los lugares de reciclaje. Todos
            los campos son obligatorios.</p>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Formulario</h6>
            </div>
            <div class="card-body">
                <form id="infoLugarReciclajeForm" method="post">
                    @csrf <!-- Agregar token CSRF -->

                    <div class="form-group">
                        <label for="nombre">Nombre</label>
                        <select name="nombre" class="form-control" required>
                            <!-- Opciones generadas dinámicamente con JavaScript -->
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="telf">Teléfono</label>
                        <input type="text" name="telf" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="correo">Correo Electrónico</label>
                        <input type="email" name="correo" class="form-control" required>
                    </div>

                    <button type="button" class="btn btn-primary" id="submitInfoLugarReciclajeButton">Registrar Información
                        de Lugar de
                        Reciclaje</button>
                </form>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <h1 class="h3 mb-2 text-gray-800">Información de Lugares de Reciclaje Registrada</h1>
        <p class="mb-4">Lista de información de lugares de reciclaje registrada.</p>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Información de Lugares de Reciclaje</h6>
            </div>
            <div class="card-body">
                <!-- Agregar barra de búsqueda -->
                <div class="row mb-3">
                    <div class="col-lg-6">
                        <input type="text" class="form-control" id="searchInput2" placeholder="Buscar en la tabla...">
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered" id="infoLugaresReciclajeTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Teléfono</th>
                                <th>Correo Electrónico</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="infoLugaresReciclajeBody">
                            <!-- Aquí se llenarán la información de lugares de reciclaje con JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="{{ secure_asset('public/js/axios.min.js') }}"></script>
    <script>
        var userCedula = '{{ auth()->user()->cedula }}';
        // Llama a esta función al cargar la página para cargar los lugares de reciclaje en el select inicialmente
        cargarLugaresReciclaje();
        actualizarTablaLugaresReciclaje();
        actualizarTablaInfoLugaresReciclaje();
        agregarFuncionalidadBusqueda('searchInput', 'lugaresReciclajeTable');
        agregarFuncionalidadBusqueda('searchInput2', 'infoLugaresReciclajeTable');

        function cargarLugaresReciclaje() {
            axios.get(`{{ secure_url('api/LRC/' . auth()->user()->cedula) }}`)
                .then(function(response) {
                    var lugaresReciclaje = response.data.data;
                    var select = document.querySelector('select[name="nombre"]');
                    select.innerHTML = ''; // Limpiar opciones existentes

                    lugaresReciclaje.forEach(function(lugarReciclaje) {
                        var option = document.createElement('option');
                        option.value = lugarReciclaje.nombre;
                        option.textContent = lugarReciclaje.nombre;
                        select.appendChild(option);
                    });
                })
                .catch(function(error) {
                    console.error(error);
                    alert('Error al cargar los lugares de reciclaje');
                });
        }


        document.getElementById('submitLugarReciclajeForm').addEventListener('click', function() {
            var tipoInput = document.querySelector('select[name="tipo"]');
            var ubicacionxInput = document.querySelector('input[name="ubicacionx"]');
            var ubicacionyInput = document.querySelector('input[name="ubicaciony"]');
            var nombreInput = document.querySelector('input[name="nombre"]');
            var descripcionInput = document.querySelector('textarea[name="descripcion"]');
            var fotoInput = document.querySelector('input[name="foto"]');

            if (tipoInput.value.trim() === '' || ubicacionxInput.value.trim() === '' || ubicacionyInput.value
            .trim() === '' || nombreInput.value.trim() === '' || descripcionInput.value.trim() === '' || !fotoInput
                .files.length) {
                alert('Por favor, complete todos los campos antes de enviar el formulario.');
                return; // Detiene el proceso si los campos no están llenos
            }

            var formData = new FormData(document.getElementById('lugarReciclajeForm'));

            axios.post(`{{ secure_url('api/LRC/' . auth()->user()->cedula) }}`, formData)
                .then(function(response) {
                    if (response.data.message) {
                        alert(response.data.message);
                    }
                    actualizarTablaLugaresReciclaje();
                    document.getElementById('lugarReciclajeForm').reset();
                })
                .catch(function(error) {
                    console.error(error);
                    alert('Error al enviar el formulario');
                });
        });

        function actualizarTablaLugaresReciclaje() {
            axios.get(`{{ secure_url('api/LRC/' . auth()->user()->cedula) }}`)
                .then(function(response) {
                    var lugaresReciclaje = response.data.data;
                    var tableBody = document.getElementById('lugaresReciclajeBody');
                    tableBody.innerHTML = '';

                    lugaresReciclaje.forEach(function(lugarReciclaje) {
                        var row = document.createElement('tr');
                        row.id = `lugarReciclaje-${lugarReciclaje.id}`;

                        var tipoCell = document.createElement('td');
                        tipoCell.textContent = lugarReciclaje.tipo;
                        row.appendChild(tipoCell);

                        var imagenCell = document.createElement('td');
                        var imagenLink = document.createElement('a');
                        var imagen = document.createElement('img');
                        // Ajusta la ruta a la ubicación de tu imagen
                        imagenLink.href = `storage/app/public/${lugarReciclaje.foto}`;
                        imagenLink.target = '_blank';
                        imagen.src = `storage/app/public/${lugarReciclaje.foto}`;
                        imagen.alt = 'Imagen de Evento de Arte Reciclaje';
                        imagen.width = 100;
                        imagenLink.appendChild(imagen);
                        imagenCell.appendChild(imagenLink);
                        row.appendChild(imagenCell);

                        var ubicacionxCell = document.createElement('td');
                        ubicacionxCell.textContent = lugarReciclaje.ubicacionx;
                        row.appendChild(ubicacionxCell);

                        var ubicacionyCell = document.createElement('td');
                        ubicacionyCell.textContent = lugarReciclaje.ubicaciony;
                        row.appendChild(ubicacionyCell);

                        var nombreCell = document.createElement('td');
                        nombreCell.textContent = lugarReciclaje.nombre;
                        row.appendChild(nombreCell);

                        var descripcionCell = document.createElement('td');
                        descripcionCell.textContent = lugarReciclaje.descripcion;
                        row.appendChild(descripcionCell);

                        var urlCell = document.createElement('td');
                        urlCell.textContent = lugarReciclaje.url;
                        row.appendChild(urlCell);

                        var accionesCell = document.createElement('td');
                        var eliminarButton = document.createElement('button');
                        eliminarButton.className = 'btn btn-danger btn-sm';
                        eliminarButton.textContent = 'Eliminar';
                        eliminarButton.addEventListener('click', function() {
                            eliminarLugarReciclaje(lugarReciclaje._id);
                        });
                        accionesCell.appendChild(eliminarButton);

                        var editarButton = document.createElement('button');
                    editarButton.className = 'btn btn-warning btn-sm';
                    editarButton.innerHTML = '<i class="fas fa-edit"></i>';
                    editarButton.addEventListener('click', function() {
                        editarPremio(lugarReciclaje);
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


        //////////////////////////////////////////////
        function editarPremio(lugarReciclaje) {
        $('#editModal').modal('show');

        document.getElementById('edit-id').value = lugarReciclaje._id;
        document.getElementById('edit-tipo').value = lugarReciclaje.tipo;
        document.getElementById('edit-ubicacionx').value = lugarReciclaje.ubicacionx;
        document.getElementById('edit-ubicaciony').value = lugarReciclaje.ubicaciony;
        document.getElementById('edit-nombre').value = lugarReciclaje.nombre;
        document.getElementById('edit-descripcion').value = lugarReciclaje.descripcion;
        document.getElementById('edit-url').value = lugarReciclaje.url;
        }

    document.getElementById('saveChanges').addEventListener('click', function() {
        var id = document.getElementById('edit-id').value;
        var tipo = document.getElementById('edit-tipo').value;
        var ubicacionx = document.getElementById('edit-ubicacionx').value;
        var ubicaciony = document.getElementById('edit-ubicaciony').value;
        var nombre = document.getElementById('edit-nombre').value;
        var descripcion = document.getElementById('edit-descripcion').value;
        var url = document.getElementById('edit-url').value;
       

        axios.put(`{{ secure_url('api/LRC') }}/${id}/${userCedula}`, {
            tipo: tipo,
            ubicacionx: ubicacionx,
            ubicaciony: ubicaciony,
            nombre: nombre,
            descripcion: descripcion,
          
            
        })
        .then(function(response) {
            $('#editModal').modal('hide');
            actualizarTablaLugaresReciclaje();
        })
        .catch(function(error) {
            console.error(error);
        });
    });
        /////////////////////////////////////////////



        function eliminarLugarReciclaje(id) {
            if (confirm('¿Estás seguro de que deseas eliminar este lugar de reciclaje?')) {
                axios.delete(`{{ secure_url('api/LRC')}}/${id}/${userCedula}`)
                    .then(function(response) {
                        if (response.data.message === "Registro eliminado correctamente") {
                            alert('Lugar de reciclaje eliminado con éxito');
                            actualizarTablaLugaresReciclaje();
                        }
                        else{
                            alert('Lugar de reciclaje eliminado con éxito');
                            actualizarTablaLugaresReciclaje();
                        }
                    })
                    .catch(function(error) {
                        console.error(error);
                        alert('Error al eliminar el lugar de reciclaje');
                    });
            }
            actualizarTablaLugaresReciclaje();
            actualizarTablaInfoLugaresReciclaje();
        }



        function agregarFuncionalidadBusqueda(inputId, tableId) {
            var searchInput = document.getElementById(inputId);
            searchInput.addEventListener('keyup', function() {
                var filter = searchInput.value.toUpperCase();
                var table = document.getElementById(tableId);
                var tbody = table.getElementsByTagName('tbody')[0]; // Obtener el tbody de la tabla
                var rows = tbody.getElementsByTagName('tr'); // Obtener las filas del tbody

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



        function actualizarTablaInfoLugaresReciclaje() {
            axios.get(`{{ secure_url('api/ILRC/' . auth()->user()->cedula) }}`)
                .then(function(response) {
                    var infoLugaresReciclaje = response.data.data;
                    var tableBody = document.getElementById('infoLugaresReciclajeBody');
                    tableBody.innerHTML = '';

                    infoLugaresReciclaje.forEach(function(infoLugarReciclaje) {
                        var row = document.createElement('tr');
                        row.id = `infoLugarReciclaje-${infoLugarReciclaje.id}`;

                        var nombreCell = document.createElement('td');
                        nombreCell.textContent = infoLugarReciclaje.nombre;
                        row.appendChild(nombreCell);

                        var telfCell = document.createElement('td');
                        telfCell.textContent = infoLugarReciclaje.telf;
                        row.appendChild(telfCell);

                        var correoCell = document.createElement('td');
                        correoCell.textContent = infoLugarReciclaje.correo;
                        row.appendChild(correoCell);

                        var accionesCell = document.createElement('td');
                        var eliminarButton = document.createElement('button');
                        eliminarButton.className = 'btn btn-danger btn-sm';
                        eliminarButton.textContent = 'Eliminar';
                        eliminarButton.addEventListener('click', function() {
                            eliminarInfoLugarReciclaje(infoLugarReciclaje._id);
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

        function eliminarInfoLugarReciclaje(id) {
            if (confirm('¿Estás seguro de que deseas eliminar esta información de lugar de reciclaje?')) {
                axios.delete(`{{ secure_url('api/ILRC')}}/${id}/${userCedula}`)
                    .then(function(response) {
                        if (response.data.message === "Registro eliminado correctamente") {
                            alert('Información de lugar de reciclaje eliminada con éxito');
                            actualizarTablaInfoLugaresReciclaje();
                        }
                    })
                    .catch(function(error) {
                        console.error(error);
                        alert('Error al eliminar la información de lugar de reciclaje');
                    });
            }
        }


        // Llama a esta función al cargar la página para llenar la tabla inicialmente

        document.getElementById('submitInfoLugarReciclajeButton').addEventListener('click', function() {
            var nombreInput = document.querySelector('select[name="nombre"]');
            var telfInput = document.querySelector('input[name="telf"]');
            var correoInput = document.querySelector('input[name="correo"]');

            // Verifica si los campos están llenos solo si el formulario actual es el de información de lugares de reciclaje
            if (nombreInput && nombreInput.value.trim() === '') {
                alert('Por favor, seleccione un nombre antes de enviar el formulario.');
                return; // Detiene el proceso si el campo nombre está vacío
            }

            // Verifica si los campos de teléfono y correo están llenos
            if (telfInput.value.trim() === '' || correoInput.value.trim() === '') {
                alert('Por favor, complete todos los campos antes de enviar el formulario.');
                return; // Detiene el proceso si los campos no están llenos
            }

            // Verifica si el correo electrónico tiene el formato correcto
            var correoFormato = /^\S+@\S+\.\S+$/;
            if (!correoFormato.test(correoInput.value.trim())) {
                alert('Por favor, introduce una dirección de correo electrónico válida.');
                return; // Detiene el proceso si el formato del correo electrónico es incorrecto
            }

            var formData = new FormData(document.getElementById('infoLugarReciclajeForm'));

            axios.post(`{{ secure_url('api/ILRC/' . auth()->user()->cedula) }}`, formData)
                .then(function(response) {
                    if (response.data.message) {
                        alert(response.data.message);
                        document.getElementById('infoLugarReciclajeForm').reset();
                        actualizarTablaInfoLugaresReciclaje();
                    }
                })
                .catch(function(error) {
                    console.error("Error al enviar la solicitud:", error);
                    alert('Error al registrar la información del lugar de reciclaje');
                });
        });
    </script>
@endsection
