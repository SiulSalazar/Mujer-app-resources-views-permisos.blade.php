@extends('index')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Formulario de Ingreso</h1>
    <p class="mb-4">En esta sección podrás ingresar nuevos íconos de perfil de reciclaje a la base de datos. Todos los campos deben estar llenos, y es responsabilidad del usuario ingresar la información correctamente.</p>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Formulario</h6>
        </div>
        <div class="card-body">

            <form id="iconForm" method="post" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label for="Icon">Selecciona un ícono</label>
                    <input type="file" name="Ruta" class="form-control-file" required>
                </div>

                <div class="form-group">
                    <label for="Icon">Nombre del ícono</label>
                    <input type="text" name="Icon" class="form-control" required>
                </div>

                <button type="button" class="btn btn-primary" id="submitForm">Subir Ícono</button>
            </form>
        </div>
    </div>
</div>
<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Íconos de Perfil de Reciclaje</h1>
    <p class="mb-4">Lista de íconos de perfil de reciclaje.</p>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Íconos</h6>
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
                            <th>Ícono</th>
                            <th>Nombre del Ícono</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th>Ícono</th>
                            <th>Nombre del Ícono</th>
                            <th>Acciones</th>
                        </tr>
                    </tfoot>
                    <tbody id="iconos-table">
                        <!-- Aquí se llenarán los íconos con JavaScript -->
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
        var iconInput = document.querySelector('input[name="Ruta"]');
        var nombreIconoInput = document.querySelector('input[name="Icon"]');

        if (iconInput.files.length === 0 || nombreIconoInput.value.trim() === '') {
            alert('Por favor, complete todos los campos antes de enviar el formulario.');
            return;
        }

        var formData = new FormData(document.getElementById('iconForm'));

        axios.post(`{{ secure_url('api/IPRC/' . auth()->user()->cedula) }}`, formData)
            .then(function(response) {
                if (response.data.result) {
                    alert('Ícono subido con éxito');
                    document.getElementById('iconForm').reset();
                    cargarIconos();
                }
            })
            .catch(function(error) {
                console.error(error);
                alert('Error al subir el ícono');
            });
    });
    agregarFuncionalidadBusqueda('searchInput', 'iconos-table');

    
    function cargarIconos() {
    axios.get(`{{ secure_url('api/IPRC/' . auth()->user()->cedula) }}`)
        .then(function(response) {
            var iconos = response.data;
            var tableBody = document.getElementById('iconos-table');
            tableBody.innerHTML = '';

            iconos.forEach(function(icono) {
                var row = document.createElement('tr');

                var imagenCell = document.createElement('td');
                var imagenLink = document.createElement('a'); // Cambio aquí
                imagenLink.href = 'storage/app/public/'+ icono.Ruta; // Se ajusta la ruta según la ubicación real de las imágenes
                imagenLink.target = '_blank';
                var imagen = document.createElement('img');
                imagen.src = 'storage/app/public/' + icono.Ruta; // Se ajusta la ruta según la ubicación real de las imágenes
                imagen.alt = 'Ícono Image';
                imagen.width = 100;
                imagenLink.appendChild(imagen); // Se añade la imagen al enlace
                imagenCell.appendChild(imagenLink); // Se añade el enlace al contenedor de la celda de la tabla
                row.appendChild(imagenCell);

                var nombreIconoCell = document.createElement('td');
                nombreIconoCell.textContent = icono.Icon;
                row.appendChild(nombreIconoCell);

                var accionesCell = document.createElement('td');
                var eliminarButton = document.createElement('button');
                eliminarButton.className = 'btn btn-danger btn-sm';
                eliminarButton.textContent = 'Eliminar';
                eliminarButton.addEventListener('click', function() {
                    eliminarIcono(icono._id);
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

    function eliminarIcono(id) {
        if (confirm('¿Estás seguro de que deseas eliminar este ícono?')) {
            axios.delete(`{{ secure_url('api/IPRC')}}/${id}/${userCedula}`)
                .then(function(response) {
                    if (response.data.message === 'Icon deleted successfully') {
                        alert('Ícono eliminado con éxito');
                        cargarIconos();
                    }
                })
                .catch(function(error) {
                    console.error(error);
                    alert('Error al eliminar el ícono');
                });
        }
    }

    cargarIconos();
</script>
@endsection