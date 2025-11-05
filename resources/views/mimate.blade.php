@extends('index')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Formulario de Ingreso Mimate</h1>
    <p class="mb-4">En esta sección podrás ingresar información de los establecimientos que participan en Mimate a la base de datos. Asegúrate de llenar todos los campos obligatorios y ten en cuenta que es responsabilidad del usuario ingresar la información correctamente.</p>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Formulario</h6>
        </div>
        <div class="card-body">
            <form id="mimateForm" method="post" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label for="Nombre">Nombre del Mimate</label>
                    <input type="text" name="Nombre" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="Geolocalizacion">Geolocalización</label>
                    <input type="text" name="Geolocalizacion" class="form-control">
                </div>

                <div class="form-group">
                    <label for="Whatsapp">Número de WhatsApp</label>
                    <input type="text" name="Whatsapp" class="form-control">
                </div>

                <div class="form-group">
                    <label for="Correo">Correo Electrónico</label>
                    <input type="email" name="Correo" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="Etiqueta">Categoría</label>
                    <select name="Etiqueta" class="form-control">
                        <option value="Restaurante">Restaurante</option>
                        <option value="Tienda">Tienda</option>
                        <option value="Cafetería">Cafetería</option>
                        <option value="Supermercado">Supermercado</option>
                        <option value="Banco">Banco</option>
                        <option value="Farmacia">Farmacia</option>
                        <option value="Gasolinera">Gasolinera</option>
                        <option value="Gimnasio">Gimnasio</option>
                        <option value="Salón de Belleza">Salón de Belleza</option>
                        <option value="Escuela">Escuela</option>
                        <option value="Hospital">Hospital</option>
                        <option value="Parque">Parque</option>
                        <option value="Biblioteca">Biblioteca</option>
                        <option value="Ropa">Ropa</option>
                        <option value="Calzado">Calzado</option>
                        <option value="Bares">Bares</option>
                        <option value="Discoteca">Discoteca</option>
                        <option value="Joyeria">Joyeria</option>
                        <!-- Agrega más opciones según sea necesario -->
                    </select>
                </div>

                <div class="form-group">
                    <label for="Descripcion">Descripción</label>
                    <textarea name="Descripcion" class="form-control"></textarea>
                </div>

                <div class="form-group">
                    <label for="Enganche">Enganche</label>
                    <input type="text" name="Enganche" class="form-control">
                </div>

                <div class="form-group">
                    <label for="Imagen">Imagen de presentacion</label>
                    <input type="file" name="ImagenPresentacion" class="form-control-file">
                </div>
                <div class="form-group">
                    <label for="Imagen">Imagen de descripccion</label>
                    <input type="file" name="ImagenDescripcion" class="form-control-file">
                </div>

                <button type="button" class="btn btn-primary" id="submitForm">Subir a Mimate</button>
            </form>
        </div>
    </div>
</div>
<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Establecimientos Ingresados</h1>
    <p class="mb-4">Lista de Establecimientos.</p>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Establecimientos</h6>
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
                            <th>Geolocalización</th>
                            <th>WhatsApp</th>
                            <th>Correo</th>
                            <th>Etiqueta</th>
                            <th>Descripción</th>
                            <th>Enganche</th>
                            <th>Imagen de presentacion</th>
                            <th>Imagen de descripccion</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th>Nombre</th>
                            <th>Geolocalización</th>
                            <th>WhatsApp</th>
                            <th>Correo</th>
                            <th>Etiqueta</th>
                            <th>Descripción</th>
                            <th>Enganche</th>
                            <th>Imagen de presentacion</th>
                            <th>Imagen de descripccion</th>
                            <th>Acciones</th>
                        </tr>
                    </tfoot>
                    <tbody id="mimates-table">
                        <!-- Aquí se llenarán los Mimates con JavaScript -->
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
        if (nombreInput.value.trim() === '' || correoInput.value.trim() === '') {
            alert('Por favor, complete todos los campos obligatorios antes de enviar el formulario.');
            return; // Detiene el proceso si los campos obligatorios no están llenos
        }

        var formData = new FormData(document.getElementById('mimateForm'));

        axios.post(`{{ secure_url('api/mimate/' . auth()->user()->cedula) }}`, formData)
            .then(function(response) {
                if (response.data.result) {
                    alert('Mimate subido con éxito');
                    document.getElementById('mimateForm').reset();
                    actualizarTablaMimates();
                }
            })
            .catch(function(error) {
                console.error(error);
                alert('Error al subir el Mimate');
            });
    });

    agregarFuncionalidadBusqueda('searchInput', 'dataTable');

    function actualizarTablaMimates() {
        axios.get(`{{ secure_url('api/mimate/' . auth()->user()->cedula) }}`)
            .then(function(response) {
                var mimates = response.data.result;
                var tableBody = document.getElementById('mimates-table');
                tableBody.innerHTML = ''; // Limpia el contenido actual de la tabla

                mimates.forEach(function(mimate) {
                    var row = document.createElement('tr');
                    row.id = `mimate-${mimate.id}`; // Asigna un ID a la fila

                    var nombreCell = document.createElement('td');
                    nombreCell.textContent = mimate.Nombre;
                    row.appendChild(nombreCell);

                    var geolocalizacionCell = document.createElement('td');
                    geolocalizacionCell.textContent = mimate.Geolocalizacion;
                    row.appendChild(geolocalizacionCell);

                    var whatsappCell = document.createElement('td');
                    whatsappCell.textContent = mimate.Whatsapp;
                    row.appendChild(whatsappCell);

                    var correoCell = document.createElement('td');
                    correoCell.textContent = mimate.Correo;
                    row.appendChild(correoCell);

                    var etiquetaCell = document.createElement('td');
                    etiquetaCell.textContent = mimate.Etiqueta;
                    row.appendChild(etiquetaCell);

                    var descripcionCell = document.createElement('td');
                    descripcionCell.textContent = mimate.Descripcion;
                    row.appendChild(descripcionCell);

                    var engancheCell = document.createElement('td');
                    engancheCell.textContent = mimate.Enganche;
                    row.appendChild(engancheCell);

                    var imagenCell = document.createElement('td');
                    if (mimate.ImagenPresentacion) {
                        var imagenLink = document.createElement('a');
                        imagenLink.href = `storage/app/public/${mimate.ImagenPresentacion}`;
                        imagenLink.target = '_blank'; // Abre en una nueva pestaña
                        var imagen = document.createElement('img');
                        imagen.src = `storage/app/public/${mimate.ImagenPresentacion}`;
                        imagen.alt = 'Imagen de Presentacion del Mimate';
                        imagen.width = 100;
                        imagenLink.appendChild(imagen);
                        imagenCell.appendChild(imagenLink);
                    }
                    row.appendChild(imagenCell);

                    var imagenDescCell = document.createElement('td');
                    if (mimate.ImagenDescripcion) {
                        var imagenDescLink = document.createElement('a');
                        imagenDescLink.href = `storage/app/public/${mimate.ImagenDescripcion}`;
                        imagenDescLink.target = '_blank'; // Abre en una nueva pestaña
                        var imagenDesc = document.createElement('img');
                        imagenDesc.src = `storage/app/public/${mimate.ImagenDescripcion}`;
                        imagenDesc.alt = 'Imagen de Descripcion del Mimate';
                        imagenDesc.width = 100;
                        imagenDescLink.appendChild(imagenDesc);
                        imagenDescCell.appendChild(imagenDescLink);
                    }
                    row.appendChild(imagenDescCell);

                    var eliminarCell = document.createElement('td');
                    var eliminarButton = document.createElement('button');
                    eliminarButton.className = 'btn btn-danger btn-sm';
                    eliminarButton.textContent = 'Eliminar';
                    eliminarButton.addEventListener('click', function() {
                        eliminarMimate(mimate._id);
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

    function eliminarMimate(id) {
        if (confirm('¿Estás seguro de que deseas eliminar este Mimate?')) {
            axios.delete(`{{ secure_url('api/mimate') }}/${id}/${userCedula}`)
                .then(function(response) {
                    if (response.data.message === "Deleted") {
                        alert('Mimate eliminado con éxito');
                        actualizarTablaMimates(); // Actualiza la tabla después de eliminar el Mimate
                    }
                })
                .catch(function(error) {
                    console.error(error);
                    alert('Error al eliminar el Mimate');
                });
        }
    }

    // Llama a esta función al cargar la página para llenar la tabla inicialmente
    actualizarTablaMimates();
</script>
@endsection