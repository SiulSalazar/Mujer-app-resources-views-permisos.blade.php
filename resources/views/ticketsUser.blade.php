@extends('index')

@section('content')

<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Soporte</h1>
    <p class="mb-4">En esta sección podrás gestionar todo lo relacionado con las peticiones a soporte.</p>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Opciones</h6>
        </div>
        <div class="card-body">
            
            <form id="permisosForm" method="post">
                @csrf
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#ticketsModal">Agregar Ticket</button>
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#actualizarFirmaModal">Actualizar Firma</button>
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#contraseniaModal">Actualizar Contraseña</button>
            </form>
        </div>
    </div>
</div>

<!-- Tablas de tickets -->
    <div class="container-fluid">
        <h1 class="h3 mb-2 text-gray-800">Tablas de tickets</h1>
        <p class="mb-4">A continuación puede escoger la tabla que desea visualizar según su estado.</p>
        <div class="form-group">
            <label for="filtroEstado">Filtrar por estado:</label>
            <select id="filtroEstado" class="form-control" onchange="cargarTablaEstado()">
                <option value="">Seleccione una opción</option>
                <option value="pendiente">Pendientes</option>
                <option value="resuelto">Resueltos</option>
                <option value="Todos">Todos</option>
            </select>
        </div>

<div class="container-fluid">
    <h1 class="h3 mb-2 text-gray-800">Actualizaciones de peticiones</h1>
    <p class="mb-4">Ésta sección se actualiza automáticamente si hay cambios en las peticiones.</p>

    <div class="card shadow mb-4" id="cardResueltos" style="display:none;">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Resueltos</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Fecha de actualización</th>
                            <th>Historial</th>
                        </tr> 
                    </thead>
                    <tbody id="dataTableBodyResueltos">
                        <!-- Aquí se agregarán las filas de la tabla dinámicamente -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4" id="cardPendientes" style="display:none;">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Pendientes</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Fecha de creación</th>
                            <th>Descripción</th>
                            <th>Mensajes</th>
                        </tr> 
                    </thead>
                    <tbody id="dataTableBodyPendientes">
                        <!-- Aquí se agregarán las filas de la tabla dinámicamente -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal para agregar ticket siendo usuario  -->

<div class="modal fade" id="ticketsModal" tabindex="-1" role="dialog" aria-labelledby="ticketsModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="ticketsModalLabel">Agregar Ticket</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="ticketsForm">
                    @csrf
                    <input type="hidden" id="funcionario_id" name="funcionario_id" value="{{ auth()->user()->cedula }}"> <!-- aquí guardamos la cédula del usuario autenticado -->
                    <input type="hidden" id="estado" name="estado" value="pendiente"> <!-- estado pendiente por defecto -->

                    <div class="form-group">
                        <label for="modulo">Escoja el módulo</label>
                        <select class="form-control" id="modulo" name="modulo" required>
                            <option value="">Seleccione</option>
                            <!-- Aquí cargarás tus módulos -->
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="descripcion">Ingrese la descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" required></textarea>
                    </div>

                    <div class="form-group">
                        <label for="imagenes">Imagenes</label>
                        <input type="file" class="form-control" id="imagenes" name="imagenes[]" accept=".jpg,.png,.jpeg" multiple>
                    </div>

                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary" id="agregarTicketBtn">Agregar Ticket</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal para actualizar firma -->
<div class="modal fade" id="actualizarFirmaModal" tabindex="-1" role="dialog" aria-labelledby="actualizarFirmaModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="actualizarFirmaModalLabel">Actualizar Firma</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="actualizarFirmaForm" enctype="multipart/form-data">
                    <div class="form-group">
                        <input type="hidden" id="cedulaFuncionario" name="cedulaFuncionario" value="{{ auth()->user()->cedula }}"> <!-- aquí guardamos la cédula -->
                        <input type="hidden" id="estadoFirma" name="estadoFirma" value="pendiente"> <!-- aquí guardamos el estado actual -->
                    </div>
                    <div class="form-group">
                        <label for="archivoFirma">Subir nueva firma (.p12)</label>
                        <input type="file" class="form-control" id="archivoFirma" name="archivoFirma" accept=".p12" required>
                    </div>

                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary" id="actualizarFirmaBtn">Actualizar Firma</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal para actualizar contraseña -->
<div class="modal fade" id="contraseniaModal" tabindex="-1" role="dialog" aria-labelledby="contraseniaModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="contraseniaModalLabel">Actualizar Contraseña</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="actualizarContraseniaForm">
                    <div class="form-group">
                        <input type="hidden" id="cedulaUsuario" name="cedulaUsuario" value="{{ auth()->user()->cedula }}"> <!-- aquí guardamos la cédula -->
                        <input type="hidden" id="estadoAct" name="estadoAct" value="pendiente"> <!-- aquí guardamos el estado actual -->
                    </div>
                    <div class="form-group">
                        <label for="nuevaContrasenia">Nueva Contraseña</label>
                        <input type="password" class="form-control" id="nuevaContrasenia" name="nuevaContrasenia" required>
                    </div>
                    <div class="form-group">
                        <label for="confirmarContrasenia">Confirmar Contraseña</label>
                        <input type="password" class="form-control" id="confirmarContrasenia" name="confirmarContrasenia" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary" id="actualizarContraseniaBtn">Actualizar Contraseña</button>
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

<script>

    //Funcion para cargar tabla segun cedula

/*async function cargarTablaPendientes(){
        const cedula = '{{ auth()->user()->cedula }}'; // Obtener la cédula del usuario autenticado desde Blade
        const res = await axios.get('api/tickets/' + cedula + '?estado=pendiente');
        const tickets = res.data.result;
        console.log('Tickets cargados:', tickets);
            const tbody = document.getElementById('dataTableBodyPendientes');
            tbody.innerHTML = '';

        for (const ticket of tickets) {
            const respondeMensajes = await axios.get(`api/mensajes/${ticket._id}`);
            const mensajes = respondeMensajes.data;
            console.log('Mensajes cargados:', mensajes);

            tickets.forEach(ticket => {
                const tr = document.createElement('tr');
                const fecha = new Date(ticket.created_at);
                const fechaFormateada = fecha.toLocaleDateString('es-EC', {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                }); // Ejemplo: 11 de septiembre de 2025

                const tieneMensajes = mensajes.some(msg => msg.ticketId === ticket._id);

                const horaFormateada = fecha.toLocaleTimeString('es-EC', {
                    hour: '2-digit',
                    minute: '2-digit'
                }); // Ejemplo: 08:30

                tr.innerHTML = `
                    <td>${fechaFormateada} ${horaFormateada}</td>
                    <td>${ticket.descripcion || ''}</td>
                                    <td>${
                tieneMensajes 
                    ? `<i class="bi bi-envelope-exclamation" data-toggle="modal" data-target="#mensajesModal" onclick="abrirMensajes('${ticket._id}')"></i>`
                    : `<i class="bi bi-envelope" data-toggle="modal" data-target="#mensajesModal" onclick="abrirMensajes('${ticket._id}')"></i>`
                }</td>`;

                tbody.appendChild(tr);
            });
        };
    }*/

async function cargarTablaPendientes() {
    const cedula = '{{ auth()->user()->cedula }}';
    const res = await axios.get(`api/tickets/${cedula}?estado=pendiente`);
    const tickets = res.data.result;
    console.log('Tickets cargados:', tickets);

    const tbody = document.getElementById('dataTableBodyPendientes');
    tbody.innerHTML = '';

    for (const ticket of tickets) {
        // Obtener los mensajes de este ticket
        const respondeMensajes = await axios.get(`api/mensajes/${ticket._id}`);
        const mensajes = respondeMensajes.data;
        console.log(`Mensajes del ticket ${ticket._id}:`, mensajes);

        const tr = document.createElement('tr');
        const fecha = new Date(ticket.created_at);
        const fechaFormateada = fecha.toLocaleDateString('es-EC', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
        const horaFormateada = fecha.toLocaleTimeString('es-EC', {
            hour: '2-digit',
            minute: '2-digit'
        });

        const tieneMensajes = mensajes.some(msg => msg.ticketId === ticket._id);

        tr.innerHTML = `
            <td>${fechaFormateada} ${horaFormateada}</td>
            <td>${ticket.descripcion || ''}</td>
            <td>${
                tieneMensajes 
                    ? `<i class="bi bi-envelope-exclamation" data-toggle="modal" data-target="#mensajesModal" onclick="abrirMensajes('${ticket._id}')"></i>`
                    : `<i class="bi bi-envelope" data-toggle="modal" data-target="#mensajesModal" onclick="abrirMensajes('${ticket._id}')"></i>`
            }</td>
        `;

        tbody.appendChild(tr);
    }
}


function cargarTablaResueltos(){
    axios.get(`{{ secure_url('api/tickets/' . auth()->user()->cedula) }}?estado=resuelto`)
        .then(res => {
            const tickets = res.data.result;         
            console.log('Tickets cargados:', tickets);
            const tbody = document.getElementById('dataTableBodyResueltos');
            tbody.innerHTML = '';

            tickets.forEach(ticket => {
                const tr = document.createElement('tr');
                const fecha = new Date(ticket.created_at);
                const fechaFormateada = fecha.toLocaleDateString('es-EC', {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                }); // Ejemplo: 11 de septiembre de 2025

                const horaFormateada = fecha.toLocaleTimeString('es-EC', {
                    hour: '2-digit',
                    minute: '2-digit'
                }); // Ejemplo: 08:30

                tr.innerHTML = `
                    <td>${fechaFormateada} ${horaFormateada}</td>
                    <td>${ticket.descripcion || ''}</td>
                `;
                tbody.appendChild(tr);
            });
        });
    }
    
//Funcion para cargar modulos en select
function cargarModulos() {
    axios.get('api/modulos1')
        .then(res => {
            const modulos = res.data;
            const selectModulo = document.getElementById('modulo');

            // Limpiar opciones existentes y mantener la primera opción
            selectModulo.innerHTML = '<option value="">Seleccione</option>';

            // Agregar nuevas opciones
            modulos.forEach(modulo => {
                const option = document.createElement('option');
                option.value = modulo._id;
                option.textContent = modulo.nombre;
                selectModulo.appendChild(option);
            });
        })
        .catch(err => console.error('Error al cargar módulos:', err));
}
    
// Función que se llama al cambiar el select
function cargarTablaEstado() {
    const estado = document.getElementById('filtroEstado').value;

    // Ocultar todas las tarjetas primero
    document.getElementById('cardPendientes').style.display = 'none';
    document.getElementById('cardResueltos').style.display = 'none';

    if (estado === 'pendiente') { // Pendientes
        document.getElementById('cardPendientes').style.display = 'block';
        cargarTablaPendientes();
    } else if (estado === 'resuelto') { // Resueltos
        document.getElementById('cardResueltos').style.display = 'block';
        cargarTablaResueltos();
    } else if (estado === 'Todos') {
        document.getElementById('cardPendientes').style.display = 'block';
        document.getElementById('cardResueltos').style.display = 'block';
        cargarTablaPendientes();
        cargarTablaResueltos();
    }
}

function abrirMensajes(ticketId) {
    const contenedor = document.getElementById('mensajesContainer');
    contenedor.innerHTML = '<p>Cargando...</p>';

    // Obtener los mensajes del ticket
    fetch(`api/mensajesChat/${ticketId}`)
      .then(res => res.json())
      .then(mensajes => {
        if (mensajes.length === 0) {
          contenedor.innerHTML = '<p>No hay mensajes aún.</p>';
          // Guarda el ticketId para enviar mensajes
          document.getElementById('enviarMensaje').setAttribute('data-ticket', ticketId);
          return;
        }

        // Obtener todos los funcionarios para traducir cédula a nombre
        axios.get('api/funcionarios')
          .then(res => {
              const funcionarios = res.data || [];

              // Mapear los mensajes para incluir nombre completo del remitente
              const mensajesConNombres = mensajes.map(m => {
                  const remitente = funcionarios.find(f => f.cedula === m.remitente);
                  return {
                      ...m,
                      remitente: remitente ? `${remitente.nombres} ${remitente.apellidos}` : m.remitente
                  };
              });

              // Generar HTML de los mensajes con fecha formateada
              const html = mensajesConNombres.map(m => {
                  const fecha = new Date(m.created_at);
                  const opciones = { 
                      day: '2-digit', 
                      month: 'short',
                      year: 'numeric',
                      hour: '2-digit',
                      minute: '2-digit',
                      hour12: false
                  };
                  const fechaFormateada = new Intl.DateTimeFormat('es-ES', opciones).format(fecha);

                  return `
                      <div class="mb-2">
                        <strong>${m.remitente}</strong>: ${m.contenido} 
                        <small class="text-muted" style="display: block; text-align: right;">${fechaFormateada}</small>
                      </div>
                        `;
              }).join('');

              contenedor.innerHTML = html;

              // Guarda el ticketId actual para usar al enviar
              document.getElementById('enviarMensaje').setAttribute('data-ticket', ticketId);
          })
          .catch(err => {
              console.error('Error al obtener funcionarios:', err);
              contenedor.innerHTML = '<p>Error al cargar los mensajes.</p>';
          });
      })
      .catch(err => {
          console.error('Error al obtener mensajes:', err);
          contenedor.innerHTML = '<p>Error al cargar los mensajes.</p>';
      });
}

// Llamar a la función al cargar la página
document.addEventListener('DOMContentLoaded', cargarModulos);

// Agregar ticket
document.getElementById('agregarTicketBtn').addEventListener('click', async function() {
    try {
        // Subir imágenes primero
        const imagenesInput = document.getElementById('imagenes').files;
        const formDataImg = new FormData();

        for (let i = 0; i < imagenesInput.length; i++) {
            formDataImg.append('imagenes[]', imagenesInput[i]);
        }

        const resImgs = await axios.post('api/imagen', formDataImg, {
            headers: { 'Content-Type': 'multipart/form-data' }
        });

        const imagenesIds = resImgs.data.map(img => img._id);
        console.log('IDs de imágenes subidas:', imagenesIds);

        // Crear ticket con IDs de imágenes
        const formDataTicket = new FormData(document.getElementById('ticketsForm'));


        formDataTicket.append('imagenes', JSON.stringify(imagenesIds)); // solo IDs

        console.log('Datos del ticket a enviar:', Object.fromEntries(formDataTicket.entries()));

        await axios.post('api/ticket', formDataTicket, {
            headers: { 'Content-Type': 'multipart/form-data' }
        });

        alert('Ticket creado correctamente!');
        $('#ticketsModal').modal('hide');
    } catch (error) {
        console.error('Error creando ticket:', error);
        alert('Error al crear el ticket');
    }
});

// Agregar firma para actualizar
document.getElementById('actualizarFirmaBtn').addEventListener('click', async function() {


    try {
        const formDataFirma = new FormData(document.getElementById('actualizarFirmaForm'));

        await axios.post(`{{ secure_url('api/firma') }}`, formDataFirma, {
            headers: { 'Content-Type': 'multipart/form-data' }
        });

        alert('Firma actualizada correctamente!');
        $('#actualizarFirmaModal').modal('hide');
    } catch (error) {
        console.error('Error actualizando firma:', error);
        alert('Error al actualizar la firma');
    }
});

// Actualizar contraseña
document.getElementById('actualizarContraseniaBtn').addEventListener('click', async function() {
    const nuevaContrasenia = document.getElementById('nuevaContrasenia').value;
    const confirmarContrasenia = document.getElementById('confirmarContrasenia').value;
    const estado = document.getElementById('estadoAct').value;

     // Validar que las contraseñas coincidan

    if (nuevaContrasenia !== confirmarContrasenia) {
        alert('Las contraseñas no coinciden');
        return;
    }
    
    try {
        const formDataContrasenia = new FormData(document.getElementById('actualizarContraseniaForm'));
        await axios.post(`{{ secure_url('api/subirContrasenia/') }}`, formDataContrasenia, {
            headers: { 'Content-Type': 'multipart/form-data' }
        });
        alert('Contraseña actualizada correctamente!');
        $('#contraseniaModal').modal('hide');
    } catch (error) {
        console.error('Error actualizando contraseña:', error);
        alert('Error al actualizar la contraseña');
    }
});

// Enviar nuevo mensaje
document.getElementById('enviarMensaje').addEventListener('click', function() {
    const ticketId = this.getAttribute('data-ticket');
    const texto = document.getElementById('nuevoMensaje').value.trim();
    const cedula = "{{ auth()->user()->cedula }}"; // Cédula del usuario autenticado

    console.log('Enviando mensaje para ticket:', ticketId, 'Texto:', texto, 'Cédula:', cedula);

    if (!texto) return;
    fetch(`api/mensaje/${ticketId}`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ 
        contenido: texto, 
        remitente: cedula
        })
    })
    .then(async res => {
    const text = await res.text();
    console.log('Respuesta cruda:', text); // <--- mira qué llega realmente
    return JSON.parse(text);
    })
    .then(resp => {
    document.getElementById('nuevoMensaje').value = '';
    abrirMensajes(ticketId);
    })
    .catch(err => console.error('Error al enviar mensaje:', err));
});

</script>

@endsection
