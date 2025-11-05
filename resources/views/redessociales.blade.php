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
                        <label for="nombre">Ingresa el nombre de la red social</label>
                        <input type="text" name="nombre" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="RedSocial">Redes sociales</label>
                        <select name="RedSocial" class="form-control" required>
                            <option value="WhatsApp">WhatsApp</option>
                            <option value="Facebook">Facebook</option>
                            <option value="TikTok">TikTok</option>
                            <option value="Instagram">Instagram</option>
                            <!-- Agrega más opciones según sea necesario -->
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="url">Ingresa el enlace perteneciente a la red social que ingresaste arriba</label>
                        <input type="url" name="url" class="form-control" required>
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
                                <th>Nombre</th>
                                <th>Red Social</th>
                                <th>Enlace</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>Nombre</th>
                                <th>Red Social</th>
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

    <!-- Modal de Edición -->
    <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Editar Red Social</h5>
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
                            <input type="text" id="edit-nombre" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="edit-redsocial">Red Social</label>
                            <select id="edit-redsocial" class="form-control" required>
                                <option value="WhatsApp">WhatsApp</option>
                                <option value="Facebook">Facebook</option>
                                <option value="TikTok">TikTok</option>
                                <option value="Instagram">Instagram</option>
                                <!-- Agrega más opciones según sea necesario -->
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="edit-url">Enlace</label>
                            <input type="url" id="edit-url" class="form-control" required>
                        </div>
                        <button type="button" id="saveChanges" class="btn btn-primary">Guardar Cambios</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ secure_asset('public/js/axios.min.js') }}"></script>
    <script>
        var userCedula = '{{ auth()->user()->cedula }}';
        agregarFuncionalidadBusqueda('searchInput', 'redes-table');
        // Función para manejar el envío del formulario de nuevo artículo
        document.getElementById('articuloForm').addEventListener('submit', function(event) {
            event.preventDefault(); // Evita que el formulario se envíe automáticamente

            var nombreInput = document.querySelector('[name="nombre"]');
            var redInput = document.querySelector('[name="RedSocial"]');
            var urlInput = document.querySelector('[name="url"]');

            if (redInput.value.trim() === '' || urlInput.value.trim() === '' || nombreInput.value.trim() === '') {
                alert('Por favor, completa todos los campos antes de enviar el formulario.');
                console.error('Formulario incompleto: Todos los campos son obligatorios.');
                return;
            }

            var formData = new FormData();
            formData.append('nombre', nombreInput.value);
            formData.append('RedSocial', redInput.value);
            formData.append('url', urlInput.value);

            axios.post(`{{ secure_url('/api/redessocial/' . auth()->user()->cedula) }}`, formData)
                .then(function(response) {
                    alert(response.data.message || 'Red social subida con éxito');
                    document.getElementById('articuloForm').reset(); // Limpia el formulario después de enviarlo
                    actualizarTablaRedesSociales(); // Actualiza la tabla de redes sociales
                })
                .catch(function(error) {
                    if (error.response && error.response.data) {
                        console.error('Error al subir la red social:', error.response.data);
                        if (error.response.data.errors) {
                            const errorMessages = Object.values(error.response.data.errors).flat().join('\n');
                            alert('Error al subir la red social:\n' + errorMessages);
                        } else {
                            alert('Error al subir la red social. Revisa la consola para más detalles.');
                        }
                    } else {
                        console.error('Error al subir la red social:', error);
                        alert('Error al subir la red social. Revisa la consola para más detalles.');
                    }
                });
        });

        function editarRedSocial(red) {
            $('#editModal').modal('show');

            document.getElementById('edit-id').value = red._id;
            document.getElementById('edit-nombre').value = red.nombre;
            document.getElementById('edit-redsocial').value = red.RedSocial;
            document.getElementById('edit-url').value = red.url;
        }

        document.getElementById('saveChanges').addEventListener('click', function() {
            var id = document.getElementById('edit-id').value;
            var nombre = document.getElementById('edit-nombre').value;
            var redSocial = document.getElementById('edit-redsocial').value;
            var url = document.getElementById('edit-url').value;

            axios.put(`{{ secure_url('api/redessocials') }}/${id}/${userCedula}`, {
                    nombre: nombre,
                    RedSocial: redSocial,
                    url: url
                })
                .then(function(response) {
                    $('#editModal').modal('hide');
                    actualizarTablaRedesSociales(); // Actualiza la tabla después de editar
                })
                .catch(function(error) {
                    console.error('Error al actualizar la red social:', error);
                    alert('Error al actualizar la red social. Revisa la consola para más detalles.');
                });
        });

        function actualizarTablaRedesSociales() {
            axios.get('{{ secure_url('api/redessocials') }}/' + userCedula)
                .then(function(response) {
                    var redes = response.data;
                    var tableBody = document.getElementById('redes-table');
                    tableBody.innerHTML = ''; // Limpia el contenido actual de la tabla

                    redes.forEach(function(red) {
                        var row = document.createElement('tr');

                        var nombreCell = document.createElement('td');
                        nombreCell.textContent = red.nombre;
                        row.appendChild(nombreCell);

                        var redCell = document.createElement('td');
                        redCell.textContent = red.RedSocial;
                        row.appendChild(redCell);

                        var urlCell = document.createElement('td');
                        urlCell.textContent = red.url;
                        row.appendChild(urlCell);

                        var accionesCell = document.createElement('td');

                        var eliminarButton = document.createElement('button');
                        eliminarButton.className = 'btn btn-danger btn-sm';
                        eliminarButton.innerHTML = '<i class="fas fa-trash"></i>';
                        eliminarButton.addEventListener('click', function() {
                            eliminarRedSocial(red._id);
                        });
                        accionesCell.appendChild(eliminarButton);

                        var editarButton = document.createElement('button');
                        editarButton.className = 'btn btn-warning btn-sm';
                        editarButton.innerHTML = '<i class="fas fa-edit"></i>';
                        editarButton.addEventListener('click', function() {
                            editarRedSocial(red);
                        });

                        accionesCell.appendChild(editarButton);
                        row.appendChild(accionesCell);

                        tableBody.appendChild(row);
                    });
                })
                .catch(function(error) {
                    console.error('Error al obtener las redes sociales:', error.response ? error.response.data : error);
                });
        }

        function eliminarRedSocial(id) {
            if (confirm('¿Estás seguro de que deseas eliminar esta red social?')) {
                axios.delete('{{ secure_url('api/redessocial') }}/' + id + '/' + userCedula)
                    .then(function(response) {
                        if (response.data.message === 'Red social eliminada correctamente') {
                            alert('Red social eliminada con éxito');
                            actualizarTablaRedesSociales(); // Actualiza la tabla después de eliminar la red social
                        } else {
                            alert('Error al eliminar la red social');
                        }
                    })
                    .catch(function(error) {
                        console.error('Error al eliminar la red social:', error.response ? error.response.data : error);
                        alert('Error al eliminar la red social. Revisa la consola para más detalles.');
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
        actualizarTablaRedesSociales();
    </script>
@endsection
