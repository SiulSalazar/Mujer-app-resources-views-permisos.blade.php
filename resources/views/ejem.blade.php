<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Open Street Map</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.css" integrity="sha256-QBpuHNCfIEUZqDfUM8VeZn90e5I6b7BZUH2qkRktAoo=" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script src="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.js" integrity="sha256-cI0mdvyE4NekrNhkhRf8lWvYzG/Z9Zxx2ZrPdFlTFEw=" crossorigin=""></script>
</head>

<body>
    <div id="mi_mapa" style="width: 100%; height: 500px;"></div>

    <script>
        let map = L.map('mi_mapa').setView([-1.672049, -78.6533663], 16)

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        L.marker([-1.672049, -78.6533663]).addTo(map).bindPopup("Zócalo de la Ciudad de México")
        L.marker([-1.669346, -78.653861]).addTo(map).bindPopup("Templo Mayor")

        map.on('click', onMapClick)

        L.Routing.control({
            waypoints: [
                L.latLng(-1.672049, -78.6533663), // Punto de inicio
                L.latLng(-1.669346, -78.653861),
            ],
            routeWhileDragging: true, // Permite ajustar la ruta al arrastrar los marcadores
            router: L.Routing.osrmv1({
                serviceUrl: 'https://api.openrouteservice.org/directions',
                profile: 'driving-car',
                apiKey: '5b3ce3597851110001cf62488292765421674957895732270c064c12', // Reemplaza con tu clave de acceso
            }),
        }).addTo(map);

        function onMapClick(e) {
            alert("Posición: " + e.latlng)
        }
    </script>
</body>


case 'personas':

// Crea el formulario
const formPersonas = document.createElement('form');
formPersonas.method = 'POST';
formPersonas.action = 'api/damageperson'; // Reemplaza '/ruta_para_acceso' con la ruta deseada para el tipo de acceso

const formHeaderPersonas = document.createElement('div');
formHeaderPersonas.classList.add('card', 'shadow', 'mb-4');

const formCardHeaderPersonas = document.createElement('div');
formCardHeaderPersonas.classList.add('card-header', 'py-3');
const formHeaderTextPersonas = document.createElement('h6');
formHeaderTextPersonas.classList.add('m-0', 'font-weight-bold', 'text-primary');
formHeaderTextPersonas.innerText = 'Formulario de Acceso al Lugar';
formCardHeaderPersonas.appendChild(formHeaderTextPersonas);

const formCardBodyPersonas = document.createElement('div');
formCardBodyPersonas.classList.add('card-body');

function createFormGroup(labelText, inputName) {
    const formGroup = document.createElement('div');
    formGroup.classList.add('form-group');

    const label = document.createElement('label');
    label.textContent = labelText;
    label.style.marginRight = '10px'; // Agrega margen inferior al label

    const input = document.createElement('input');
    input.type = 'text';
    input.name = inputName;

    formGroup.appendChild(label);
    formGroup.appendChild(input);

    return formGroup;
}

const tipoPersonasFormGroup = createFormGroup('Estado de personas afectadas:', 'type');
const act1FormGroup = createFormGroup('Accion Inicial:', 'act1');
const act2FormGroup = createFormGroup('Accion intermedia:', 'act2');

const submitButtonPersonas = document.createElement('button');
submitButtonPersonas.classList.add('btn', 'btn-primary', 'btn-icon-split', 'btn-sm');
submitButtonPersonas.type = 'submit';
submitButtonPersonas.textContent = 'Insertar ';

const buttonContainer = document.createElement('div');
buttonContainer.style.marginTop = '10px'; // Agrega margen superior para separar el botón.
buttonContainer.appendChild(submitButtonPersonas);

formCardBodyPersonas.appendChild(tipoPersonasFormGroup);
formCardBodyPersonas.appendChild(act1FormGroup);
formCardBodyPersonas.appendChild(act2FormGroup);
formCardBodyPersonas.appendChild(buttonContainer);

formPersonas.appendChild(formCardHeaderPersonas);
formPersonas.appendChild(formCardBodyPersonas);

// Agrega el formulario al contenedor
formulario.appendChild(formHeaderPersonas);
formulario.appendChild(formPersonas);
// Agrega un controlador de eventos para el evento "submit" del formulario

formPersonas.addEventListener('submit', function(e) {
    e.preventDefault(); // Evitar la recarga de la página

    // Realiza una solicitud para enviar los datos del formulario
    axios.post(`{{ secure_url('mujer/api/damageperson', new FormData(this))
        .then(function(response) {
            // Limpiar el campo de entrada
            tipoPersonasFormGroup.querySelector('input').value = '';
            act1FormGroup.querySelector('input').value = '';
            act2FormGroup.querySelector('input').value = '';

            // Aquí puedes manejar la respuesta del servidor si es necesario
            console.log('Respuesta del servidor:', response.data);
            cargarTablaPersonas();
        })
        .catch(function(error) {
            console.error(error);
        });
});

// Crea y muestra la tablaPersonas de accesos
const tablaHeaderPersonas = document.createElement('div');
tablaHeaderPersonas.classList.add('card', 'shadow', 'mb-4');

const tableCardHeaderPersonas = document.createElement('div');
tableCardHeaderPersonas.classList.add('card-header', 'py-3');
const tableHeaderTextPersonas = document.createElement('h6');
tableHeaderTextPersonas.classList.add('m-0', 'font-weight-bold', 'text-primary');
tableHeaderTextPersonas.innerText = 'Tabla de Acceso al Lugar';
tableCardHeaderPersonas.appendChild(tableHeaderTextPersonas);

const tableCardBodyPersonas = document.createElement('div');
tableCardBodyPersonas.classList.add('card-body');

const tableWrapperEventosPersonas = document.createElement('div');
tableWrapperEventosPersonas.classList.add('table-responsive');

const tablaPersonas = document.createElement('table');
tablaPersonas.classList.add('table', 'table-bordered', 'table-striped');
tablaPersonas.id = 'dataTable';
tablaPersonas.width = '100%';
tablaPersonas.cellSpacing = '0';
cargarTablaPersonas();


// Realiza una solicitud para obtener datos de la ruta /accesos en lugar de /users
function cargarTablaPersonas() {
    // Realiza una solicitud para obtener datos de la ruta /accesos en lugar de /users
    axios.get(`{{ secure_url('mujer/api/damagesperson')
        .then(function(response) {
            const datos = response.data.result;
            const thead = document.createElement('thead');
            thead.innerHTML = `
<tr>
<th>Personas Afectadas</th>
<th>Accion Inicial</th>
<th>Accion intermedia</th>
<th>Acciones</th>
</tr>
`;

            const tbody = document.createElement('tbody');
            for (let i = 0; i < datos.length; i++) {
                const dato = datos[i];
                const row = document.createElement('tr');
                row.innerHTML = ` <td>${dato.type}</td><td>${dato.act1}</td><td>${dato.act2}</td>
<td>
<button class="btn btn-danger btn-sm" data-id="${dato._id}">Eliminar</button>
</td>
`;
                tbody.appendChild(row);
            }

            tablaPersonas.innerHTML = ''; // Borra el contenido existente de la tablaPersonas
            tablaPersonas.appendChild(thead);
            tablaPersonas.appendChild(tbody);
            tableWrapperEventosPersonas.appendChild(tablaPersonas);
            tableCardBodyPersonas.appendChild(tableWrapperEventosPersonas);
        })
        .catch(function(error) {
            console.error(error);
        });
}

tableCardBodyPersonas.addEventListener('click', function(e) {
    if (e.target && e.target.tagName === 'BUTTON') {
        const botonEliminar = e.target;
        const accesoId = botonEliminar.getAttribute('data-id');

        // Realiza una solicitud para eliminar el elemento con el ID correspondiente
        axios.delete(`{{ secure_url('mujer/api/damageperson/${accesoId}`)
            .then(function(response) {
                // Aquí puedes manejar la respuesta del servidor si es necesario
                console.log('Elemento eliminado:', accesoId);
                // Recargar la tablaPersonas después de eliminar el elemento
                // Puedes volver a cargar los datos de la misma manera que se hizo inicialmente
                cargarTablaPersonas();
            })
            .catch(function(error) {
                console.error(error);
            });
    }
});
// Agrega la tablaPersonas al contenedor
tablaHeaderPersonas.appendChild(tableCardHeaderPersonas);
tablaHeaderPersonas.appendChild(tableCardBodyPersonas);
formulario.appendChild(tablaHeaderPersonas);

break;


</html>



case 'acceso':

// Crea el formulario
const formAcceso = document.createElement('form');
formAcceso.method = 'POST';
formAcceso.action = 'api/acceso'; // Reemplaza '/ruta_para_acceso' con la ruta deseada para el tipo de acceso

const formHeaderAcceso = document.createElement('div');
formHeaderAcceso.classList.add('card', 'shadow', 'mb-4');

const formCardHeaderAcceso = document.createElement('div');
formCardHeaderAcceso.classList.add('card-header', 'py-3');
const formHeaderTextAcceso = document.createElement('h6');
formHeaderTextAcceso.classList.add('m-0', 'font-weight-bold', 'text-primary');
formHeaderTextAcceso.innerText = 'Formulario de Acceso al Lugar';
formCardHeaderAcceso.appendChild(formHeaderTextAcceso);

const formCardBodyAcceso = document.createElement('div');
formCardBodyAcceso.classList.add('card-body');

const labelTipoAcceso = document.createElement('label');
labelTipoAcceso.textContent = 'Tipo de acceso al lugar:';
const inputTipoAcceso = document.createElement('input');
inputTipoAcceso.type = 'text';
inputTipoAcceso.name = 'type';

const submitButtonAcceso = document.createElement('button');
submitButtonAcceso.classList.add('btn', 'btn-primary', 'btn-icon-split', 'btn-sm');
submitButtonAcceso.style.marginLeft = '5px';
submitButtonAcceso.type = 'submit';
submitButtonAcceso.textContent = ' Insertar ';

formCardBodyAcceso.appendChild(labelTipoAcceso);
formCardBodyAcceso.appendChild(inputTipoAcceso);
formCardBodyAcceso.appendChild(submitButtonAcceso);

formAcceso.appendChild(formCardHeaderAcceso);
formAcceso.appendChild(formCardBodyAcceso);

// Agrega el formulario al contenedor
formulario.appendChild(formHeaderAcceso);
formulario.appendChild(formAcceso);
// Agrega un controlador de eventos para el evento "submit" del formulario

formAcceso.addEventListener('submit', function(e) {
e.preventDefault(); // Evitar la recarga de la página

// Realiza una solicitud para enviar los datos del formulario
axios.post(`{{ secure_url('mujer/api/acceso', new FormData(this))
.then(function(response) {
// Limpiar el campo de entrada
inputTipoAcceso.value = '';

// Aquí puedes manejar la respuesta del servidor si es necesario
console.log('Respuesta del servidor:', response.data);
cargarTablaAccesos();
})
.catch(function(error) {
console.error(error);
});
});

// Crea y muestra la tabla de accesos
const tablaHeaderAcceso = document.createElement('div');
tablaHeaderAcceso.classList.add('card', 'shadow', 'mb-4');

const tableCardHeaderAcceso = document.createElement('div');
tableCardHeaderAcceso.classList.add('card-header', 'py-3');
const tableHeaderTextAcceso = document.createElement('h6');
tableHeaderTextAcceso.classList.add('m-0', 'font-weight-bold', 'text-primary');
tableHeaderTextAcceso.innerText = 'Tabla de Acceso al Lugar';
tableCardHeaderAcceso.appendChild(tableHeaderTextAcceso);

const tableCardBodyAcceso = document.createElement('div');
tableCardBodyAcceso.classList.add('card-body');

const tableWrapper = document.createElement('div');
tableWrapper.classList.add('table-responsive');

const tabla = document.createElement('table');
tabla.classList.add('table', 'table-bordered', 'table-striped');
tabla.id = 'dataTable';
tabla.width = '100%';
tabla.cellSpacing = '0';
cargarTablaAccesos();


// Realiza una solicitud para obtener datos de la ruta /accesos en lugar de /users
function cargarTablaAccesos() {
// Realiza una solicitud para obtener datos de la ruta /accesos en lugar de /users
axios.get(`{{ secure_url('mujer/api/accesos')
.then(function(response) {
const datos = response.data.result;
const thead = document.createElement('thead');
thead.innerHTML = `
<tr>
    <th>Tipo de acceso</th>
    <th>Acciones</th>
</tr>
`;

const tbody = document.createElement('tbody');
for (let i = 0; i < datos.length; i++) { const dato=datos[i]; const row=document.createElement('tr'); row.innerHTML=` <td>${dato.type}</td>
    <td>
        <button class="btn btn-danger btn-sm" data-id="${dato._id}">Eliminar</button>
    </td>
    `;
    tbody.appendChild(row);
    }

    tabla.innerHTML = ''; // Borra el contenido existente de la tabla
    tabla.appendChild(thead);
    tabla.appendChild(tbody);
    tableWrapper.appendChild(tabla);
    tableCardBodyAcceso.appendChild(tableWrapper);
    })
    .catch(function(error) {
    console.error(error);
    });
    }

    tableCardBodyAcceso.addEventListener('click', function(e) {
    if (e.target && e.target.tagName === 'BUTTON') {
    const botonEliminar = e.target;
    const accesoId = botonEliminar.getAttribute('data-id');

    // Realiza una solicitud para eliminar el elemento con el ID correspondiente
    axios.delete(`{{ secure_url('mujer/api/acceso/${accesoId}`)
    .then(function(response) {
    // Aquí puedes manejar la respuesta del servidor si es necesario
    console.log('Elemento eliminado:', accesoId);
    // Recargar la tabla después de eliminar el elemento
    // Puedes volver a cargar los datos de la misma manera que se hizo inicialmente
    cargarTablaAccesos();
    })
    .catch(function(error) {
    console.error(error);
    });
    }
    });
    // Agrega la tabla al contenedor
    tablaHeaderAcceso.appendChild(tableCardHeaderAcceso);
    tablaHeaderAcceso.appendChild(tableCardBodyAcceso);
    formulario.appendChild(tablaHeaderAcceso);

    break;