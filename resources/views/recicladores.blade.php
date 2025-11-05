@extends('index')

@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-2 text-gray-800">Formulario de Ingreso</h1>
        <p class="mb-4">En esta sección podrás ingresar eventos de arte reciclaje. Asegúrate de completar todos los campos
            correctamente.</p>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Formulario</h6>
            </div>
            <div class="card-body">
                <form id="eventoForm">
                    @csrf
                    <div class="form-group">
                        <label for="ci">Cedula de Identidad</label>
                        <input type="text" name="ci" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="nombre">Nombre</label>
                        <input type="text" name="nombre" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="apellido">Apellido</label>
                        <input type="text" name="apellido" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="asociacion">Asociacion</label>
                        <select name="asociacion" class="form-control" required>
                            <option value="">Seleccione una opción</option>
                            <option value="Manos que limpian">Asociación de Recicladores de Base Manos que limpian</option>
                            <option value="San Gerónimo">Cooperativa de Manejo Integral de la Basura San Gerónimo</option>
                            <option value="El Chavo">Asociación de Recicladores Centro Urbano El Chavo</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="foto">Seleccione la foto</label>
                        <input type="file" name="foto" class="form-control-file" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Subir Evento</button>
                </form>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <h1 class="h3 mb-2 text-gray-800">Eventos de Arte Reciclaje</h1>
        <p class="mb-4">Lista de eventos de arte reciclaje.</p>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Eventos</h6>
            </div>
            <div class="card-body">

                <!-- Agregar instrucciones y select box de asociaciones -->
                <div class="row mb-3">
                    <div class="col-lg-6">
                        <label for="asociacionSelect">Selecciona una asociación para generar el reporte de
                            recicladores:</label>
                        <div class="input-group">
                            <select id="asociacionSelect" class="form-control">
                                <option value="">Seleccione una asociación</option>
                                <option value="Manos que limpian">Asociación de Recicladores de Base Manos que limpian
                                </option>
                                <option value="San Gerónimo">Cooperativa de Manejo Integral de la Basura San Gerónimo
                                </option>
                                <option value="El Chavo">Asociación de Recicladores Centro Urbano El Chavo</option>
                            </select>
                            <div class="input-group-append">
                                <button id="generarReporteBtn" class="btn btn-primary" type="button">Generar
                                    Reporte</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Agregar instrucciones y select box de sectores -->
                <div class="row mb-3">
                    <div class="col-lg-6">
                        <label for="sectorSelect">Selecciona un sector para generar el reporte de solicitudes:</label>
                        <div class="input-group">
                            <select id="sectorSelect" class="form-control">
                                <option value="">Seleccione un sector</option>
                                <!-- Aquí puedes incluir las opciones de sectores que desees -->
                                <option value="Manos que Limpian Zona 1">Manos que Limpian Zona 1</option>
                                <option value="Manos que Limpian Zona 2">Manos que Limpian Zona 2</option>
                                <option value="Manos que Limpian Zona 3">Manos que Limpian Zona 3</option>
                                <option value="El Chavo Zona 4">El Chavo Zona 4</option>
                                <option value="El Chavo Zona 5">El Chavo Zona 5</option>
                                <option value="San Gerónimo Zona 6">San Gerónimo Zona 6</option>
                                <option value="San Gerónimo Zona 7">San Gerónimo Zona 7</option>
                                <option value="Manos que Limpian Zona 9">Manos que Limpian Zona 9</option>
                            </select>
                            <div class="input-group-append">
                                <button id="generarReporteSolicitudesBtn" class="btn btn-primary" type="button">Generar
                                    Reporte de Solicitudes</button>
                            </div>
                        </div>
                    </div>
                </div>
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
                                <th>CI</th>
                                <th>Nombre</th>
                                <th>Apellido</th>
                                <th>Foto</th>
                                <th>Asociacion</th>
                                <th>QR</th>
                                <th>PDF</th>
                                <th>Eliminar</th>
                                <th>Editar</th>
                            </tr>
                        </thead>

                        <tbody id="eventos-table">
                            <!-- Aquí se llenarán los eventos con JavaScript -->
                        </tbody>
                    </table>
                    <!-- Paginador -->
                <div id="pagination" class="mt-4"></div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal para editar reciclador -->
    <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Editar Reciclador</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="editForm" enctype="multipart/form-data">
                        <input type="hidden" id="edit-id" name="id">

                        <div class="form-group">
                            <label for="edit-nombre">Nombre</label>
                            <input type="text" class="form-control" id="edit-nombre" name="nombre" required>
                        </div>

                        <div class="form-group">
                            <label for="edit-apellido">Apellido</label>
                            <input type="text" class="form-control" id="edit-apellido" name="apellido" required>
                        </div>

                        <div class="form-group">
                            <label for="edit-asociacion">Asociación</label>
                            <select class="form-control" id="edit-asociacion" name="asociacion" required>
                                <option value="">Seleccione una opción</option>
                                <option value="Manos que limpian">Manos que limpian</option>
                                <option value="San Gerónimo">San Gerónimo</option>
                                <option value="El Chavo">El Chavo</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="edit-codigot">Código</label>
                            <input type="text" class="form-control" id="edit-codigot" name="codigot" required
                                maxlength="4">
                        </div>

                        <div class="form-group">
                            <label for="edit-foto">Foto</label>
                            <input type="file" class="form-control-file" id="edit-foto" name="foto"
                                accept="image/*">
                        </div>

                        <button type="button" class="btn btn-primary" id="saveChanges">Guardar cambios</button>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <script src="{{ secure_asset('public/js/axios.min.js') }}"></script>
    <script>
        var userCedula = '{{ auth()->user()->cedula }}';
        document.getElementById('eventoForm').addEventListener('submit', function(event) {
            event.preventDefault(); // Evita que el formulario se envíe automáticamente

            var formData = new FormData(this); // Crea un objeto FormData con los datos del formulario

            // Envía los datos del formulario al servidor usando Axios
            axios.post(`{{ secure_url('api/ReciRC/' . auth()->user()->cedula) }}`, formData)
                .then(function(response) {
                    if (response.data.message) {
                        alert(response.data.message);
                        document.getElementById('eventoForm')
                            .reset(); // Limpia el formulario después de enviarlo
                        cargarEventos(); // Actualiza la tabla de eventos
                    }
                })
                .catch(function(error) {
                    console.error(error);
                    if (error.response) {
                        // El servidor respondió con un código de error
                        alert('Error ' + error.response.status + ': ' + error.response.data.error);
                    } else if (error.request) {
                        // La solicitud se realizó pero no se recibió respuesta del servidor
                        alert('No se recibió respuesta del servidor. Inténtalo de nuevo más tarde.');
                    } else {
                        // Ocurrió un error al configurar la solicitud
                        alert('Error al enviar la solicitud. Inténtalo de nuevo más tarde.');
                    }
                });
        });

        function generarCarnetPDF(usuarioId) {
            // Mostrar alerta de "Cargando"
            var loadingAlert = alert('Generando PDF. Por favor, espera...');

            // Realizar solicitud al servidor para generar el PDF
            axios.get(`{{ secure_url('api/ReciRC/generarPDF/') }}/${usuarioId}`)
                .then(function(response) {
                    // Eliminar la alerta de "Cargando" después de que se complete la solicitud


                    // Abrir el PDF generado en una nueva ventana
                    window.open(`{{ secure_url('api/ReciRC/generarPDF//') }}/${usuarioId}`, '_blank');
                })
                .catch(function(error) {
                    console.error(error);
                    // En caso de error, mostrar una alerta
                    alert('Error al generar el PDF del carnet');
                    // Cerrar la alerta de "Cargando" en caso de error
                    loadingAlert.close();
                });
        }

        //let eventosPorPagina = 10; // Número máximo de eventos por página
        let paginaActual = 1; // Página inicial

        function cargarEventos() {
            axios.get(`{{ secure_url('/api/ReciRC/' . auth()->user()->cedula) }}?page=${paginaActual}`)
                .then(function(response) {
                    // Accede a la data y la paginación
                    var eventos = response.data.result.data; // Accede a los eventos
                    var totalPaginas = response.data.result.last_page; // Total de páginas desde la paginación
                    mostrarEventos(eventos, paginaActual);
                    crearPaginador(totalPaginas);
                })
                .catch(function(error) {
                    console.error(error);
                });
        }

        function mostrarEventos(eventos, pagina) {
            var tableBody = document.getElementById('eventos-table');
            tableBody.innerHTML = ''; // Limpiar la tabla antes de agregar datos

            // Recorre los eventos y crea filas
            eventos.forEach(function(evento) {
                var row = document.createElement('tr');

                var ciCell = document.createElement('td');
                ciCell.textContent = evento.cr;
                row.appendChild(ciCell);

                var nombreCell = document.createElement('td');
                nombreCell.textContent = evento.nombre;
                row.appendChild(nombreCell);

                var apellidoCell = document.createElement('td');
                apellidoCell.textContent = evento.apellido;
                row.appendChild(apellidoCell);

                var fotoCell = document.createElement('td');
                var fotoLink = document.createElement('a');
                var fotoImage = document.createElement('img');
                fotoLink.href = 'storage/app/public/' + evento.foto;
                fotoLink.target = '_blank';
                fotoImage.src = 'storage/app/public/' + evento.foto;
                fotoImage.alt = 'Foto';
                fotoImage.width = 100;
                fotoLink.appendChild(fotoImage);
                fotoCell.appendChild(fotoLink);
                row.appendChild(fotoCell);

                var asociacionCell = document.createElement('td');
                asociacionCell.textContent = evento.asociacion;
                row.appendChild(asociacionCell);

                var qrCell = document.createElement('td');
                var qrLink = document.createElement('a');
                var qrImage = document.createElement('img');
                qrLink.href = 'storage/app/public/' + evento.qr;
                qrLink.target = '_blank';
                qrImage.src = 'storage/app/public/' + evento.qr;
                qrImage.alt = 'QR Code';
                qrImage.width = 100;
                qrLink.appendChild(qrImage);
                qrCell.appendChild(qrLink);
                row.appendChild(qrCell);

                // Botón para generar PDF
                var generarPDFCell = document.createElement('td');
                var generarPDFButton = document.createElement('button');
                generarPDFButton.className = 'btn btn-primary btn-sm';
                generarPDFButton.textContent = 'Generar PDF';
                generarPDFButton.addEventListener('click', function() {
                    generarCarnetPDF(evento._id);
                });
                generarPDFCell.appendChild(generarPDFButton);
                row.appendChild(generarPDFCell);

                // Botón para eliminar evento
                var eliminarCell = document.createElement('td');
                var eliminarButton = document.createElement('button');
                eliminarButton.className = 'btn btn-danger btn-sm';
                eliminarButton.innerHTML = '<i class="fas fa-trash"></i>';
                eliminarButton.addEventListener('click', function() {
                    eliminarEvento(evento._id);
                });
                eliminarCell.appendChild(eliminarButton);
                row.appendChild(eliminarCell);

                // Botón para editar red social
                var editarCell = document.createElement('td');
                var editarButton = document.createElement('button');
                editarButton.className = 'btn btn-warning btn-sm';
                editarButton.innerHTML = '<i class="fas fa-edit"></i>';
                editarButton.addEventListener('click', function() {
                    editarRedSocial(evento);
                });
                editarCell.appendChild(editarButton);
                row.appendChild(editarCell);

                tableBody.appendChild(row);
            });
        }

        function crearPaginador(totalPaginas) {
            var paginationDiv = document.getElementById('pagination');
            paginationDiv.innerHTML = ''; // Limpiar el paginador antes de agregar nuevas páginas

            // Crear botones de paginación
            for (var i = 1; i <= totalPaginas; i++) {
                var button = document.createElement('button');
                button.textContent = i;
                button.className = 'btn btn-secondary btn-sm m-1';
                if (i === paginaActual) {
                    button.classList.add('active'); // Marcar la página actual
                }
                button.addEventListener('click', function() {
                    paginaActual = parseInt(this.textContent);
                    cargarEventos(); // Cargar la nueva página de eventos
                });
                paginationDiv.appendChild(button);
            }
        }
        let currentRecicladorId = null; // Variable para almacenar el ID del reciclador

        function editarRedSocial(reciclador) {
            $('#editModal').modal('show');

            // Configurar los valores en el formulario
            document.getElementById('edit-nombre').value = reciclador.nombre;
            document.getElementById('edit-apellido').value = reciclador.apellido;
            document.getElementById('edit-asociacion').value = reciclador.asociacion;
            document.getElementById('edit-codigot').value = reciclador.codigot;
            document.getElementById('edit-foto').value = ''; // Limpiar el campo de foto

            // Guardar el ID del reciclador en la variable
            currentRecicladorId = reciclador._id;
        }

        document.getElementById('saveChanges').addEventListener('click', function() {
            if (currentRecicladorId === null) {
                alert('No se ha seleccionado ningún reciclador.');
                return;
            }

            var nombre = document.getElementById('edit-nombre').value;
            var apellido = document.getElementById('edit-apellido').value;
            var asociacion = document.getElementById('edit-asociacion').value;
            var codigot = document.getElementById('edit-codigot').value;
            var foto = document.getElementById('edit-foto').files[0]; // Obtener el archivo de foto

            var formData = new FormData();
            formData.append('nombre', nombre);
            formData.append('apellido', apellido);
            formData.append('asociacion', asociacion);
            formData.append('codigot', codigot);
            if (foto) {
                formData.append('foto', foto);
            }

            axios.post(`api/ReciRCedit/${currentRecicladorId}/${userCedula}`, formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    }
                })
                .then(function(response) {
                    if (response.data.message === 'Reciclador actualizado correctamente') {
                        alert('Reciclador actualizado con éxito');
                        $('#editModal').modal('hide');
                        cargarEventos(); // Actualiza la tabla después de editar
                    }
                })
                .catch(function(error) {
                    console.error(error);
                    alert('Error al actualizar el reciclador');
                });
        });



        function eliminarEvento(id) {
            if (confirm('¿Estás seguro de que deseas eliminar este evento de arte reciclaje?')) {
                axios.delete(`{{ secure_url('api/ReciRC') }}/${id}/${userCedula}`)
                    .then(function(response) {
                        if (response.data.message === 'Evento eliminado correctamente') {
                            alert('Evento eliminado con éxito');
                            cargarEventos(); // Actualiza la tabla después de eliminar el evento
                        }
                    })
                    .catch(function(error) {
                        console.error(error);
                        alert('Error al eliminar el evento de arte reciclaje');
                    });
            }
        }

        agregarFuncionalidadBusqueda('searchInput', 'eventos-table');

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

        document.getElementById('generarReporteBtn').addEventListener('click', function() {
            var asociacionSeleccionada = document.getElementById('asociacionSelect').value;

            if (asociacionSeleccionada) {
                // Llama a la API para generar el reporte en PDF
                axios.get(`{{ secure_url('api/ReciRCRT/reportes') }}/${asociacionSeleccionada}`)
                    .then(function(response) {
                        // Abrir el PDF generado en una nueva ventana
                        window.open(`{{ secure_url('api/ReciRCRT/reportes') }}/${asociacionSeleccionada}`,
                            '_blank');
                    })
                    .catch(function(error) {
                        console.error(error);
                        alert(
                            'Error al generar el reporte en PDF, posiblemente no existan recicladores de esa asociacion registrados'
                        );
                    });
            } else {
                alert('Por favor, selecciona una asociación antes de generar el reporte');
            }
        });
        document.getElementById('generarReporteSolicitudesBtn').addEventListener('click', function() {
            var sectorSeleccionado = document.getElementById('sectorSelect').value;

            if (sectorSeleccionado) {
                // Llama a la API para generar el reporte de solicitudes en PDF
                axios.get(`{{ secure_url('api/ReciSCRT/reportes') }}/${sectorSeleccionado}`)
                    .then(function(response) {
                        // Abre el PDF generado en una nueva ventana
                        window.open(`{{ secure_url('api/ReciSCRT/reportes') }}/${sectorSeleccionado}`,
                            '_blank');
                    })
                    .catch(function(error) {
                        console.error(error);
                        alert(
                            'Error al generar el reporte en PDF, posiblemente no existan solicitudes de esa asociacion registrados'
                        );
                    });
            } else {
                alert('Por favor, selecciona un sector antes de generar el reporte de solicitudes');
            }
        });
        cargarEventos(); // Llama a esta función al cargar la página para llenar la tabla inicialmente
    </script>
@endsection
