<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">



    <title>SB Admin 2 - Dashboard</title>

    <!-- Custom fonts for this template-->
    <link href="{{ secure_asset('public/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template GADMR-->
    <link href="{{ secure_asset('public/css/sb-admin-2.min.css') }}" rel="stylesheet">

    <!-- Custom icons for this page -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    {{-- ===== Slideout Modals: Perfil y Configuración ===== --}}
<style>
  /* Modal “slideout” Bootstrap 4 */
  .modal.right .modal-dialog{
    position: fixed;
    right: 0; margin: 0; height: 100vh; transform: translate3d(0,0,0);
  }
  .modal.right .modal-content{ height: 100vh; overflow-y: auto; border-radius: 0; }
  .modal.right.fade .modal-dialog { right: -400px; transition: right .3s ease-out; }
  .modal.right.fade.show .modal-dialog { right: 0; }

  .avatar-lg{ width:56px; height:56px; object-fit:cover; border-radius:50%; }
</style>

<!-- Perfil -->
<div class="modal right fade" id="profileModal" tabindex="-1" role="dialog" aria-labelledby="profileTitle" aria-hidden="true">
  <div class="modal-dialog" role="document" style="max-width:420px;">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="profileTitle">Mi perfil</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">
        <div class="d-flex align-items-center mb-3">
          <img class="avatar-lg mr-3 border" src="{{ asset('public/img/undraw_profile.svg') }}" alt="avatar">
          <div>
            <div class="font-weight-bold text-dark mb-0">{{ auth()->user()->name }}</div>
            <small class="text-muted">{{ auth()->user()->cedula }}</small>
          </div>
        </div>

        <div class="list-group list-group-flush">
          <div class="list-group-item px-0">
            <div class="small text-muted mb-1">Correo</div>
            <div>{{ auth()->user()->email ?? '—' }}</div>
          </div>
          <div class="list-group-item px-0">
            <div class="small text-muted mb-1">Rol</div>
            <div><span class="badge badge-primary">{{ auth()->user()->role ?? 'Usuario' }}</span></div>
          </div>
          <div class="list-group-item px-0">
            <div class="small text-muted mb-1">Último acceso</div>
            <div>{{ now()->format('d/m/Y H:i') }}</div>
          </div>
        </div>

        <hr>
        <button class="btn btn-outline-primary btn-sm" data-dismiss="modal" data-toggle="modal" data-target="#changePasswordModal">
          <i class="fas fa-key mr-1"></i> Cambiar contraseña
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Configuración (UI local: no toca backend) -->
<div class="modal right fade" id="settingsModal" tabindex="-1" role="dialog" aria-labelledby="settingsTitle" aria-hidden="true">
  <div class="modal-dialog" role="document" style="max-width:420px;">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="settingsTitle">Configuración</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">
        <div class="form-group d-flex align-items-center justify-content-between">
          <label class="mb-0">Tema oscuro</label>
          <div class="custom-control custom-switch">
            <input type="checkbox" class="custom-control-input" id="switchDark">
            <label class="custom-control-label" for="switchDark"></label>
          </div>
        </div>

        <div class="form-group">
          <label>Tamaño de fuente</label>
          <select id="fontSizeSel" class="custom-select">
            <option value="base">Normal</option>
            <option value="lg">Grande</option>
            <option value="xl">Muy grande</option>
          </select>
          <small class="text-muted">Preferencia local; no afecta a otros usuarios.</small>
        </div>

        <hr>
        <button type="button" class="btn btn-secondary btn-sm" id="btnResetUi">Restablecer preferencias</button>
      </div>
    </div>
  </div>
</div>

<script>
  // ===== Preferencias UI con localStorage (frontend-only) =====
  const UI_KEY = 'ui_prefs_v1';

  function loadPrefs(){
    try { return JSON.parse(localStorage.getItem(UI_KEY)) || {}; }
    catch(e){ return {}; }
  }
  function savePrefs(p){ localStorage.setItem(UI_KEY, JSON.stringify(p)); }

  function applyPrefs(){
    const p = loadPrefs();
    // tema
    document.body.classList.toggle('theme-dark', !!p.dark);
    // tamaño fuente
    document.documentElement.classList.remove('fs-lg','fs-xl');
    if(p.font === 'lg') document.documentElement.classList.add('fs-lg');
    if(p.font === 'xl') document.documentElement.classList.add('fs-xl');

    // reflejar en controles si el modal está abierto
    const sw = document.getElementById('switchDark');
    const fs = document.getElementById('fontSizeSel');
    if(sw) sw.checked = !!p.dark;
    if(fs) fs.value = p.font || 'base';
  }

  // Estilos mínimos para tamaños
  (function injectFS(){
    const css = `
      .fs-lg body { font-size: 1.05rem; }
      .fs-xl body { font-size: 1.12rem; }
      /* tema oscuro (básico, ajusta a tu paleta) */
      .theme-dark .navbar, .theme-dark .card-header { background:#1f2937 !important; color:#fff; }
      .theme-dark .card, .theme-dark .dropdown-menu { background:#111827; color:#e5e7eb; }
      .theme-dark .table { color:#e5e7eb; }
      .theme-dark .text-gray-800 { color:#e5e7eb !important; }
    `;
    const s = document.createElement('style'); s.innerHTML = css; document.head.appendChild(s);
  })();

  document.addEventListener('DOMContentLoaded', function(){
    applyPrefs();

    document.getElementById('switchDark')?.addEventListener('change', (e)=>{
      const p = loadPrefs(); p.dark = e.target.checked; savePrefs(p); applyPrefs();
    });
    document.getElementById('fontSizeSel')?.addEventListener('change', (e)=>{
      const p = loadPrefs(); p.font = e.target.value; savePrefs(p); applyPrefs();
    });
    document.getElementById('btnResetUi')?.addEventListener('click', ()=>{
      localStorage.removeItem(UI_KEY); applyPrefs();
      // feedback rápido
      if(window.Swal){ Swal.fire({toast:true,position:'bottom',timer:1400,showConfirmButton:false,icon:'success',title:'Preferencias restablecidas'}); }
    });

    // Al abrir los modales, sincroniza estado
    $('#settingsModal, #profileModal').on('shown.bs.modal', applyPrefs);
  });
</script>


</head>

<body id="page-top">
    
    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="/mujer">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-laugh-wink"></i>
                </div>
                <div class="sidebar-brand-text mx-3">GADMR <sup>2024</sup></div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">



            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                Interface
            </div>

            <!-- Nav Item - Pages Collapse Menu -->
            <li class="nav-item" id="mundoMujerNavItem">
                <a class="nav-link collapsed" href="#" data-toggle="collapse"
                    data-target="#dashboardCollapseMundoMujer" aria-expanded="true"
                    aria-controls="dashboardCollapseMundoMujer">
                    <i class="fas fa-fw fa-globe"></i>
                    <span>Mundo Mujer</span>
                </a>
                <div id="dashboardCollapseMundoMujer" class="collapse" aria-labelledby="headingDashboardMundoMujer"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded" id="mundoMujerOptions">
                        <h6 class="collapse-header">Opciones:</h6>
                        <!-- Las opciones se llenarán dinámicamente aquí -->
                    </div>
                </div>
            </li>
            <li class="nav-item" id="administracionNavItem">
                <a class="nav-link collapsed" href="#" data-toggle="collapse"
                    data-target="#dashboardCollapseAdministracion" aria-expanded="true"
                    aria-controls="dashboardCollapseAdministracion">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Administracion</span>
                </a>
                <div id="dashboardCollapseAdministracion" class="collapse"
                    aria-labelledby="headingDashboardAdministracion" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded" id="administracionOptions">
                        <h6 class="collapse-header">Opciones:</h6>
                        <!-- Las opciones se llenarán dinámicamente aquí -->
                    </div>
                </div>
            </li>
            <li class="nav-item" id="reciclajeNavItem">
                <a class="nav-link collapsed" href="#" data-toggle="collapse"
                    data-target="#dashboardCollapseReciclaje" aria-expanded="true"
                    aria-controls="dashboardCollapseReciclaje">
                    <i class="fas fa-fw fa-recycle"></i>
                    <span>Reciclaje</span>
                </a>
                <div id="dashboardCollapseReciclaje" class="collapse" aria-labelledby="headingDashboardReciclaje"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded" id="reciclajeOptions">
                        <h6 class="collapse-header">Opciones:</h6>
                        <!-- Las opciones se llenarán dinámicamente aquí -->
                    </div>
                </div>
            </li>


            <!-- INICIO DEL CODIGO DE PRUEBA AGREGADO 22-08-2025 -->
            <li class="nav-item" id="funcionesVariasNavItem">
                <a class="nav-link collapsed" href="#" data-toggle="collapse"
                    data-target="#dashboardCollapseFuncionesVarias" aria-expanded="true"
                    aria-controls="dashboardCollapseFuncionesVarias">
                    <i class="fas fa-fw fa-plus"></i>
                    <span>Funciones Varias</span>
                </a>
                <div id="dashboardCollapseFuncionesVarias" class="collapse" aria-labelledby="headingDashboardFuncionesVarias"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded" id="funcionesVariasOptions">
                        <h6 class="collapse-header">Opciones:</h6>
                        <!-- Las opciones se llenarán dinámicamente aquí -->
                    </div>
                </div>
            </li>
            <!-- FIN DEL CODIGO DE PRUEBA AGREGADO 22-08-2025 -->


            <!-- Nav Item - Utilities Collapse Menu -->


            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>



        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Search -->
                    <form
                        class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
                        <div class="input-group">
                            <input type="text" class="form-control bg-light border-0 small"
                                placeholder="Search for..." aria-label="Search" aria-describedby="basic-addon2">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="button">
                                    <i class="fas fa-search fa-sm"></i>
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">



                        <div class="topbar-divider d-none d-sm-block"></div>
                        <!-- Para mejorar la visualizacion de los usuarios se remplazo --> 
                        <!-- Nav Item - User Information -->
                            <!--
                            <li class="nav-item dropdown no-arrow">
                                <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span class="mr-2 d-none d-lg-inline text-gray-600 small"
                                        id="username">{{ auth()->user()->name }}</span>
                                    <span class="d-none" id="userCedula">{{ auth()->user()->cedula }}</span>
                                    <img class="public/img-profile rounded-circle" src="public/img/undraw_profile.svg">
                                </a> -->
                                <!-- Dropdown - User Information -->
                                <!--
                                <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                    aria-labelledby="userDropdown">

                                    <div class="dropdown-divider"></div>
                                    -->
                                    <!-- Agregar opción para cambiar contraseña -->
                                    <!--
                                    <a class="dropdown-item" href="#" data-toggle="modal"
                                        data-target="#changePasswordModal">
                                        <i class="fas fa-key fa-sm fa-fw mr-2 text-gray-400"></i>
                                        Cambiar contraseña
                                    </a>

                                    <a class="dropdown-item" href="#" data-toggle="modal"
                                        data-target="#logoutModal">
                                        <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                        Logout
                                    </a>
                                </div>
                            </li>
                            -->

                        <!-- Por el nuevo bloque de codigo -->
                            <!-- Nav Item - User Information (mejorado) -->
                        <!-- Nav Item - User Information (compat Bootstrap 4) -->
                        <li class="nav-item dropdown no-arrow">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown"
                            role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <img class="img-profile rounded-circle mr-2 border border-primary"
                                src="{{ asset('public/img/undraw_profile.svg') }}" width="36" height="36" alt="avatar">
                            <div class="d-none d-lg-block text-left">
                            <span class="mr-2 d-none d-lg-inline text-gray-800 font-weight-bold">
                                {{ auth()->user()->name }}
                            </span>
                            <small class="d-block text-gray-600">{{ auth()->user()->cedula }}</small>
                            </div>
                        </a>

                        <!-- Dropdown - User Information -->
                        <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                            aria-labelledby="userDropdown">

                            <h6 class="dropdown-header">Sesión activa</h6>

                            <a class="dropdown-item" href="#"
                                data-toggle="modal" data-target="#profileModal">
                                <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                Mi perfil
                            </a>

                            <a class="dropdown-item" href="#"
                                data-toggle="modal" data-target="#settingsModal">
                                <i class="fas fa-cog fa-sm fa-fw mr-2 text-gray-400"></i>
                                Configuración
                            </a>

                            <div class="dropdown-divider"></div>

                            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#changePasswordModal">
                            <i class="fas fa-key fa-sm fa-fw mr-2 text-gray-400"></i>
                            Cambiar contraseña
                            </a>

                            <div class="dropdown-divider"></div>

                            <form action="{{ route('logout') }}" method="POST" class="m-0">
                            @csrf
                            <button class="dropdown-item text-danger" type="submit">
                                <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-danger"></i>
                                Cerrar sesión
                            </button>
                            </form>
                        </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->


            </div>
            <!-- End of Content Wrapper -->


            <section style=" min-height: 94vh;">
                @yield('content')
            </section>
        </div>
        <!-- End of Page Wrapper -->

        <!-- Logout Modal-->
        <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                        <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                    <div class="modal-footer">
                        <button class="btn btn-primary" type="button" data-toggle="modal"
                            data-target="#changePasswordModal">
                            Cambiar contraseña
                        </button>

                        <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>

                        <a class="btn btn-primary" href="{{ route('logout') }}"
                            onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                            {{ __('Logout') }}
                        </a>

                        <form id="logout-form" action="{{ secure_url('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Change Password Modal -->
        <div class="modal fade" id="changePasswordModal" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Cambiar contraseña</h5>
                        <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <!-- Formulario para cambiar la contraseña -->
                        <form id="changePasswordForm">
                            <div class="form-group">
                                <label for="currentPassword">Contraseña Actual</label>
                                <input type="password" class="form-control" id="currentPassword" required>
                            </div>
                            <div class="form-group">
                                <label for="newPassword">Contraseña Nueva</label>
                                <input type="password" class="form-control" id="newPassword" required>
                            </div>
                            <div class="form-group">
                                <label for="confirmNewPassword">Confirmacion de la Contraseña</label>
                                <input type="password" class="form-control" id="confirmNewPassword" required>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-primary" type="button" onclick="changePassword()">Guardar
                            Cambios</button>
                        <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bootstrap core JavaScript-->
        <script src="{{ secure_asset('public/vendor/jquery/jquery.min.js') }}"></script>
        <script src="{{ secure_asset('public/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

        <!-- Core plugin JavaScript-->
        <script src="{{ secure_asset('public/vendor/jquery-easing/jquery.easing.min.js') }}"></script>

        <!-- Custom scripts for all pages-->
        <script src="{{ secure_asset('public/js/sb-admin-2.min.js') }}"></script>

        <!-- Page level plugins -->
        <script src="{{ secure_asset('public/vendor/chart.js/Chart.min.js') }}"></script>

        <!-- Page level custom scripts -->
        
        <!-- <script src="{{ secure_asset('public/js/demo/chart-area-demo.js') }}"></script>
        <script src="{{ secure_asset('public/js/demo/chart-pie-demo.js') }}"></script>-->
        <script src="{{ secure_asset('public/js/axios.min.js') }}"></script>
        

        <script>
            function cargarOpcionesMundoMujer() {

                var userCedula = '{{ auth()->user()->cedula }}';

                // Haz la llamada a la API con la cédula del usuario
                axios.get(`{{ secure_url('api/vpermises/' . auth()->user()->cedula) }}`)
                    .then(function(response) {
                        var opciones = response.data.result;

                        // Selecciona el contenedor de opciones
                        var opcionesContainer = document.getElementById('mundoMujerOptions');
                        opcionesContainer.innerHTML = ''; // Limpia el contenido actual

                        // Itera sobre las opciones y crea enlaces para cada una
                        opciones.forEach(function(opcion) {
                            // Condición para comparar el código y establecer nombre y enlace
                            if (opcion.codigo === '0001') {
                                crearEnlace('/mujer/artes', 'Artes Mujer');
                            } else if (opcion.codigo === '0002') {
                                crearEnlace('/mujer/event', 'Artes Municipio');
                            } else if (opcion.codigo === '0003') {
                                crearEnlace('/mujer/credi', 'Creditos');
                            } else if (opcion.codigo === '0004') {
                                crearEnlace('/mujer/tdq', 'Quest');
                            } else if (opcion.codigo === '0005') {
                                crearEnlace('/mujer/dq', 'Preguntas Quest');
                            } else if (opcion.codigo === '0006') {
                                crearEnlace('/mujer/lugaresApoyo', 'Lugares de apoyo');
                            } else if (opcion.codigo === '0007') {
                                crearEnlace('/mujer/mimate', 'Establecimientos Mimate');
                            } else if (opcion.codigo === '0008') {
                                crearEnlace('/mujer/profesionales', 'Profesionales de apoyo');
                            } else if (opcion.codigo === '0009') {
                                crearEnlace('/mujer/red', 'Redes');
                            } else if (opcion.codigo === '0010') {
                                crearEnlace('/mujer/rutas', 'Rutas');
                            } else if (opcion.codigo === '0011') {
                                crearEnlace('/mujer/arti', 'Normativas');
                            } else if (opcion.codigo === '0012') {
                                crearEnlace('/mujer/sletters', 'Sopa de letras');
                            } // Agrega más condiciones según sea necesario
                        });

                        // Función para crear un enlace y agregarlo al contenedor
                        function crearEnlace(href, textContent) {
                            var enlace = document.createElement('a');
                            enlace.className = 'collapse-item';
                            enlace.href = href;
                            enlace.textContent = textContent;
                            opcionesContainer.appendChild(enlace);
                        }
                    })
                    .catch(function(error) {
                        console.error(error);
                    });
            }

            function cargarOpcionesAdministracion() {
                var userCedula = '{{ auth()->user()->cedula }}';

                // Haz la llamada a la API con la cédula del usuario
                axios.get(`{{ secure_url('api/vpermises/'. auth()->user()->cedula) }}`)
                    .then(function(response) {
                        var opciones = response.data.result;

                        // Selecciona el contenedor de opciones
                        var opcionesContainer = document.getElementById('administracionOptions');
                        opcionesContainer.innerHTML = ''; // Limpia el contenido actual

                        // Itera sobre las opciones y crea enlaces para cada una
                        opciones.forEach(function(opcion) {
                            // Condición para comparar el código y establecer nombre y enlace
                            if (opcion.codigo === '0014') {
                                crearEnlace('/mujer/permisos', 'Permisos');
                                crearEnlace('/mujer/regis', 'Control Usuarios');
                            } //Agrega más condiciones según sea necesario
                        });

                        // Función para crear un enlace y agregarlo al contenedor
                        function crearEnlace(href, textContent) {
                            var enlace = document.createElement('a');
                            enlace.className = 'collapse-item';
                            enlace.href = href;
                            enlace.textContent = textContent;
                            opcionesContainer.appendChild(enlace);
                        }
                    })
                    .catch(function(error) {
                        console.error(error);
                    });
            }

            function cargarOpcionesReciclaje() {
                var userCedula = '{{ auth()->user()->cedula }}';

                // Haz la llamada a la API para obtener las opciones de menú de reciclaje
                axios.get(`{{ secure_url('api/vpermises/'. auth()->user()->cedula) }}`)
                    .then(function(response) {
                        var opciones = response.data.result;

                        // Selecciona el contenedor de opciones
                        var opcionesContainer = document.getElementById('reciclajeOptions');
                        opcionesContainer.innerHTML = ''; // Limpia el contenido actual

                        // Itera sobre las opciones y crea enlaces para cada una
                        opciones.forEach(function(opcion) {
                            // Condición para comparar el código y establecer nombre y enlace
                            if (opcion.codigo === '0015') {
                                crearEnlace('/mujer/artesReci', 'Artes Reciclaje');
                            } else if (opcion.codigo === '0016') {
                                crearEnlace('/mujer/icons', 'Iconos de Perfil');
                            } else if (opcion.codigo === '0017') {
                                crearEnlace('/mujer/atencionuser', 'Atención ciudadana');
                            } else if (opcion.codigo === '0018') {
                                crearEnlace('/mujer/lugaresreciclaje', 'Puntos Limpios');
                            } else if (opcion.codigo === '0019') {
                                crearEnlace('/mujer/cuadrosDialogo', 'Mensajes en el app');
                            } else if (opcion.codigo === '0020') {
                                crearEnlace('/mujer/recicladores', 'Registro de recicladores');
                            } else if (opcion.codigo === '0021') {
                                crearEnlace('/mujer/RUR', 'Registro ciudadano');
                            } else if (opcion.codigo === '0022') {
                                crearEnlace('/mujer/DMR', 'Puntos por material');
                            }else if (opcion.codigo === '0023') {
                                crearEnlace('/mujer/rankings', 'Estadistico');
                            }else if (opcion.codigo === '0024') {
                                crearEnlace('/mujer/prime', 'Premios');
                            }else if (opcion.codigo === '0025') {
                                crearEnlace('/mujer/redSocial', 'Redes Sociales');
                            } 
                             // Agrega más condiciones según sea necesario
                        });

                        // Función para crear un enlace y agregarlo al contenedor
                        function crearEnlace(href, textContent) {
                            var enlace = document.createElement('a');
                            enlace.className = 'collapse-item';
                            enlace.href = href;
                            enlace.textContent = textContent;
                            opcionesContainer.appendChild(enlace);
                        }
                    })
                    .catch(function(error) {
                        console.error('Error al cargar las opciones de reciclaje:', error);
                    });
            }


            // INICIO DE FUNCION PARA CARGAR OPCIONES DE "FUNCIONES VARIAS"
            function cargarOpcionesFuncionesVarias() {
                var userCedula = '{{ auth()->user()->cedula }}';
                console.log()

                // Haz la llamada a la API con la cédula del usuario
                axios.get(`{{ secure_url('api/vpermises/'. auth()->user()->cedula) }}`)
                    .then(function(response) {
                        var opciones = response.data.result;

                        // Selecciona el contenedor de opciones
                        var opcionesContainer = document.getElementById('funcionesVariasOptions');
                        opcionesContainer.innerHTML = ''; // Limpia el contenido actual

                        // Itera sobre las opciones y crea enlaces para cada una
                        opciones.forEach(function(opcion) {
                            // Condición para comparar el código y establecer nombre y enlace
                            if (opcion.codigo === '0014') {
                                crearEnlace('/mujer/permisos', 'Rendimiento');
                                crearEnlace('/mujer/rankings', 'Estadisticos');
                                crearEnlace('/mujer/estadisticos', 'Estadisticos propios');
                                crearEnlace('/mujer/tickets', 'Tickets');
                            } //Agrega más condiciones según sea necesario
                            if(opcion.codigo === '0026') {
                                crearEnlace('/mujer/ticketsUser', 'Tickets Usuario');
                            }
                        });

                        // Función para crear un enlace y agregarlo al contenedor
                        function crearEnlace(href, textContent) {
                            var enlace = document.createElement('a');
                            enlace.className = 'collapse-item';
                            enlace.href = href;
                            enlace.textContent = textContent;
                            opcionesContainer.appendChild(enlace);
                        }
                    })
                    .catch(function(error) {
                        console.error(error);
                    });
            }

            //FIN DE FUNCION PARA CARGAR OPCIONES DE "FUNCIONES VARIAS"



            // Llama a la función para cargar las opciones cuando la página se cargue
            cargarOpcionesReciclaje();
            cargarOpcionesMundoMujer();
            cargarOpcionesAdministracion();
            cargarOpcionesFuncionesVarias();
            window.addEventListener('DOMContentLoaded', cargarOpcionesMundoMujer);
            window.addEventListener('DOMContentLoaded', cargarOpcionesAdministracion);
            window.addEventListener('DOMContentLoaded', cargarOpcionesReciclaje);
            window.addEventListener('DOMContentLoaded', cargarOpcionesFuncionesVarias);


            function changePassword(userId) {
                var userId = '{{ auth()->user()->_id }}';

                var currentPassword = document.getElementById('currentPassword').value;
                var newPassword = document.getElementById('newPassword').value;
                var confirmNewPassword = document.getElementById('confirmNewPassword').value;

                // Validar que las contraseñas coincidan
                if (newPassword !== confirmNewPassword) {
                    alert('Las contraseñas no coinciden');
                    return;
                }

                // Realizar la solicitud PUT con Axios
                axios.put(`{{ secure_url('api/changePassword') }}/${userId}`, {
                        current_password: currentPassword,
                        new_password: newPassword,
                        new_password_confirmation: confirmNewPassword
                    })
                    .then(function(response) {
                        alert('Contraseña cambiada correctamente');
                        // Cerrar el modal después de cambiar la contraseña
                        $('#changePasswordModal').modal('hide');
                    })
                    .catch(function(error) {
                        console.error(error);
                        alert('Error al cambiar la contraseña');
                    });
            }

            window.addEventListener('DOMContentLoaded', function() {
                
                var userId = '{{ auth()->user()->_id }}';
                axios.get(`{{ secure_url('api/checkDefaultPassword') }}/${userId}`)
                    .then(function(response) {

                        if (response.data.isDefaultPassword) {
                            $('#changePasswordModal').modal('show');
                            console.log("La contraseña debe ser cambiada");
                        } else {
                            console.log("La contraseña del usuario no es la predeterminada");
                        }
                    })
                    .catch(function(error) {
                        console.error(error);
                    });
            });

            function eliminarUsuariosInactivos() {
                // Realizar solicitud GET a la ruta correspondiente
                axios.get(`{{ secure_url('api/UserRCGD') }}`)
                    .then(function(response) {
                        console.log('Usuarios inactivos eliminados correctamente');
                    })
                    .catch(function(error) {
                        console.error('Error al eliminar usuarios inactivos:', error);
                    });
            }

            // Función para eliminar solicitudes antiguas
            function eliminarSolicitudesAntiguas() {
                // Realizar solicitud GET a la ruta correspondiente
                axios.get(`{{ secure_url('api/SRCDES') }}`)
                    .then(function(response) {
                        console.log('Solicitudes antiguas eliminadas correctamente');
                    })
                    .catch(function(error) {
                        console.error('Error al eliminar solicitudes antiguas:', error);
                    });
            }

            // Llamar a las funciones al cargar la página
            window.addEventListener('DOMContentLoaded', function() {
                eliminarUsuariosInactivos();
                //eliminarSolicitudesAntiguas();
            });
        </script>

</body>

</html>
