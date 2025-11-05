@extends('index')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Formulario de Ingreso</h1>
    <p class="mb-4">En esta sección podrás ingresar las preguntas del Quest con sus respectivos campos a la base de datos. Ten en cuenta que todos los campos deben estar llenos y es completa responsabilidad del usuario que ingrese la información.</p>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Formulario</h6>
        </div>
        <div class="card-body">

            <form id="dataquestForm" method="post">
                @csrf

                <div class="form-group">
                    <label for="Quest">Quest:</label>
                    <select name="Quest" class="form-control" required>
                        <!-- Options will be dynamically added here using JavaScript -->
                    </select>
                </div>

                <div class="form-group">
                    <label for="Pregunta">Pregunta:</label>
                    <input type="text" name="Pregunta" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="Frase">Frase:</label>
                    <input type="text" name="Frase" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="Respuestas">Respuestas:</label>
                    @for ($i = 1; $i <= 3; $i++)
                    <div class="response-container">
                        <label for="Respuesta{{ $i }}">Respuesta {{ $i }}:</label>
                        <input type="text" name="Respuestas[{{ $i }}][Respuesta]" class="form-control" required>

                        <label for="Valor{{ $i }}">Valor {{ $i }}:</label>
                        <input type="text" name="Respuestas[{{ $i }}][Valor]" class="form-control" required>
                    </div>
                    @endfor
                </div>

                <button type="submit" class="btn btn-primary">Subir Pregunta del quest</button>
            </form>
        </div>
    </div>
</div>
<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Preguntas de los Quest Ingresados</h1>
    <p class="mb-4">Lista de Preguntas de los Quest.</p>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Preguntas de los Quest</h6>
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
                            <th>Quest</th>
                            <th>Pregunta</th>
                            <th>Frase</th>
                            <th>Respuestas</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th>Quest</th>
                            <th>Pregunta</th>
                            <th>Frase</th>
                            <th>Respuestas</th>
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
<script src="{{ secure_asset('public/js/axios.min.js') }}"></script>
<script>
    var userCedula = '{{ auth()->user()->cedula }}';
    var articulosTableBody = document.getElementById('articulos-table');
    var questSelector = document.querySelector('select[name="Quest"]');
    agregarFuncionalidadBusqueda('searchInput', 'articulos-table');

    // Función para llenar la tabla con los artículos
    function fillTable(result) {
        articulosTableBody.innerHTML = '';

        result.forEach(function(articulo) {
            var row = document.createElement('tr');
            row.innerHTML = `
                <td>${articulo.Quest}</td>
                <td>${articulo.Pregunta}</td>
                <td>${articulo.Frase}</td>
                <td>
                    ${renderRespuestas(articulo.Respuestas)}
                </td>
                <td>
                    <button class="btn btn-danger" onclick="deleteArticulo('${articulo._id}')">Eliminar</button>
                </td>
            `;
            articulosTableBody.appendChild(row);
        });
    }

    // Función para renderizar las respuestas
    function renderRespuestas(respuestas) {
        var html = '<ul>';
        respuestas.forEach(function(respuesta) {
            html += `<li>${respuesta.Respuesta} - Valor: ${respuesta.Valor}</li>`;
        });
        html += '</ul>';
        return html;
    }

    // Función para eliminar un artículo
    function deleteArticulo(id) {
        if (confirm('¿Seguro que quieres eliminar este artículo?')) {
            axios.delete(`{{ secure_url('api/dataquest') }}/${id}/${userCedula}`)
                .then(function(response) {
                    // Actualizar la tabla después de la eliminación
                    alert('Artículo eliminado exitosamente.');
                    fetchData();
                })
                .catch(function(error) {
                    console.error(error);
                    alert('Hubo un error al eliminar el artículo.');
                });
        }
    }

    // Función para obtener los datos y llenar la tabla
    function fetchData() {
        axios.get(`{{ secure_url('api/dataquests/' . auth()->user()->cedula) }}`)
            .then(function(response) {
                fillTable(response.data.result);
            })
            .catch(function(error) {
                console.error(error);
                alert('Hubo un error al obtener los datos.');
            });
    }

    // Función para obtener las opciones de Quests y llenar el selector
    function fetchQuestOptions() {
        axios.get(`{{ secure_url('api/quests/' . auth()->user()->cedula) }}`)
            .then(function(response) {
                response.data.result.forEach(function(quest) {
                    var option = document.createElement('option');
                    option.value = quest.Quest;
                    option.textContent = quest.Quest;
                    questSelector.appendChild(option);
                });
            })
            .catch(function(error) {
                console.error(error);
                alert('Hubo un error al obtener las opciones de Quests.');
            });
    }

    // Llenar la tabla al cargar la página
    fetchData();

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
    // Obtener las opciones de Quests al cargar la página
    fetchQuestOptions();

    // Vincular la función submitForm al evento submit del formulario
    document.getElementById('dataquestForm').addEventListener('submit', function(event) {
        event.preventDefault(); // Evitar que el formulario se envíe automáticamente

        submitForm();
    });

    // Función para enviar el formulario
    function submitForm() {
        var form = document.getElementById('dataquestForm');
        var formData = new FormData(form);

        axios.post(`{{ secure_url('api/dataquest/' . auth()->user()->cedula) }}`, formData)
            .then(function(response) {
                // Manejar la respuesta exitosa
                console.log(response.data);
                alert('Datos guardados exitosamente.');

                // Restablecer el formulario después de enviar los datos
                form.reset();

                // Actualizar la tabla después de agregar un nuevo artículo
                fetchData();
            })
            .catch(function(error) {
                // Manejar errores
                console.error(error);
                alert('Hubo un error al guardar los datos.');
            });
    }
</script>
@endsection
