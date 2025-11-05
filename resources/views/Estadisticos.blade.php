@extends('index')

@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-2 text-gray-800">Gráfico de Materiales</h1>
        <p class="mb-4">Selecciona los filtros para generar el gráfico.</p>
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Filtros</h6>
            </div>
            <div class="card-body">
                <form id="filtrosReporteForm">
                    @csrf
                    <div class="row">
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label for="Mes1">Mes</label>
                                <select id="Mes1" class="form-control">
                                    <!-- Opciones de Mes -->
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label for="Año1">Año</label>
                                <select id="Año1" class="form-control">
                                    <!-- Opciones de Año -->
                                </select>
                            </div>
                        </div>
                    </div>
                    <!-- Botones para generar el reporte y descargar el PDF -->
                    <button type="button" class="btn btn-primary" id="generarReporte">Generar Reporte</button>
                    <button type="button" class="btn btn-secondary" id="descargarPdf">Rankings PDF</button>
                </form>
            </div>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Filtros</h6>
            </div>
            <div class="card-body">
                <form id="filtrosForm">
                    <div class="row">
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label for="Material">Material</label>
                                <select id="Material" class="form-control">
                                    <!-- Opciones de Material -->
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label for="Mes">Mes</label>
                                <select id="Mes" class="form-control">
                                    <!-- Opciones de Mes -->
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label for="Año">Año</label>
                                <select id="Año" class="form-control">
                                    <!-- Opciones de Año -->
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label for="Categoria">Categoría</label>
                                <select id="Categoria" class="form-control">
                                    <!-- Opciones de Categoría -->
                                </select>
                            </div>
                        </div>
                    </div>
                    <!-- Cambiado el tipo de botón para permitir la acción por JavaScript -->
                    <button type="button" class="btn btn-primary" id="generarGrafico">Generar Gráfico</button>
                </form>
            </div>
        </div>

        <div class="card shadow mb-4">
            <div class="card-body">
                <canvas id="graficoMateriales"></canvas>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <h1 class="h3 mb-2 text-gray-800">Ranking de puntos</h1>
        <p class="mb-4">Top Reciclaje</p>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Créditos</h6>
            </div>
            <div class="card-body">
                <!-- Agregar barra de búsqueda y botón -->
                <div class="row mb-3 align-items-center">
                    <div class="col-lg-6">
                        <div class="input-group">
                            <input type="text" class="form-control" id="searchInput" placeholder="Buscar en la tabla...">
                            <div class="input-group-append">
                                <button type="button" class="btn btn-primary ml-2" id="almacenarPuntosBtn">Actualizar
                                    Rankings
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>CI</th>
                                <th>Tipo</th>
                                <th>Puntos</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>Nombre</th>
                                <th>CI</th>
                                <th>Tipo</th>
                                <th>Puntos</th>
                            </tr>
                        </tfoot>
                        <tbody id="creditos-table">
                            <!-- Aquí se llenarán los créditos con JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="{{ secure_asset('public/js/axios.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        var userCedula = '{{ auth()->user()->cedula }}';
        document.addEventListener('DOMContentLoaded', function() {
            cargarAñosReporte();
        });
        agregarFuncionalidadBusqueda('searchInput', 'creditos-table');

        function cargarAñosReporte() {
            var añoActual = new Date().getFullYear();
            var añoInicio = 2024;
            var añoSelect = document.getElementById('Año1');
            añoSelect.innerHTML = ''; // Limpiar cualquier opción existente

            for (var año = añoInicio; año <= añoActual; año++) {
                var option = document.createElement('option');
                option.value = año;
                option.textContent = año;
                añoSelect.appendChild(option);
            }
        }
        document.getElementById('generarReporte').addEventListener('click', function() {
            // Mostrar alerta de "Cargando"
            var loadingAlert = alert('Generando PDF. Por favor, espera...');

            var mes = document.getElementById('Mes1').value;
            var ano = document.getElementById('Año1').value;

            var data = {
                mes: mes,
                ano: ano
            };

            // Realiza la solicitud al backend para generar el PDF
            axios.post(`{{ secure_url('api/Reportpdfs') }}`, data, {
                    responseType: 'blob' // Para manejar la respuesta del PDF
                })
                .then(function(response) {
                    // Elimina la alerta de "Cargando" después de que se complete la solicitud
                    // Nota: el método close() no funciona con la alerta estándar de JavaScript, 
                    // necesitarías una librería de terceros para crear una alerta personalizada que pueda cerrarse

                    const url = window.URL.createObjectURL(new Blob([response.data]));
                    const link = document.createElement('a');
                    link.href = url;
                    link.setAttribute('download', 'materiales_recolectados.pdf');
                    document.body.appendChild(link);
                    link.click();
                    link.remove();
                })
                .catch(function(error) {
                    console.error('Error:', error);
                    // En caso de error, mostrar una alerta
                    alert('Error al generar el PDF del reporte');
                    // Cerrar la alerta de "Cargando" en caso de error
                    // Nota: de nuevo, el método close() no funcionará con la alerta estándar de JavaScript
                });
        });
        document.addEventListener('DOMContentLoaded', function() {
            // Obtener el botón
            const almacenarPuntosBtn = document.getElementById('almacenarPuntosBtn');

            // Agregar un evento de clic al botón
            almacenarPuntosBtn.addEventListener('click', function() {
                // Realizar una solicitud POST al backend para almacenar puntos
                axios.post(`{{ secure_url('api/RRC/' . auth()->user()->cedula) }}`, {
                        puntos: 10, // Aquí puedes establecer el valor de los puntos dinámicamente
                        tipo: 'Tipo de Usuario' // También puedes establecer el tipo de usuario dinámicamente
                    })
                    .then(function(response) {
                        // Verificar la respuesta del servidor y mostrar un mensaje adecuado al usuario
                        if (response.status === 201) {
                            alert('Puntos almacenados correctamente para todos los usuarios');
                        } else {
                            alert('Hubo un error al almacenar los puntos');
                        }
                    })
                    .catch(function(error) {
                        console.error('Error al almacenar puntos:', error);
                        alert('Hubo un error al almacenar los puntos');
                    });
            });
        });
        cargarCreditos();

        function cargarCreditos() {
            axios.get(`{{ secure_url('api/RRC/' . auth()->user()->cedula) }}`)
                .then(function(response) {
                    var creditos = response.data.data; // Aquí cambia de 'creditos' a 'response.data.data'
                    var tableBody = document.getElementById('creditos-table');
                    tableBody.innerHTML = '';

                    creditos.forEach(function(credito) {
                        var row = document.createElement('tr');

                        var nombreCell = document.createElement('td');
                        nombreCell.textContent = credito.Nombres;
                        row.appendChild(nombreCell);

                        var ciCell = document.createElement('td');
                        ciCell.textContent = credito.CI;
                        row.appendChild(ciCell);

                        var tipoCell = document.createElement('td');
                        tipoCell.textContent = credito.tipo;
                        row.appendChild(tipoCell);

                        var puntosCell = document.createElement('td');
                        puntosCell.textContent = credito.puntos;
                        row.appendChild(puntosCell);

                        tableBody.appendChild(row);
                    });
                })
                .catch(function(error) {
                    console.error('Error al cargar créditos:', error);
                });
        }

        document.addEventListener('DOMContentLoaded', function() {
            const mesSelects = document.querySelectorAll('#Mes, #Mes1');
            const yearSelects = document.querySelectorAll('#Año');

            // Array con los nombres de los meses
            const meses = [{
                    nombre: 'All',
                    valor: 'all'
                },
                {
                    nombre: 'Enero',
                    valor: '01'
                },
                {
                    nombre: 'Febrero',
                    valor: '02'
                },
                {
                    nombre: 'Marzo',
                    valor: '03'
                },
                {
                    nombre: 'Abril',
                    valor: '04'
                },
                {
                    nombre: 'Mayo',
                    valor: '05'
                },
                {
                    nombre: 'Junio',
                    valor: '06'
                },
                {
                    nombre: 'Julio',
                    valor: '07'
                },
                {
                    nombre: 'Agosto',
                    valor: '08'
                },
                {
                    nombre: 'Septiembre',
                    valor: '09'
                },
                {
                    nombre: 'Octubre',
                    valor: '10'
                },
                {
                    nombre: 'Noviembre',
                    valor: '11'
                },
                {
                    nombre: 'Diciembre',
                    valor: '12'
                }
            ];

            // Function to populate the month select elements
            function populateMonthSelects(selectElements, months) {
                selectElements.forEach(selectElement => {
                    months.forEach(month => {
                        const option = document.createElement('option');
                        option.value = month.valor;
                        option.textContent = month.nombre;
                        selectElement.appendChild(option);
                    });
                });
            }

            // Populate the month select elements with months
            populateMonthSelects(mesSelects, meses);

            // Get the current year
            const currentYear = new Date().getFullYear();
            const startYear = 2024;

            // Function to populate the year select elements
            function populateYearSelects(selectElements, startYear, endYear) {
                selectElements.forEach(selectElement => {
                    // Add "All" option
                    const allOption = document.createElement('option');
                    allOption.value = 'all';
                    allOption.textContent = 'All';
                    selectElement.appendChild(allOption);

                    // Add year options
                    for (let year = startYear; year <= endYear; year++) {
                        const option = document.createElement('option');
                        option.value = year;
                        option.textContent = year;
                        selectElement.appendChild(option);
                    }
                });
            }

            // Populate the year select elements with years from 2024 to the current year
            populateYearSelects(yearSelects, startYear, currentYear);
        });

        document.addEventListener('DOMContentLoaded', function() {
            const materialSelect = document.getElementById('Material');

            // Replace with your API URL
            const materialApiUrl = 'api/DMRC/datos';

            // Fetch materials and populate the Material select element
            axios.get(materialApiUrl)
                .then(response => {
                    // Check if response data contains 'data' and it's an array
                    if (response.data.data && Array.isArray(response.data.data)) {
                        populateSelect(materialSelect, response.data.data);
                    } else {
                        console.error('Error: Expected an array but got', response.data);
                    }
                })
                .catch(error => console.error('Error fetching materials:', error));

            // Function to populate a select element with options without duplicates
            function populateSelect(selectElement, data) {
                // Add the 'All' option first
                const allOption = document.createElement('option');
                allOption.value = 'all';
                allOption.textContent = 'All';
                selectElement.appendChild(allOption);

                // Using a Set to track unique values
                const uniqueValues = new Set();

                data.forEach(item => {
                    if (!uniqueValues.has(item.Material)) {
                        uniqueValues.add(item.Material);
                        const option = document.createElement('option');
                        option.value = item.Material;
                        option.textContent = item.Material;
                        selectElement.appendChild(option);
                    }
                });
            }
        });
        document.addEventListener('DOMContentLoaded', function() {
            const categoriaSelect = document.getElementById('Categoria');

            // Replace with your API URL
            const categoriaApiUrl = 'api/ReportRC/datos';

            // Fetch categories and populate the Categoria select element
            axios.get(categoriaApiUrl)
                .then(response => {
                    // Check if response data contains 'users' and it's an array
                    if (response.data.result && Array.isArray(response.data.result)) {
                        populateSelect(categoriaSelect, response.data.result);
                    } else {
                        console.error('Error: Expected an array but got', response.data);
                    }
                })
                .catch(error => console.error('Error fetching categories:', error));

            // Function to populate a select element with options without duplicates
            function populateSelect(selectElement, data) {
                // Add the 'All' option first
                const allOption = document.createElement('option');
                allOption.value = 'all';
                allOption.textContent = 'All';
                selectElement.appendChild(allOption);

                // Using a Set to track unique values
                const uniqueValues = new Set();

                data.forEach(item => {
                    if (!uniqueValues.has(item.tipo_user)) {
                        uniqueValues.add(item.tipo_user);
                        const option = document.createElement('option');
                        option.value = item.tipo_user;
                        option.textContent = item.tipo_user;
                        selectElement.appendChild(option);
                    }
                });
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            // Manejo del clic en el botón "Generar Reporte"
            document.getElementById('generarReporte').addEventListener('click', function() {
                // Lógica para generar el reporte
                console.log('Generar Reporte');
            });

            // Manejo del clic en el botón "Descargar PDF"
            document.getElementById('descargarPdf').addEventListener('click', function() {
                // Abrir la URL del PDF en una nueva pestaña
                window.open('api/RRCpdf', '_blank');
            });
        });

        var myChart; // Variable global para mantener la referencia del gráfico

        // Event listener for generating the chart
        document.getElementById('generarGrafico').addEventListener('click', function() {
            var material = document.getElementById('Material').value;
            var mes = document.getElementById('Mes').value;
            var ano = document.getElementById('Año').value;
            var categoria = document.getElementById('Categoria').value;

            axios.post(`{{ secure_url('api/ReportRCEG') }}`, {
                    material: material,
                    mes: mes,
                    ano: ano,
                    categoria: categoria
                })
                .then(function(response) {
                    var datos = response.data.data;
                    var labels = response.data.labels;

                    if (datos.length === 0 || labels.length === 0) {
                        // Mostrar alerta si no hay datos
                        alert(
                        'No existe información para generar el gráfico con los parámetros seleccionados.');
                        return; // Detener la ejecución si no hay datos
                    }

                    // Destruir el gráfico existente si lo hay
                    if (window.myChart) {
                        window.myChart.destroy();
                    }

                    // Dibujar el gráfico usando Chart.js
                    var ctx = document.getElementById('graficoMateriales').getContext('2d');
                    window.myChart = new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Cantidad de Material (Kg)',
                                data: datos,
                                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                                borderColor: 'rgba(54, 162, 235, 1)',
                                borderWidth: 1
                            }]
                        },
                        options: {
                            scales: {
                                y: {
                                    beginAtZero: true
                                }
                            }
                        }
                    });
                })
                .catch(function(error) {
                    console.error('Error fetching chart data:', error);

                    // Verificar si el error es 404 u otro que indique que no hay datos
                    if (error.response && error.response.status === 404) {
                        alert(
                        'No existe información para generar el gráfico con los parámetros seleccionados.');
                    } else {
                        alert('Ocurrió un error al intentar generar el gráfico. Por favor, intenta de nuevo.');
                    }
                });
        });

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
    </script>
@endsection
