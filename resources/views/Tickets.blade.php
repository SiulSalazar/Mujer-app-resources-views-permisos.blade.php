@extends('index')

@section('content')

<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Admin</h1>
    <p class="mb-4">En esta sección podrás gestionar todo lo relacionado con las peticiones a soporte.</p>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Opciones</h6>
        </div>
        <div class="card-body">
            
            <form id="permisosForm" method="post">
                @csrf
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalFuncionarios">Agregar Funcionario</button>
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modulosModal">Agregar Modulo</button>
            </form>
        </div>
    </div>
</div>

<!-- Modal para agregar funcionarios -->
<div class="modal fade" id="modalFuncionarios" tabindex="-1" role="dialog" aria-labelledby="modalFuncionariosLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalFuncionariosLabel">Agregar Funcionario</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="agregarFuncionarioForm" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="cedula">Cédula</label>
                        <input type="text" class="form-control" id="cedula" name="cedula" required>
                    </div>
                    <div class="form-group">
                        <label for="nombres">Nombres</label>
                        <input type="text" class="form-control" id="nombres" name="nombres" required>
                    </div>
                    <div class="form-group">
                        <label for="apellidos">Apellidos</label>
                        <input type="text" class="form-control" id="apellidos" name="apellidos" required>
                    </div>
                    <div class="form-group">
                        <label for="usuario_egob">Usuario e-gob</label>
                        <input type="text" class="form-control" id="usuario_egob" name="usuario_egob" required>
                    </div>
                    <div class="form-group">
                        <label for="firma">Firma Digital (.p12)</label>
                        <input type="file" class="form-control" id="firma" name="firma" accept=".p12">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary" id="agregarFuncionarioBtn">Agregar Funcionario</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal para crear un módulo nuevo -->
<div class="modal fade" id="modulosModal" tabindex="-1" role="dialog" aria-labelledby="modulosModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modulosModalLabel">Agregar Módulo</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="modulosForm">
                    <div class="form-group">
                        <label for="nombreModulo">Nombre</label>
                        <input type="text" class="form-control" id="nombreModulo" name="nombreModulo" required>
                    </div>
                    <div class="form-group">
                        <label for="interfazModulo">Interfaz</label>
                        <select class="form-control" id="interfazModulo" name="interfazModulo" required>
                            <option value="">Seleccione</option>
                            <!-- Opciones dinámicas -->
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary" id="agregarModuloBtn">Agregar Módulo</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal para actualizar firma -->
<div class="modal fade" id="firmaModal" tabindex="-1" role="dialog"
    aria-labelledby="firmaModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="firmaModalLabel">Actualizar Firma Digital</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="actualizarFirmaForm" enctype="multipart/form-data">
                    <div class="form-group">
                        <input type="hidden" id="cedulaFuncionario" name="cedulaFuncionario" value="{{ auth()->user()->cedula }}"> <!-- aquí guardamos la cédula -->
                        <input type="hidden" id="estadoFirma" name="estadoFirma" value="actualizado"> <!-- aquí guardamos el estado actual -->
                        <input type="hidden" id="firmaActual" name="firmaActual" value=""> <!-- aquí guardamos la firma actual -->
                    </div>
                    <div class="form-group">
                        <label for="">Por favor, revise la veracidad de la información antes de continuar.</label>
                        <label for="">Una vez que haya verificado, presione el botón "Actualizar Firma".</label>
                        <label for="">En el caso de que la información no sea correcta, por favor rechace la operación.</label>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary" id="actualizarFirmaBtn">Actualizar Firma</button>
                <button type="button" class="btn btn-danger" id="rechazarFirmaBtn">Rechazar Firma</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal para mostrar contraseñas nueva -->
<div class="modal fade" id="contraseniaModal" tabindex="-1" role="dialog" aria-labelledby="contraseniaModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="contraseniaModalLabel">Contraseña Nueva</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="mostrarContraseniaForm">
                    <div class="form-group">
                        <label for="cedulaContrasenia">Cédula del Funcionario</label>
                        <input type="text" class="form-control" id="cedulaContrasenia" name="cedulaContrasenia" readonly>
                    </div>
                    <div class="form-group">
                        <label for="nuevaContrasenia">Contraseña Nueva</label>
                        <input type="text" class="form-control" id="nuevaContrasenia" name="nuevaContrasenia" readonly>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary" id="mostrarContraseniaBtn">Actualizar Contraseña</button>
                <button type="button" class="btn btn-danger" id="rechazarContraseniaBtn">Rechazar Contraseña</button>
            </div>
        </div>
    </div>
</div>


<!-- Modal para actualizar ticket -->
<div class="modal fade" id="actualizarTicketModal" tabindex="-1" role="dialog" aria-labelledby="actualizarTicketModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="actualizarTicketModalLabel">Actualizar Ticket</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="actualizarTicketForm">
                    <input type="hidden" id="ticketId" name="ticketId">
                    <!-- Aquí puedes agregar más campos para actualizar el ticket -->
                    <div class="form-group">
                        <label for="actualizacionDescripcion">Descripción de la Actualización</label>
                        <textarea class="form-control" id="actualizacionDescripcion" name="actualizacionDescripcion" rows="3"></textarea>
                    </div>
                    <div id="album" class="d-flex flex-wrap gap-2"></div>
                    <div class="form-group">
                        <label for="nuevasImagenes">Agregar Nuevas Imágenes</label>
                        <input type="file" class="form-control" id="nuevasImagenes" name="nuevasImagenes[]" accept="image/*" multiple>
                    </div>
                    <div class="form-group">
                        <label for="estadoTicket">Estado del Ticket</label>
                        <input type="checkbox" id="estadoTicket" name="estadoTicket" value="resuelto"> Marcar como Resuelto
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary" id="guardarCambiosBtn">Guardar Cambios</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal para mostrar historial del ticket -->
<div class="modal fade" id="historialModal" tabindex="-1" role="dialog" aria-labelledby="historialModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="historialModalLabel">Historial del Ticket</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="historialContent">
                <!-- Aquí se cargará el historial dinámicamente -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal de mensajes -->
<div class="modal fade" id="mensajesModal" tabindex="-1" aria-labelledby="mensajesModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg"> <!-- modal-lg = más ancho -->
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="mensajesModalLabel">Mensajes del Ticket</h5>
        <button type="button" class="btn-close" data-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <!-- Contenedor donde se listan los mensajes -->
        <div id="mensajesContainer" style="max-height: 300px; overflow-y:auto;">
          <!-- Aquí se inyectan los mensajes con JS -->
        </div>

        <hr>

        <!-- Input para nuevo mensaje -->
        <div class="input-group">
          <input type="text" class="form-control" id="nuevoMensaje" placeholder="Escribe un mensaje...">
          <button class="btn btn-primary" type="button" id="enviarMensaje">Enviar</button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Tablas de tickets -->
<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Tablas de gestion</h1>
    <p class="mb-4">A continuación puede escoger la tabla que desea visualizar.</p>
    <div class="form-group">
        <label for="filtroSeccion">Filtrar por sección:</label>
        <select id="filtroSeccion" class="form-control">
            <option value="">Seleccione una opción</option>
            <option value="Funcionarios">Funcionarios</option>
            <option value="Tickets">Tickets</option>
            <option value="Todos">Todos</option>
        </select>
    </div>
</div>


<!-- Tabla de gestion de funcionarios -->
<div class="card shadow mb-4" id="cardFuncionarios" style="display:none;">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Funcionarios</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTableFuncionarios" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Cédula</th>
                        <th>Nombres</th>
                        <th>Apellidos</th>
                        <th>Usuario e-gob</th>
                        <th>Firma</th>
                        <th>Contraseña</th>
                    </tr> 
                </thead>
                <tbody id="dataTableBodyFuncionarios">
                    <!-- Aquí se agregarán las filas de la tabla dinámicamente -->
                </tbody>
            </table>
        </div>
        <div id="paginacionFuncionarios" class="mt-2"></div>
    </div>
</div>

<!-- Tabla de gestion de tickets -->
<div class="card shadow mb-4" id="cardTickets" name="cardTickets" style="display:none;">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Tickets</h6>
    </div>
    <div class="card-body">
        <div class="container-fluid">
        <h1 class="h3 mb-2 text-gray-800">Tablas de tickets</h1>
        <p class="mb-4">A continuación puede escoger la tabla que desea visualizar según su estado.</p>
        <div class="form-group">
            <label for="filtroEstado">Filtrar por estado:</label>
            <select id="filtroEstado" class="form-control" onchange="tablaDatosTickets(1, this.value)">
                <option value="">Seleccione una opción</option>
                <option value="pendiente">Pendientes</option>
                <option value="resuelto">Resueltos</option>
                <option value="Todos">Todos</option>
            </select>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTableTickets" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Funcionario Solicitante</th>
                        <th>Estado</th>
                        <th>Módulo</th>
                        <th>Descripción</th>
                        <th>Acciones</th>
                        <th>Historial</th>
                        <th>Fecha de Creación</th>
                        <th>Última Actualización</th>
                        <th>Mensajes</th>
                    </tr>
                </thead>
                <tbody id="dataTableBodyTickets">
                    <!-- Aquí se agregarán las filas de la tabla dinámicamente -->
                </tbody>
            </table>
        </div>
        <div id="paginacionTickets" class="mt-2"></div>
    </div>
</div>


<script>
    

// -------------------------------------------- Funciones --------------------------------------


function cargarTablaSeccion() {
    const filtro = document.getElementById('filtroSeccion').value;
    const cardFuncionarios = document.getElementById('cardFuncionarios');
    const cardTickets = document.getElementById('cardTickets');

    if (filtro === 'Funcionarios') {
        cardFuncionarios.style.display = 'block';
        cardTickets.style.display = 'none';
        tablaDatosFuncionarios(1);
    } else if (filtro === 'Tickets') {
        cardFuncionarios.style.display = 'none';
        cardTickets.style.display = 'block';
        tablaDatosTickets(1);
    } else if (filtro === 'Todos') {
        cardFuncionarios.style.display = 'block';
        cardTickets.style.display = 'block';
        tablaDatosFuncionarios(1);
        tablaDatosTickets(1);
    } else {
        cardFuncionarios.style.display = 'none';
        cardTickets.style.display = 'none';
    }
}


function tablaDatosFuncionarios(page = 1) {
    axios.get(`{{ secure_url('api/funcionarios1') }}?page=${page}`)
        .then(async response => {
            const funcionarios = response.data.data || response.data; 
            const paginacion = response.data;

            const tbody = document.getElementById('dataTableBodyFuncionarios');
            tbody.innerHTML = '';

            for (const func of funcionarios) {
                // Consultar si tiene petición pendiente en la colección "firmas"
                let tienePendienteFirma = func.tiene_peticion || false;
                let tienePendienteContrasenia = func.tiene_contrasenia || false;

                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${func.cedula || ''}</td>
                    <td>${func.nombres || ''}</td>
                    <td>${func.apellidos || ''}</td>
                    <td>${func.usuario_egob || ''}</td>
                    <td>
                    ${func.tiene_peticion 
                        ? `<i class="bi bi-bell-fill text-warning"
                            style="cursor:pointer; font-size:1rem;"
                            data-toggle="modal"
                            data-target="#firmaModal"
                            onclick="atenderFirma('${func.cedula}', '${func.firma}')">
                            </i>`  // campana llena si hay petición pendiente
                        : `<i class="bi bi-bell"></i>`       // campana vacía si no hay petición
                    }
                    </td>
                    <td>
                        ${tienePendienteContrasenia 
                        ? `<i class="bi bi-bell-fill text-warning"
                            style="cursor:pointer; font-size:1rem;"
                            data-toggle="modal"
                            data-target="#contraseniaModal"
                            onclick="atenderContrasenia('${func.cedula}')">
                            </i>`  // campana llena si hay petición pendiente
                            : `<i class="bi bi-bell"></i>`       // campana vacía si no hay petición
                        }
                    </td>
                `;
                tbody.appendChild(tr);
            }

            crearPaginacion(paginacion, 'funcionarios');

        })
        .catch(error => {
            console.error('Error cargando funcionarios:', error);
        });
}

function atenderFirma(cedula) {
  axios.get(`{{ secure_url('api/firmas1') }}/${cedula}`)
    .then(res => {
      const filename = res.data.ruta_firma; // "firmas/archivo.p12"
      // llamas a tu endpoint de descarga:
      return axios.get(`{{ secure_url('api/storage/app/public') }}/${filename}`, { responseType: 'blob' })
        .then(response => ({ response, filename }));
    })
    .then(({ response, filename }) => {
      const blob = new Blob([response.data], { type: response.headers['content-type'] });
      const url = URL.createObjectURL(blob);
      const link = document.createElement('a');
      link.href = url;
      link.download = filename.split('/').pop();
      link.click();

      document.getElementById('firmaActual').value = filename;
    })
    .catch(err => console.error(err));
}


function atenderContrasenia(cedula) {

    axios.get(`{{ secure_url('api/contrasenia') }}/${cedula}`)
        .then(res => {
            document.getElementById('cedulaContrasenia').value = cedula;
            document.getElementById('nuevaContrasenia').value = res.data.contrasenia_nueva || 'N/A';
            $('#contraseniaModal').modal('show');
        })
        .catch(err => console.error(err));

}


async function tablaDatosTickets(page = 1, estado = '') {
    try {
        const [ticketsResponse, modulosResponse] = await Promise.all([
            axios.get(`{{ secure_url('api/ticketsTabla') }}?page=${page}&estado=${estado}`),
            axios.get(`{{ secure_url('api/modulos1') }}`)
        ]);

        const tickets = ticketsResponse.data.data || ticketsResponse.data; 
        const paginacion = ticketsResponse.data;
        const modulos = modulosResponse.data || [];

        const tbody = document.getElementById('dataTableBodyTickets');
        tbody.innerHTML = '';

        for (const ticket of tickets) {
            const fechaFormateada = ticket.created_at 
                ? new Date(ticket.created_at).toLocaleDateString('es-EC', { year: 'numeric', month: 'long', day: 'numeric' })
                : 'N/A';
            const horaFormateada = ticket.created_at 
                ? new Date(ticket.created_at).toLocaleTimeString('es-EC', { hour: '2-digit', minute: '2-digit' })
                : '';

            const fechaActualizacionFormateada = ticket.updated_at 
                ? new Date(ticket.updated_at).toLocaleDateString('es-EC', { year: 'numeric', month: 'long', day: 'numeric' })
                : 'N/A';
            const horaActualizacionFormateada = ticket.updated_at 
                ? new Date(ticket.updated_at).toLocaleTimeString('es-EC', { hour: '2-digit', minute: '2-digit' })
                : '';

            const funcionario = ticket.funcionario || 'N/A';
            const estadoTicket = ticket.estado || 'N/A';
            
            let modulo = 'N/A';
            if(ticket.modulo) {
                const moduloObj = modulos.find(m => m._id === ticket.modulo);
                modulo = moduloObj ? moduloObj.nombre : 'N/A';
            }

            const tr = document.createElement('tr');
            const actualizarBtn = ticket.estado && ticket.estado.toLowerCase() !== 'resuelto'
                ? `<td>
                    <button class="btn btn-sm btn-primary" 
                            data-toggle="modal" 
                            data-target="#actualizarTicketModal" 
                            data-id="${ticket._id}" 
                            onclick="cargarDatosActualizar('${ticket._id}')">
                        Actualizar
                    </button>
                </td>`
                : `<td></td>`;

            tr.innerHTML = `
                <td>${funcionario}</td>
                <td>${estadoTicket}</td>
                <td>${modulo}</td>
                <td>${ticket.descripcion || ''}</td>
                ${actualizarBtn}
                <td>
                    <button class="btn btn-sm btn-danger" data-toggle="modal" data-target="#historialModal" onclick="abrirHistorial('${ticket._id}')">Historial</button>
                </td>
                <td>${fechaFormateada} ${horaFormateada}</td>
                <td>${fechaActualizacionFormateada} ${horaActualizacionFormateada}</td>
                <td>
                    <i class="bi bi-envelope" data-toggle="modal" data-target="#mensajesModal" onclick="abrirMensajes('${ticket._id}')" style="cursor: pointer;"></i>
                </td>`;
            
            tbody.appendChild(tr);
        }

        crearPaginacion(paginacion, 'tickets');

    } catch (error) {
        console.error('Error cargando tickets:', error);
    }
}


function cargarDatosActualizar(ticketId) {
    document.getElementById('ticketId').value = ticketId;

    axios.get(`{{ secure_url('api/ticket') }}/${ticketId}`)
        .then(response => {
            const ticket = response.data;
            document.getElementById('actualizacionDescripcion').value = ticket.descripcion || '';
        })
        .catch(error => {
            console.error('Error cargando datos del ticket:', error);
        });

    cargarImagenes(ticketId);
}

async function cargarImagenes(ticketId) {
    try {
        const res = await axios.get(`{{ secure_url('api/ticketsImg') }}/${ticketId}`);

        let album = document.getElementById('album');
        if (!album) {
            const modalBody = document.querySelector('#actualizarTicketModal .modal-body');
            if (modalBody) {
                const imagenesContainer = document.createElement('div');
                imagenesContainer.innerHTML = `
                    <div class="form-group">
                        <label>Imágenes del Ticket</label>
                        <div id="album" class="d-flex flex-wrap gap-2"></div>
                    </div>
                `;
                modalBody.appendChild(imagenesContainer);
                album = document.getElementById('album');
            }
        }

        if (album) {
            album.innerHTML = '';

            if (res.data.imagenes && res.data.imagenes.length > 0) {
                res.data.imagenes.forEach(url => {
                    const imgContainer = document.createElement('div');
                    imgContainer.className = 'mb-2';
                    
                    const img = document.createElement('img');
                    img.src = url;
                    img.style.maxWidth = '150px';
                    img.style.maxHeight = '150px';
                    img.className = 'img-thumbnail';
                    img.onclick = () => window.open(url, '_blank');
                    
                    imgContainer.appendChild(img);
                    album.appendChild(imgContainer);
                });
            } else {
                album.innerHTML = '<p class="text-muted">No hay imágenes asociadas a este ticket.</p>';
            }
        }
    } catch (error) {
        console.error('Error cargando imágenes del ticket:', error.response || error);
        
        let album = document.getElementById('album');
        if (album) {
            album.innerHTML = '<p class="text-danger">Error al cargar las imágenes del ticket.</p>';
        }
    }
}

function crearPaginacion(paginacion, tipo = 'tickets') {
    const containerId = tipo === 'funcionarios' ? 'paginacionFuncionarios' : 'paginacionTickets';
    const container = document.getElementById(containerId);
    
    if (!container) {
        console.warn(`Contenedor de paginación no encontrado: ${containerId}`);
        return;
    }
    
    container.innerHTML = '';

    for (let i = 1; i <= paginacion.last_page; i++) {
        const btn = document.createElement('button');
        btn.innerText = i;
        btn.classList.add('btn', 'btn-sm', 'btn-primary', 'm-1');
        if(i === paginacion.current_page) btn.disabled = true;

        btn.addEventListener('click', () => {
            if (tipo === 'funcionarios') {
                tablaDatosFuncionarios(i);
            } else {
                const filtroEstado = document.getElementById('filtroEstado').value;
                tablaDatosTickets(i, filtroEstado);
            }
        });
        container.appendChild(btn);
    }
}



function editarTicket(id) {
    document.getElementById('ticketId').value = id;
}

// Función para abrir historial del ticket
async function abrirHistorial(ticketId, page = 1) {
  try {
    const res = await axios.get(`api/ticket/${ticketId}/historiales?page=${page}`);
    const paginated = res.data;

    const historiales = paginated.data; // los registros
    renderHistoriales(historiales);
    renderPagination(paginated.current_page, paginated.last_page, ticketId);

    $('#historialModal').modal('show');
  } catch (err) {
    console.error(err);
  }
}
//Para paginacion del historial
function renderHistoriales(historiales) {
  const historialContent = document.getElementById('historialContent');
  historialContent.innerHTML = '';
  historiales.forEach(entry => {
    const fecha = entry.created_at || entry.updated_at;
    const fechaObj = new Date(fecha);
    const fechaFormateada = fechaObj.toLocaleDateString('es-EC');
    const horaFormateada = fechaObj.toLocaleTimeString('es-EC', { hour: '2-digit', minute: '2-digit' });

    const div = document.createElement('div');
    div.classList.add('mb-3', 'p-3', 'border', 'rounded');
    div.innerHTML = `
      <p><strong>Fecha:</strong> ${fechaFormateada} ${horaFormateada}</p>
      <p><strong>Evento:</strong> ${entry.evento || 'N/A'}</p>
      <p><strong>Detalle:</strong> ${entry.detalle || 'N/A'}</p>
      <hr>
    `;
    historialContent.appendChild(div);
  });
}
function renderPagination(current, last, ticketId) {
  let paginationDiv = document.getElementById('paginacion');
  if (!paginationDiv) {
    paginationDiv = document.createElement('div');
    paginationDiv.id = 'paginacion';
    paginationDiv.classList.add('text-center', 'mt-3');
    document.getElementById('historialContent').appendChild(paginationDiv);
  }
  paginationDiv.innerHTML = '';
  for (let i = 1; i <= last; i++) {
    const btn = document.createElement('button');
    btn.textContent = i;
    btn.classList.add('btn', i === current ? 'btn-primary' : 'btn-secondary', 'm-1');
    btn.onclick = () => abrirHistorial(ticketId, i);
    paginationDiv.appendChild(btn);
  }
}

async function abrirMensajes(ticketId) {
    const contenedor = document.getElementById('mensajesContainer');
    contenedor.innerHTML = '<p>Cargando...</p>';

    try {
        const [mensajesResponse, funcionariosResponse] = await Promise.all([
            fetch(`api/mensajesChat/${ticketId}`).then(res => res.json()),
            axios.get('api/funcionarios').then(res => res.data || [])
        ]);

        const mensajes = mensajesResponse;
        const funcionarios = funcionariosResponse;

        // Guardar el ticketId para enviar mensajes
        document.getElementById('enviarMensaje').setAttribute('data-ticket', ticketId);

        if (mensajes.length === 0) {
            contenedor.innerHTML = '<p>No hay mensajes aún.</p>';
            return;
        }

        // Mapear mensajes con nombres de funcionarios
        const mensajesConNombres = mensajes.map(m => {
            const remitente = funcionarios.find(f => f.cedula === m.remitente);
            return {
                ...m,
                remitente: remitente ? `${remitente.nombres} ${remitente.apellidos}` : m.remitente
            };
        });

        // Generar HTML optimizado
        const html = mensajesConNombres.map(m => {
            const fechaFormateada = new Intl.DateTimeFormat('es-ES', { 
                day: '2-digit', 
                month: 'short',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                hour12: false
            }).format(new Date(m.created_at));

            return `
                <div class="mb-2">
                    <strong>${m.remitente}</strong>: ${m.contenido} 
                    <small class="text-muted" style="display: block; text-align: right;">${fechaFormateada}</small>
                </div>
            `;
        }).join('');

        contenedor.innerHTML = html;

    } catch (err) {
        console.error('Error al obtener mensajes:', err);
        contenedor.innerHTML = '<p>Error al cargar los mensajes.</p>';
    }
}




// ---------------------------------------Manejo de formularios----------------------------------------

// Cargar datos al iniciar la página
document.addEventListener('DOMContentLoaded', () => {
    const filtroSeccion = document.getElementById('filtroSeccion');

    // Llamar a la función al cambiar el select
    if (filtroSeccion) {
        filtroSeccion.addEventListener('change', cargarTablaSeccion);
    }

    // Cargar interfaces desde el backend
    const interfazSelect = document.getElementById('interfazModulo');
    if (interfazSelect) {
        axios.get('api/interfaces1')
            .then(response => {
                response.data.forEach(interfaz => {
                    const option = document.createElement('option');
                    option.value = interfaz._id; // valor que se enviará
                    option.textContent = interfaz.nombre; // lo que ve el usuario
                    interfazSelect.appendChild(option);
                });
            })
            .catch(error => {
                console.error('Error cargando interfaces:', error);
            });
    }

    // Mostrar tarjeta por defecto si quieres
    cargarTablaSeccion();
});
// Agregar funcionario
document.getElementById('agregarFuncionarioBtn').addEventListener('click', function() {
        const formulario = document.getElementById('agregarFuncionarioForm');

        // Validar campos básicos
        const cedula = formulario.querySelector('input[name="cedula"]').value.trim();
        const nombres = formulario.querySelector('input[name="nombres"]').value.trim();
        const apellidos = formulario.querySelector('input[name="apellidos"]').value.trim();
        const usuarioEgo = formulario.querySelector('input[name="usuario_egob"]').value.trim();
        const firmaInput = formulario.querySelector('input[name="firma"]');

        if (!cedula || !nombres || !apellidos) {
            alert('Por favor, complete los campos obligatorios.');
            return;
        }

        // Preparar FormData
        const formData = new FormData();
        formData.append('cedula', cedula);
        formData.append('nombres', nombres);
        formData.append('apellidos', apellidos);
        formData.append('usuario_egob', usuarioEgo);

        // Solo agregar archivo si existe y es válido
        if (firmaInput.files.length > 0) {
            formData.append('firma', firmaInput.files[0]); // acepta .p12
        }

        // Enviar al backend
        axios.post('api/funcionario', formData, {
            headers: { 'Content-Type': 'multipart/form-data' }
        })
        .then(res => {
            alert('Funcionario agregado correctamente!');
            formulario.reset();
            $('#modalFuncionarios').modal('hide');
        })
        .catch(err => {
            console.error('Error agregando funcionario:', err.response?.data || err);
            alert('Error al agregar el funcionario');
        });
    });

//Agregar modulo
document.getElementById('agregarModuloBtn').addEventListener('click', function() {
        const formulario = document.getElementById('modulosForm');

        // Validar campos
        const nombre = formulario.querySelector('input[name="nombreModulo"]').value.trim();
        const interfaz = formulario.querySelector('select[name="interfazModulo"]').value;

        if (!nombre || !interfaz) {
            alert('Por favor, complete todos los campos.');
            return;
        }

        // Preparar datos
        const datos = {
            nombre: nombre,
            interfaz: interfaz
        };

        // Enviar al backend
        axios.post('api/modulo', datos)
        .then(res => {
            alert('Módulo agregado correctamente!');
            formulario.reset();
            $('#modulosModal').modal('hide');
        })
        .catch(err => {
            console.error('Error agregando módulo:', err.response?.data || err);
            alert('Error al agregar el módulo');
        });
    });



// Actualizar firma
document.getElementById('actualizarFirmaBtn').addEventListener('click', function() {
        const formulario = document.getElementById('actualizarFirmaForm');

        // Validar campos
        const cedula = formulario.querySelector('input[name="cedulaFuncionario"]').value.trim();
        const estadoFirma = formulario.querySelector('input[name="estadoFirma"]').value.trim();
        const firmaActual = formulario.querySelector('input[name="firmaActual"]').value.trim();

        if (!cedula || !estadoFirma) {
            alert('Por favor, complete todos los campos.');
            return;
        }

        // Preparar datos
        const datos = {
            cedula: cedula,
            estadoFirma: estadoFirma,
            firmaActual: firmaActual
        };

        // Enviar al backend
        axios.put('api/firma/' + cedula, datos)
        .then(res => {
            alert('Firma actualizada correctamente!');
            formulario.reset();
            $('#firmaModal').modal('hide');
            tablaDatosFuncionarios(1); // Refrescar tabla de funcionarios
        })
        .catch(err => {
            console.error('Error actualizando firma:', err.response?.data || err);
            alert('Error al actualizar la firma');
        });
    });

// Guardar cambios del ticket
document.getElementById('guardarCambiosBtn').addEventListener('click', async function() {
    const ticketId = document.getElementById('ticketId').value;
    const descripcion = document.getElementById('actualizacionDescripcion').value.trim();
    const estadoTicketCheckbox = document.getElementById('estadoTicket');
    const estadoTicket = estadoTicketCheckbox.checked ? 'resuelto' : 'pendiente';

    if (!ticketId) {
        alert('Error: No se encontró el ID del ticket.');
        return;
    }
    if (!descripcion) {
        alert('Por favor, ingrese una descripción de la actualización.');
        return;
    }

    try {
        // 1️⃣ Subir nuevas imágenes si las hay
        const imagenesInput = document.getElementById('nuevasImagenes').files;
        let imagenesIds = [];

        if (imagenesInput.length > 0) {
            const formDataImg = new FormData();
            for (let i = 0; i < imagenesInput.length; i++) {
                formDataImg.append('imagenes[]', imagenesInput[i]);
            }

            const resImgs = await axios.post('api/imagen', formDataImg, {
                headers: { 'Content-Type': 'multipart/form-data' }
            });
            imagenesIds = resImgs.data.map(img => img._id);
        }

        const formDataTicket = new FormData();
        formDataTicket.append('actualizacionDescripcion', descripcion);
        formDataTicket.append('estadoTicket', estadoTicket);

        // Si hay nuevas imágenes, agregarlas
        if (imagenesIds.length > 0) {
            formDataTicket.append('imagenes', JSON.stringify(imagenesIds));
        }
        const res = await axios.post(`api/ticket/${ticketId}`, formDataTicket, {
            headers: { 'Content-Type': 'multipart/form-data' }
        });

        alert('Ticket actualizado correctamente!');
        $('#actualizarTicketModal').modal('hide');
        const filtroEstado = document.getElementById('filtroEstado').value;
        tablaDatosTickets(1, filtroEstado);

    } catch (error) {
        console.error('Error actualizando ticket:', error.response?.data || error);
        alert('Error al actualizar el ticket');
    }
});
// Enviar nuevo mensaje
document.getElementById('enviarMensaje').addEventListener('click', function() {
    const ticketId = this.getAttribute('data-ticket');
    const texto = document.getElementById('nuevoMensaje').value.trim();
    const cedula = "{{ auth()->user()->cedula }}";

    if (!texto) return;
    
    fetch(`api/mensaje/${ticketId}`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ 
            contenido: texto, 
            remitente: cedula
        })
    })
    .then(res => res.json())
    .then(resp => {
        document.getElementById('nuevoMensaje').value = '';
        abrirMensajes(ticketId);
    })
    .catch(err => console.error('Error al enviar mensaje:', err));
});





</script>



@endsection
