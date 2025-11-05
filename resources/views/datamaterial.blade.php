@extends('index')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Formulario de Ingreso</h1>
    <p class="mb-4">En esta sección podrás ingresar nuevos materiales reciclables a la base de datos. Todos los campos deben estar llenos y es responsabilidad del usuario ingresar la información correctamente.</p>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Formulario</h6>
        </div>
        <div class="card-body">
            <form id="materialForm" method="post">
                @csrf
                <div class="form-group">
                    <label for="Material">Ingresa el material</label>
                    <input type="text" name="Material" class="form-control" oninput="validateInput(this)" required>
                    <small class="form-text text-muted">Solo se permiten mayúsculas y sin caracteres especiales.</small>
                </div>

                <div class="form-group">
                    <label for="PuntosFG">Ingresa los puntos FG</label>
                    <input type="number" name="PuntosFG" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="PuntosFP">Ingresa los puntos FP</label>
                    <input type="number" name="PuntosFP" class="form-control" required>
                </div>

                <button type="button" class="btn btn-primary" id="submitForm">Subir Material</button>
            </form>
        </div>
    </div>
</div>

<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Materiales Reciclados</h1>
    <p class="mb-4">Lista de materiales reciclados.</p>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Materiales</h6>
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
                            <th>Material</th>
                            <th>Puntos FG</th>
                            <th>Puntos FP</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th>Material</th>
                            <th>Puntos FG</th>
                            <th>Puntos FP</th>
                            <th>Acciones</th>
                        </tr>
                    </tfoot>
                    <tbody id="materiales-table">
                        <!-- Aquí se llenarán los materiales con JavaScript -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="{{ secure_asset('public/js/axios.min.js') }}"></script>
<script>
    var userCedula = '{{ auth()->user()->cedula }}';
    agregarFuncionalidadBusqueda('searchInput', 'materiales-table');
    document.getElementById('submitForm').addEventListener('click', function() {
        var materialInput = document.querySelector('input[name="Material"]');
        var puntosFGInput = document.querySelector('input[name="PuntosFG"]');
        var puntosFPInput = document.querySelector('input[name="PuntosFP"]');

        // Verifica si los campos están llenos
        if (materialInput.value.trim() === '' || puntosFGInput.value.trim() === '' || puntosFPInput.value.trim() === '') {
            alert('Por favor, complete todos los campos antes de enviar el formulario.');
            return; // Detiene el proceso si los campos no están llenos
        }

        var formData = new FormData(document.getElementById('materialForm'));

        axios.post(`api/DMRC/${userCedula}`, formData)
            .then(function(response) {
                if (response.data.message) {
                    alert(response.data.message);
                    document.getElementById('materialForm').reset();
                    actualizarTablaMateriales();
                }
            })
            .catch(function(error) {
                console.error(error);
                alert('Error al subir el material');
            });
    });

    function actualizarTablaMateriales() {
        axios.get(`api/DMRCS/${userCedula}`)
            .then(function(response) {
                var materiales = response.data.data;
                var tableBody = document.getElementById('materiales-table');
                tableBody.innerHTML = '';

                materiales.forEach(function(material) {
                    var row = document.createElement('tr');
                    row.id = `material-${material.id}`;

                    var materialCell = document.createElement('td');
                    materialCell.textContent = material.Material;
                    row.appendChild(materialCell);

                    var puntosFGCell = document.createElement('td');
                    puntosFGCell.textContent = material.PuntosFG;
                    row.appendChild(puntosFGCell);

                    var puntosFPCell = document.createElement('td');
                    puntosFPCell.textContent = material.PuntosFP;
                    row.appendChild(puntosFPCell);

                    var eliminarCell = document.createElement('td');
                    var eliminarButton = document.createElement('button');
                    eliminarButton.className = 'btn btn-danger btn-sm';
                    eliminarButton.textContent = 'Eliminar';
                    eliminarButton.addEventListener('click', function() {
                        eliminarMaterial(material._id);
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

    function eliminarMaterial(id) {
        if (confirm('¿Estás seguro de que deseas eliminar este material?')) {
            axios.delete(`{{ secure_url('api/DMRC')}}/${id}/${userCedula}`)
                .then(function(response) {
                    if (response.data.message === "Registro eliminado correctamente") {
                        alert('Material eliminado con éxito');
                        actualizarTablaMateriales();
                    }
                })
                .catch(function(error) {
                    console.error(error);
                    alert('Error al eliminar el material');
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
    function validateInput(input) {
        // Expresión regular para validar que solo haya letras mayúsculas
        var regex = /^[A-Z\s]+$/;

        // Comprobar si el valor del campo cumple con la expresión regular
        if (!regex.test(input.value)) {
            // Si el valor no cumple con la expresión regular, limpiar el campo
            input.value = input.value.replace(/[^A-Z\s]+/g, '');
        }
    }
    // Llama a esta función al cargar la página para llenar la tabla inicialmente
    actualizarTablaMateriales();
</script>
@endsection
