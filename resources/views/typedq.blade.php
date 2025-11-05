@extends('index')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Ingresar Quest</div>

                <div class="card-body">
                    <form id="questForm">
                        @csrf

                        <div class="form-group">
                            <label for="Quest">Quest</label>
                            <input type="text" name="Quest" class="form-control" required>
                        </div>

                        <div class="form-group" id="respuestasContainer">
                            <label for="Respuestas">Respuestas (máximo 10)</label>
                            <div class="respuesta">
                                <div class="form-row">
                                    <div class="col-md-6">
                                        <input type="text" name="Respuestas[0][Respuesta]" class="form-control" placeholder="Respuesta" required>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="number" name="Respuestas[0][Intervalo][0]" class="form-control" placeholder="Mínimo" required>
                                        <input type="number" name="Respuestas[0][Intervalo][1]" class="form-control" placeholder="Máximo" required>
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-danger" onclick="eliminarRespuesta(this)">Eliminar</button>
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="btn btn-success" onclick="agregarRespuesta()">Agregar Respuesta</button>
                        </div>

                        <button type="button" class="btn btn-primary" onclick="submitForm()">Subir Quest</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Quests Ingresados</h1>
    <p class="mb-4">Lista de Quests.</p>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Quests</h6>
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
                            <th>Respuestas</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th>Quest</th>
                            <th>Respuestas</th>
                            <th>Acciones</th>
                        </tr>
                    </tfoot>
                    <tbody id="articulos-table">
                        <!-- Aquí se llenarán las artículos con JavaScript -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script src="{{ secure_asset('public/js/axios.min.js') }}"></script>
<script>
    var userCedula = '{{ auth()->user()->cedula }}';
    document.addEventListener("DOMContentLoaded", function() {
        cargarArticulos();
    });

    var maxRespuestas = 10;
    var respuestasCount = 1;
    agregarFuncionalidadBusqueda('searchInput', 'articulos-table');
    function cargarArticulos() {
        axios.get(`{{ secure_url('api/quests/' . auth()->user()->cedula) }}`)
            .then(function(response) {
                var articulosTable = document.getElementById('articulos-table');
                articulosTable.innerHTML = ''; // Limpiar tabla antes de agregar datos

                response.data.result.forEach(function(quest) {
                    var row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${quest.Quest}</td>
                        <td>${obtenerDescripcion(quest.Respuestas)}</td>
                        <td>
                            <button class="btn btn-danger" onclick="eliminarQuest('${quest.Quest}')">Eliminar</button>
                        </td>
                    `;
                    articulosTable.appendChild(row);
                });
            })
            .catch(function(error) {
                console.error(error);
            });
    }

    function obtenerDescripcion(respuestas) {
        var descripcion = '';
        respuestas.forEach(function(respuesta, index) {
            descripcion += `Respuesta ${index + 1}: ${respuesta.Respuesta} (Intervalo: ${respuesta.Intervalo[0]} - ${respuesta.Intervalo[1]})<br>`;
        });
        return descripcion;
    }

    function agregarRespuesta() {
        if (respuestasCount < maxRespuestas) {
            var respuestasContainer = document.getElementById('respuestasContainer');

            if (!validarIntervalos()) {
                alert('Los intervalos no deben repetirse ni estar dentro uno del otro.');
                return;
            }

            var div = document.createElement('div');
            div.className = 'respuesta';

            var formRow = document.createElement('div');
            formRow.className = 'form-row';

            var respuestaInput = document.createElement('div');
            respuestaInput.className = 'col-md-6';
            respuestaInput.innerHTML = '<input type="text" name="Respuestas[' + respuestasCount + '][Respuesta]" class="form-control" placeholder="Respuesta" required>';
            formRow.appendChild(respuestaInput);

            var intervaloInput = document.createElement('div');
            intervaloInput.className = 'col-md-4';
            intervaloInput.innerHTML = '<input type="number" name="Respuestas[' + respuestasCount + '][Intervalo][0]" class="form-control" placeholder="Mínimo" required>' +
                '<input type="number" name="Respuestas[' + respuestasCount + '][Intervalo][1]" class="form-control" placeholder="Máximo" required>';
            formRow.appendChild(intervaloInput);

            var eliminarButton = document.createElement('div');
            eliminarButton.className = 'col-md-2';
            eliminarButton.innerHTML = '<button type="button" class="btn btn-danger" onclick="eliminarRespuesta(this)">Eliminar</button>';
            formRow.appendChild(eliminarButton);

            div.appendChild(formRow);
            respuestasContainer.insertBefore(div, respuestasContainer.lastElementChild);
            respuestasCount++;
        }
    }

    function eliminarRespuesta(element) {
        var respuestasContainer = document.getElementById('respuestasContainer');
        var respuestaDiv = element.closest('.respuesta');
        respuestasContainer.removeChild(respuestaDiv);
        respuestasCount--;
    }

    function submitForm() {
        if (!validarIntervalos()) {
            alert('Los intervalos no deben repetirse ni estar dentro uno del otro.');
            return;
        }

        var formData = new FormData(document.getElementById('questForm'));

        axios.post(`{{ secure_url('api/quest/' . auth()->user()->cedula) }}`, formData)
            .then(function(response) {
                if (response.data.result) {
                    alert('Quest subido con éxito');
                    document.getElementById('questForm').reset();
                    cargarArticulos(); // Actualizar la tabla después de subir un Quest
                }
            })
            .catch(function(error) {
                console.error(error);
                alert('Error al subir el Quest');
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

    function validarIntervalos() {
        var respuestasContainer = document.getElementById('respuestasContainer');
        var intervalos = [];

        var respuestas = respuestasContainer.getElementsByClassName('respuesta');
        for (var i = 0; i < respuestas.length; i++) {
            var min = parseInt(respuestas[i].querySelector('input[name*="[Intervalo][0]"]').value);
            var max = parseInt(respuestas[i].querySelector('input[name*="[Intervalo][1]"]').value);

            if (intervalos.includes(min) || intervalos.includes(max)) {
                return false;
            }

            for (var j = 0; j < intervalos.length; j += 2) {
                if ((min >= intervalos[j] && min <= intervalos[j + 1]) || (max >= intervalos[j] && max <= intervalos[j + 1])) {
                    return false;
                }
            }

            intervalos.push(min, max);
        }

        return true;
    }

    function eliminarQuest(id) {
        if (confirm('¿Estás seguro de que quieres eliminar este Quest?')) {
            axios.delete(`{{ secure_url('api/quest') }}/${id}/${userCedula}`)
                .then(function() {
                    cargarArticulos();
                    alert('Quest eliminado con éxito.');
                })
                .catch(function(error) {
                    console.error(error);
                    alert('Error al eliminar el Quest.');
                });
        }
    }
</script>
@endsection