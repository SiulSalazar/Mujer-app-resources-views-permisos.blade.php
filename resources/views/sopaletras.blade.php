@extends('index')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Formulario de Ingreso</h1>
    <p class="mb-4">En esta sección podrás ingresar sopas de letras a la base de datos. Todos los campos deben estar llenos, y es responsabilidad del usuario ingresar la información correctamente.</p>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Formulario</h6>
        </div>
        <div class="card-body">

            <form id="sopaletrasForm" method="post">
                @csrf

                <div class="form-group">
                    <label for="Imagen">Selecciona una imagen</label>
                    <input type="file" name="Imagen" class="form-control-file" required>
                </div>

                <div class="form-group">
                    <label for="Titulo">Ingresa el título</label>
                    <input type="text" name="Titulo" class="form-control" required>
                </div>
                <div class="form-group" id="palabras-container">
                    <label for="Palabras">Ingresa las palabras (mínimo 5, máximo 5)</label>
                    <div class="input-group mb-3">
                        <input type="text" name="Palabras[]" class="form-control" placeholder="Palabra 1" required>
                        <div class="input-group-append">
                            <button class="btn btn-success" type="button" id="agregarPalabra">Agregar Palabra</button>
                        </div>
                    </div>
                </div>
                <button type="button" class="btn btn-primary" id="submitForm">Subir Sopa de Letras</button>
            </form>
        </div>
    </div>
</div>
<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Sopas de Letras Ingresadas</h1>
    <p class="mb-4">Lista de sopas de letras.</p>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Sopas de Letras</h6>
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
                            <th>Imagen</th>
                            <th>Título</th>
                            <th>Palabras</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th>Imagen</th>
                            <th>Título</th>
                            <th>Palabras</th>
                            <th>Acciones</th>
                        </tr>
                    </tfoot>
                    <tbody id="sopaletras-table">
                        <!-- Aquí se llenarán las sopas de letras con JavaScript -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="{{ secure_asset('public/js/axios.min.js') }}"></script>
<script>
    var userCedula = '{{ auth()->user()->cedula }}';
    document.getElementById('agregarPalabra').addEventListener('click', function() {
        var palabrasContainer = document.getElementById('palabras-container');
        var palabrasInputs = document.querySelectorAll('input[name="Palabras[]"]');

        if (palabrasInputs.length >= 5) {
            alert('Máximo 5 palabras permitidas.');
            return;
        }

        var inputGroup = document.createElement('div');
        inputGroup.className = 'input-group mb-3';

        var input = document.createElement('input');
        input.type = 'text';
        input.name = 'Palabras[]';
        input.className = 'form-control';
        input.placeholder = 'Nueva Palabra';
        input.required = true;

        var appendDiv = document.createElement('div');
        appendDiv.className = 'input-group-append';

        var removeButton = document.createElement('button');
        removeButton.className = 'btn btn-danger';
        removeButton.type = 'button';
        removeButton.textContent = 'Eliminar';
        removeButton.addEventListener('click', function() {
            palabrasContainer.removeChild(inputGroup);
        });

        appendDiv.appendChild(removeButton);

        inputGroup.appendChild(input);
        inputGroup.appendChild(appendDiv);

        palabrasContainer.appendChild(inputGroup);
    });

    document.getElementById('submitForm').addEventListener('click', function() {
        var imagenInput = document.querySelector('input[name="Imagen"]');
        var tituloInput = document.querySelector('input[name="Titulo"]');
        var palabrasInputs = document.querySelectorAll('input[name="Palabras[]"]');

        if (imagenInput.files.length === 0 || tituloInput.value.trim() === '' || palabrasInputs.length < 5 || palabrasInputs.length > 5) {
            alert('Por favor, complete todos los campos correctamente (imagen, título y exactamente 5 palabras).');
            return;
        }

        var formData = new FormData(document.getElementById('sopaletrasForm'));

        axios.post(`{{ secure_url('api/sopaletra/' . auth()->user()->cedula) }}`, formData)
            .then(function(response) {
                if (response.data.result) {
                    alert('Sopa de letras subida con éxito');
                    document.getElementById('sopaletrasForm').reset();
                    cargarSopasLetras();
                }
            })
            .catch(function(error) {
                console.error(error);
                alert('Error al subir la sopa de letras');
            });
    });

    // Resto del script

    function cargarSopasLetras() {
        axios.get(`{{ secure_url('api/sopaletras/' . auth()->user()->cedula) }}`)
            .then(function(response) {
                var sopasLetras = response.data.result;
                var tableBody = document.getElementById('sopaletras-table');
                tableBody.innerHTML = '';

                sopasLetras.forEach(function(sopaLetras) {
                    var row = document.createElement('tr');

                    var imagenCell = document.createElement('td');
                    var imagenLink = document.createElement('a');
                    var imagen = document.createElement('img');
                    // Ajusta la ruta a la ubicación de tu imagen
                    imagenLink.href = 'storage/app/public/'+ sopaLetras.Imagen;
                    imagenLink.target = '_blank';
                    imagen.src = 'storage/app/public/' + sopaLetras.Imagen;
                    imagen.alt = 'Sopa de Letras Image';
                    imagen.width = 100;
                    imagenLink.appendChild(imagen);
                    imagenCell.appendChild(imagenLink);
                    row.appendChild(imagenCell);

                    console.log(sopaLetras.Imagen);

                    var tituloCell = document.createElement('td');
                    tituloCell.textContent = sopaLetras.Titulo;
                    row.appendChild(tituloCell);

                    var palabrasCell = document.createElement('td');
                    var palabrasList = document.createElement('ul');

                    sopaLetras.Palabras.forEach(function(item) {
                        var palabraItem = document.createElement('li');
                        palabraItem.textContent = item.Palabra;
                        palabrasList.appendChild(palabraItem);
                    });

                    palabrasCell.appendChild(palabrasList);
                    row.appendChild(palabrasCell);

                    var accionesCell = document.createElement('td');
                    var eliminarButton = document.createElement('button');
                    eliminarButton.className = 'btn btn-danger btn-sm';
                    eliminarButton.textContent = 'Eliminar';
                    eliminarButton.addEventListener('click', function() {
                        eliminarSopaLetras(sopaLetras._id); // Cambia "id" por "_id" si usas "_id" en lugar de "id"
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

    function eliminarSopaLetras(id) {
        if (confirm('¿Estás seguro de que deseas eliminar esta sopa de letras?')) {
            axios.delete(`{{ secure_url('api/sopaletra') }}/${id}/${userCedula}`)
                .then(function(response) {
                    if (response.data.message === 'Deleted') {
                        alert('Sopa de letras eliminada con éxito');
                        cargarSopasLetras();
                    }
                })
                .catch(function(error) {
                    console.error(error);
                    alert('Error al eliminar la sopa de letras');
                });
        }
    }

    cargarSopasLetras();
</script>
@endsection