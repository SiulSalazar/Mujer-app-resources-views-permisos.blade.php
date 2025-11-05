@extends('index')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Formulario de Ingreso</h1>
    <p class="mb-4">En esta sección podrás ingresar lugares de apoyo a la base de datos. Asegúrate de llenar todos los campos obligatorios y ten en cuenta que es responsabilidad del usuario ingresar la información correctamente.</p>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Formulario</h6>
        </div>
        <div class="card-body">
            <form id="lugarForm" method="post" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label for="Nombre">Nombre del lugar</label>
                    <input type="text" name="Nombre" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="Geolocalizacion">Ubicación</label>
                    <input type="text" name="Geolocalizacion" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="Whatsapp">Número de WhatsApp</label>
                    <input type="text" name="Whatsapp" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="Correo">Correo Electrónico</label>
                    <input type="email" name="Correo" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="Imagen">Imagen</label>
                    <input type="file" name="Imagen" class="form-control-file">
                </div>

                <button type="button" class="btn btn-primary" id="submitForm">Subir Lugar de Apoyo</button>
            </form>
        </div>
    </div>
</div>

<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Lugares de Apoyo Ingresados</h1>
    <p class="mb-4">Lista de lugares de apoyo.</p>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Lugares de Apoyo</h6>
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
                            <th>Ubicación</th>
                            <th>WhatsApp</th>
                            <th>Correo</th>
                            <th>Imagen</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th>Nombre</th>
                            <th>Ubicación</th>
                            <th>WhatsApp</th>
                            <th>Correo</th>
                            <th>Imagen</th>
                            <th>Acciones</th>
                        </tr>
                    </tfoot>
                    <tbody id="lugares-table">
                        <!-- Aquí se llenarán los lugares de apoyo con JavaScript -->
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
        var whatsappInput = document.querySelector('input[name="Whatsapp"]');
        var correoInput = document.querySelector('input[name="Correo"]');

        // Verifica si los campos obligatorios están llenos
        if (nombreInput.value.trim() === '' || geolocalizacionInput.value.trim() === '' || whatsappInput.value.trim() === '' || correoInput.value.trim() === '') {
            alert('Por favor, complete todos los campos obligatorios antes de enviar el formulario.');
            return; // Detiene el proceso si los campos obligatorios no están llenos
        }

        var formData = new FormData(document.getElementById('lugarForm'));

        axios.post(`{{ secure_url('api/lugarapoyo/' . auth()->user()->cedula) }}`, formData)
            .then(function(response) {
                if (response.data.result) {
                    alert('Lugar de apoyo subido con éxito');
                    document.getElementById('lugarForm').reset();
                    actualizarTablaLugares();
                }
            })
            .catch(function(error) {
                console.error(error);
                alert('Error al subir el lugar de apoyo');
            });
    });
    agregarFuncionalidadBusqueda('searchInput', 'lugares-table');

    function actualizarTablaLugares() {
        axios.get(`{{ secure_url('api/lugaresapoyo/' . auth()->user()->cedula) }}`)
            .then(function(response) {
                var lugares = response.data.result;
                var tableBody = document.getElementById('lugares-table');
                tableBody.innerHTML = ''; // Limpia el contenido actual de la tabla

                lugares.forEach(function(lugar) {
                    var row = document.createElement('tr');
                    row.id = `lugar-${lugar._id}`; // Asigna un ID a la fila

                    var nombreCell = document.createElement('td');
                    nombreCell.textContent = lugar.Nombre;
                    row.appendChild(nombreCell);

                    var geolocalizacionCell = document.createElement('td');
                    geolocalizacionCell.textContent = lugar.Geolocalizacion;
                    row.appendChild(geolocalizacionCell);

                    var whatsappCell = document.createElement('td');
                    whatsappCell.textContent = lugar.Whatsapp;
                    row.appendChild(whatsappCell);

                    var correoCell = document.createElement('td');
                    correoCell.textContent = lugar.Correo;
                    row.appendChild(correoCell);

                    var imagenCell = document.createElement('td');
                    if (lugar.Imagen) {
                        var imagenLink = document.createElement('a');
                        imagenLink.href = `storage/app/public/${lugar.Imagen}`;
                        imagenLink.target = '_blank'; // Abre en una nueva pestaña
                        var imagen = document.createElement('img');
                        imagen.src = `storage/app/public/${lugar.Imagen}`;
                        imagen.alt = 'Imagen del lugar de apoyo';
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
                        eliminarLugar(lugar._id);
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

    function eliminarLugar(id) {
        if (confirm('¿Estás seguro de que deseas eliminar este lugar de apoyo?')) {
            axios.delete(`{{ secure_url('api/lugarapoyo/${id}/`+ userCedula)
                .then(function(response) {
                    if (response.data.message === "Deleted") {
                        alert('Lugar de apoyo eliminado con éxito');
                        actualizarTablaLugares(); // Actualiza la tabla después de eliminar el lugar de apoyo
                    }
                })
                .catch(function(error) {
                    console.error(error);
                    alert('Error al eliminar el lugar de apoyo');
                });
        }
    }

    // Llama a esta función al cargar la página para llenar la tabla inicialmente
    actualizarTablaLugares();
</script>
@endsection