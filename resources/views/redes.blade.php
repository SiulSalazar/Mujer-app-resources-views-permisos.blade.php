@extends('index')

@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-2 text-gray-800">Formulario de Ingreso</h1>
        <p class="mb-4">En esta sección podrás ingresar redes sociales a la base de datos. Ten en cuenta que todos los
            campos deben estar llenos y es completa responsabilidad del usuario que ingrese la información.</p>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Formulario</h6>
            </div>
            <div class="card-body">
                <form id="articuloForm" method="post">
                    @csrf

                    <div class="form-group">
                        <label for="Red">Redes sociales</label>
                        <select name="Red" class="form-control">
                            <option value="WhatsApp">WhatsApp</option>
                            <option value="Facebook">Facebook</option>
                            <option value="TikTok">TikTok</option>
                            <option value="Instagram">Instagram</option>
                            <!-- Agrega más opciones según sea necesario -->
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="Enlace">Ingresa el enlace perteneciente a la red social que ingresaste arriba</label>
                        <input type="text" name="Enlace" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Subir Red social</button>
                </form>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <h1 class="h3 mb-2 text-gray-800">Redes Sociales Ingresadas</h1>
        <p class="mb-4">Lista de Redes Sociales.</p>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Redes Sociales</h6>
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
                                <th>Red</th>
                                <th>Enlace</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>Red</th>
                                <th>Enlace</th>
                                <th>Acciones</th>
                            </tr>
                        </tfoot>
                        <tbody id="redes-table">
                            <!-- Aquí se llenarán las redes sociales con JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ secure_asset('public/js/axios.min.js') }}"></script>
    <script>
        var userCedula = '{{ auth()->user()->cedula }}';
        document.getElementById('articuloForm').addEventListener('submit', function(event) {
            event.preventDefault(); // Evita que el formulario se envíe automáticamente

            var redInput = document.querySelector('[name="Red"]');
            var enlaceInput = document.querySelector('[name="Enlace"]');

            // Verifica si los campos están llenos
            if (redInput.value.trim() === '' || enlaceInput.value.trim() === '') {
                alert('Por favor, completa todos los campos antes de enviar el formulario.');
                return;
            }

            // Crea un objeto FormData con los datos del formulario
            var formData = new FormData();
            formData.append('Red', redInput.value);
            formData.append('Enlace', enlaceInput.value);

            // Envía los datos del formulario al servidor usando Axios
            axios.post(`{{ secure_url('/api/red/' . auth()->user()->cedula) }}`, formData)
                .then(function(response) {
                    if (response.data.message) {
                        alert(response.data.message);
                        document.getElementById('articuloForm')
                    .reset(); // Limpia el formulario después de enviarlo
                        actualizarTablaRedesSociales(); // Actualiza la tabla de redes sociales
                    } else {
                        alert('Red social subida con exito');
                        actualizarTablaRedesSociales();
                    }
                })
                .catch(function(error) {
                    console.error(error);
                    alert('Error al subir la red social');
                });
        });

        function actualizarTablaRedesSociales() {
            axios.get('{{ secure_url('api/redes') }}/' + userCedula)
                .then(function(response) {
                    var redes = response.data.result;
                    var tableBody = document.getElementById('redes-table');
                    tableBody.innerHTML = ''; // Limpia el contenido actual de la tabla

                    redes.forEach(function(red) {
                        var row = document.createElement('tr');

                        var redCell = document.createElement('td');
                        redCell.textContent = red.Red;
                        row.appendChild(redCell);

                        var enlaceCell = document.createElement('td');
                        enlaceCell.textContent = red.Enlace;
                        row.appendChild(enlaceCell);

                        var accionesCell = document.createElement('td');
                        var eliminarButton = document.createElement('button');
                        eliminarButton.className = 'btn btn-danger btn-sm';
                        eliminarButton.textContent = 'Eliminar';
                        eliminarButton.addEventListener('click', function() {
                            eliminarRedSocial(red._id);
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

        function eliminarRedSocial(id) {
            if (confirm('¿Estás seguro de que deseas eliminar esta red social?')) {
                axios.delete('{{ secure_url('api/red') }}/' + id + '/' + userCedula)
                    .then(function(response) {
                        if (response.data.message === 'Red social eliminada correctamente') {
                            alert('Red social eliminada con éxito');
                            actualizarTablaRedesSociales(); // Actualiza la tabla después de eliminar la red social
                        } else {
                            alert('red social eliminada');

                            actualizarTablaRedesSociales();
                        }
                    })
                    .catch(function(error) {
                        console.error(error);
                        alert('Error al eliminar la red social');
                    });
            }
        }

        // Llama a esta función al cargar la página para llenar la tabla inicialmente
        actualizarTablaRedesSociales();
    </script>
@endsection
