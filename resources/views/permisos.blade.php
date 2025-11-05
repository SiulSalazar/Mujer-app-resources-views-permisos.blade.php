@extends('index')

@section('content')

{{-- ======= Estilos locales  ======= --}}
<style>
  .card{border-radius:.75rem}
  .input-icon{position:relative}
  .input-icon>i{position:absolute;left:.75rem;top:50%;transform:translateY(-50%);opacity:.6}
  .input-icon>.form-control{padding-left:2.25rem}
  .table-empty{padding:1rem;text-align:center;color:#6c757d}
  .btn .spinner-border{margin-right:.5rem}
  .perm-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:.75rem}
  @media (min-width:768px){ .perm-grid{grid-template-columns:repeat(4,1fr)}}

  /* ===== Scroll interno en tablas + encabezado ===== */
  .table-scroll{
    max-height: min(60vh, 520px);
    overflow-y: auto;
    overflow-x: auto;
    border-radius: .5rem;
  }
  .table-sticky thead th{
    position: sticky; top: 0; background: #f8f9fa; z-index: 2;
  }
  .table-scroll::-webkit-scrollbar{height:10px;width:10px}
  .table-scroll::-webkit-scrollbar-thumb{background:#cfd4da;border-radius:8px}
  .table-scroll:hover::-webkit-scrollbar-thumb{background:#b6bcc4}

  /* ===== Skeleton simple ===== */
  .skel td{padding:.75rem}
  .skel .placeholder{display:inline-block;height:1rem;width:100%}
  /* Chips descriptivos para permisos */
  .chip-perm{
    display:inline-flex; align-items:center; gap:.35rem;
    padding:.15rem .5rem; border-radius:999px; font-size:.85rem;
    line-height:1; white-space:nowrap;
  }
  .chip-yes{ background:#e7f6ec; color:#1e7e34; }   /* verde suave */
  .chip-no { background:#fde7ea; color:#b02a37; }   /* rojo suave */
  .chip-perm i{ font-size:1rem; }
  .pager{display:flex;flex-wrap:wrap;gap:.5rem;align-items:center;justify-content:flex-end}
  .pager .page-link{border:1px solid #dee2e6;padding:.25rem .6rem;border-radius:.375rem;background:#fff}
  .pager .page-link[disabled]{opacity:.5;pointer-events:none}
  .pager .active>.page-link{background:#0d6efd;color:#fff;border-color:#0d6efd}
  .pager .page-size{display:flex;align-items:center;gap:.5rem;margin-right:auto}

</style>

{{-- ======= Dependencias visuales para esta vista ======= --}}
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>

<div class="container-fluid py-4">
  <div class="text-center mb-4">
    <h2 class="fw-bold text-primary"><i class="bi bi-shield-lock-fill"></i> Gestión de Permisos y Funciones</h2>
  </div>

  {{-- =================== Registro de Función =================== --}}
  <div class="card shadow mb-4 border-0">
    <div class="card-header bg-primary text-white">
      <h5 class="mb-0"><i class="bi bi-person-plus-fill"></i> Registro de Función</h5>
    </div>
    <div class="card-body">
      <h6 class="text-muted mb-3">Formulario de Ingreso</h6>

      <form id="funcionesForm" method="post">
        @csrf
        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label">Código</label>
            <div class="input-icon">
              <i class="bi bi-upc-scan"></i>
              <input type="text" name="codigo" class="form-control" required>
            </div>
          </div>
          <div class="col-md-8">
            <label class="form-label">Nombre</label>
            <div class="input-icon">
              <i class="bi bi-tag"></i>
              <input type="text" name="nombre" class="form-control" required>
            </div>
          </div>
        </div>
        <button type="button" class="btn btn-primary mt-3" id="submitForm">
          <span class="spinner-border spinner-border-sm d-none" id="btnLoad0" role="status" aria-hidden="true"></span>
          <span>Subir Función</span>
        </button>
      </form>
    </div>
  </div>

  {{-- =================== Funciones ingresadas =================== --}}
  <div class="container-fluid px-0">
    <h5 class="mb-1">Funciones Ingresadas</h5>
    <p class="text-muted">Lista de Funciones.</p>

    <div class="card shadow mb-4">
      <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Funciones</h6>
      </div>
      <div class="card-body">
        <div class="row mb-3">
          <div class="col-lg-6">
            <div class="input-icon">
              <i class="bi bi-search"></i>
              <input type="text" class="form-control" id="searchInput" placeholder="Buscar en la tabla...">
            </div>
          </div>
        </div>
        <div class="table-responsive table-scroll">
          <table class="table table-bordered align-middle table-sticky" id="dataTable" width="100%" cellspacing="0">
            <thead>
              <tr>
                <th>Código</th>
                <th>Nombre</th>
                <th class="text-end">Acciones</th>
              </tr>
            </thead>
            <tbody id="articulos-table"></tbody>
          </table>
          <div class="table-empty d-none" id="emptyFunciones">No hay funciones registradas.</div>
        </div>
        <!-- Paginación Funciones -->
        <div class="d-flex align-items-center mt-2">
          <div class="page-size">
            <label class="text-muted small">Filas por página</label>
            <select id="funcPageSize" class="form-select form-select-sm" style="width:auto">
              <option>10</option><option>20</option><option>50</option>
            </select>
          </div>
          <nav id="funcPager" class="pager"></nav>
        </div>

      </div>
    </div>
  </div>

  {{-- =================== Formulario: Permisos =================== --}}
  <div class="container-fluid px-0">
    <h5 class="mb-1">Formulario de Ingreso</h5>
    <p class="text-muted">Ingresa permisos para usuarios.</p>

    <div class="card shadow mb-4">
      <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Formulario</h6>
      </div>
      <div class="card-body">
        <form id="permisosForm" method="post">
          @csrf
          <div class="row g-3">
            <div class="col-md-3">
              <label class="form-label">Código</label>
              <div class="input-icon">
                <i class="bi bi-hash"></i>
                <input type="text" name="codigo" class="form-control" id="codigo" required readonly>
              </div>
            </div>

            <div class="col-md-5">
              <label class="form-label">Nombre de Función</label>
              <select name="Funcion" class="form-control" id="funcionSelect" required></select>
            </div>

            <div class="col-md-4">
              <label class="form-label">Número de Cédula</label>
              <div class="input-icon">
                <i class="bi bi-person-vcard"></i>
                <input type="text" name="user" class="form-control" id="cedulaInput" required>
              </div>
              <button type="button" class="btn btn-outline-secondary btn-sm mt-2" id="buscarNombreBtn">
                <i class="bi bi-search"></i> Buscar Nombre
              </button>
            </div>

            <div class="col-12">
              <label class="form-label">Nombre del Usuario</label>
              <input type="text" name="UserName" class="form-control" id="nombreUsuario" required readonly>
            </div>
          </div>

          {{-- Switches de permisos --}}
          <div class="perm-grid mt-3">
          {{-- Seleccionar todos --}}
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="sw-all">
              <label class="form-check-label fw-semibold" for="sw-all">Conceder todos los permisos</label>
            </div>

            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" name="read" id="sw-read">
              <label class="form-check-label" for="sw-read">Ver (solo lectura)</label>
            </div>

            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" name="write" id="sw-write">
              <label class="form-check-label" for="sw-write">Crear (agregar nuevos registros)</label>
            </div>

            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" name="update" id="sw-update">
              <label class="form-check-label" for="sw-update">Editar (modificar existentes)</label>
            </div>

            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" name="delete" id="sw-delete">
              <label class="form-check-label" for="sw-delete">Eliminar (borrar registros)</label>
            </div>
          </div>

          <small class="text-muted d-block mt-2">
            Consejo: “Conceder todos los permisos” marcará o desmarcará las cuatro opciones.
          </small>

          <button type="button" class="btn btn-primary mt-3" id="submitForm1">
            <span class="spinner-border spinner-border-sm d-none" id="btnLoad1" role="status" aria-hidden="true"></span>
            <span>Guardar Permisos</span>
          </button>
        </form>
      </div>
    </div>
  </div>

  {{-- =================== Permisos Ingresados =================== --}}
  <div class="container-fluid px-3 px-lg-4">  <!-- Se agrega padding lateral -->
    <h5 class="mb-1">Permisos Ingresados</h5>
    <p class="text-muted">Lista de Permisos.</p>

    <div class="card shadow mb-4">
      <div class="card-header py-3 d-flex align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary" id="tituloPermisos">Redes Sociales</h6>
        <button class="btn btn-outline-primary btn-sm" id="btnExportPerm">
          <i class="bi bi-download"></i> Exportar CSV
        </button>
      </div>
      <div class="card-body">
        <div class="row mb-3">
          <div class="col-lg-6">
            <div class="input-icon">
              <i class="bi bi-search"></i>
              <input type="text" class="form-control" id="searchInput1" placeholder="Buscar en la tabla...">
            </div>
          </div>
        </div>
        <div class="table-responsive table-scroll">
          <table class="table table-bordered align-middle table-sticky" id="dataTable" width="100%" cellspacing="0">
            <thead>
              <tr>
                <th>Código</th>
                <th>Usuario</th>
                <th title="Permite ver información">Ver</th>
                <th title="Permite crear nuevos registros">Crear</th>
                <th title="Permite modificar registros">Editar</th>
                <th title="Permite eliminar registros">Eliminar</th>
                <th class="text-end">Acciones</th>
              </tr>
            </thead>

            <tbody id="permisos-table"></tbody>
          </table>
          <div class="table-empty d-none" id="emptyPermisos">No hay permisos registrados para esta función.</div>
        </div>
        <!-- Paginación Permisos -->
        <div class="d-flex align-items-center mt-2">
          <div class="page-size">
            <label class="text-muted small">Filas por página</label>
            <select id="permPageSize" class="form-select form-select-sm" style="width:auto">
              <option>10</option><option>20</option><option>50</option>
            </select>
          </div>
          <nav id="permPager" class="pager"></nav>
        </div>

      </div>
    </div>
  </div>
</div>

{{-- =================== Modal de confirmación reutilizable =================== --}}
<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="confirmTitle">Confirmar eliminación</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <p>¿Seguro que deseas eliminar <strong id="confirmTarget">este registro</strong>?</p>
        <div class="alert alert-warning small mb-0">
          <i class="bi bi-exclamation-triangle me-1"></i> Esta acción no se puede deshacer.
        </div>
      </div>
      <div class="modal-footer">
        {{-- id para cerrar explícitamente desde JS --}}
        <button type="button" class="btn btn-outline-secondary" id="confirmCancel" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-danger" id="confirmYes">
          <span class="spinner-border spinner-border-sm d-none" id="confirmSpinner"></span>
          Eliminar
        </button>
      </div>
    </div>
  </div>
</div>

{{-- =================== JS (Axios ya lo incluyes) =================== --}}
<script src="{{ secure_asset('public/js/axios.min.js') }}"></script>
<script>
  // ===== Helpers UX =====
  function toastOK(msg){ Swal.fire({icon:'success',title: msg || 'Operación exitosa', timer:1400, showConfirmButton:false}); }
  function toastERR(msg){ Swal.fire({icon:'error',title: 'Error', text: msg || 'Algo salió mal'}); }
  function btnLoading(btnId, spinnerId, state){
    const b=document.getElementById(btnId), s=document.getElementById(spinnerId);
    if(!b||!s) return; b.disabled=!!state; s.classList.toggle('d-none', !state);
  }

  // Badges Sí/No
  const badge = (v) => `<span class="badge ${v ? 'bg-success' : 'bg-secondary'}">${v ? 'Sí' : 'No'}</span>`;

  // Skeleton simple
  function renderSkeleton(tbodyId, cols = 7, rows = 4){
    const tb = document.getElementById(tbodyId);
    if(!tb) return;
    let html = '';
    for(let i=0;i<rows;i++){
      html += `<tr class="skel">` + Array.from({length: cols})
        .map(()=>`<td><span class="placeholder w-100"></span></td>`).join('') + `</tr>`;
    }
    tb.innerHTML = html;
  }

  // Exportar CSV (omite la última columna: Acciones)
  function exportCSV(tbodyId, filename){
    const rows = [...document.querySelectorAll(`#${tbodyId} tr`)]
      .map(tr => {
        const cells = [...tr.querySelectorAll('td')];
        if (!cells.length) return null;
        const usable = cells.slice(0, cells.length - 1).map(td => {
          const txt = td.innerText.replace(/\s+/g,' ').trim();
          return `"${txt.replace(/"/g,'""')}"`;
        });
        return usable.join(',');
      })
      .filter(Boolean);
    const blob = new Blob([rows.join('\n')], {type:'text/csv;charset=utf-8;'});
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a'); a.href = url; a.download = filename || 'permisos.csv'; a.click();
    URL.revokeObjectURL(url);
  }

  // ===== Modal de confirmación (robusto, frontend-only) =====
  let __confirmModal = null;
  function getConfirmModal() {
    const modalEl = document.getElementById('confirmModal');
    if (!__confirmModal) {
      __confirmModal = new bootstrap.Modal(modalEl, { backdrop: 'static', keyboard: false });
    }
    return { modalEl, modal: __confirmModal };
  }
  function showConfirm(text='este registro', title='Confirmar eliminación'){
    return new Promise((resolve)=>{
      const { modalEl, modal } = getConfirmModal();
      document.getElementById('confirmTitle').textContent  = title;
      document.getElementById('confirmTarget').textContent = text;

      const yes    = document.getElementById('confirmYes');
      const cancel = document.getElementById('confirmCancel');

      yes.onclick = null; cancel.onclick = null;

      const onHidden = () => { modalEl.removeEventListener('hidden.bs.modal', onHidden); resolve(false); };
      modalEl.addEventListener('hidden.bs.modal', onHidden, { once:true });

      yes.onclick = () => { modalEl.removeEventListener('hidden.bs.modal', onHidden); resolve(true); modal.hide(); };
      cancel.onclick = () => { modalEl.removeEventListener('hidden.bs.modal', onHidden); resolve(false); modal.hide(); };

      modal.show();
    });
  }

  // Mejorar select de funciones (Choices.js) y autocompletar código
  let funcionChoices=null;
  function enhanceFuncionSelect(){
    const el=document.getElementById('funcionSelect');
    if(funcionChoices){ funcionChoices.destroy(); }
    funcionChoices = new Choices(el, { searchPlaceholderValue:'Buscar función...', shouldSort:false, removeItemButton:true, allowHTML:true });
    el.addEventListener('change', ()=>{
      const opt=el.selectedOptions[0];
      document.getElementById('codigo').value = opt ? (opt.dataset.codigo || '') : '';
    });
  }

  // ====== Tu lógica existente + mejoras ======
  var userCedula = '{{ auth()->user()->cedula }}';
  

  document.addEventListener('DOMContentLoaded', function() {
    actualizarTablaDatos();
    actualizarTablaPermisos();
    actualizarselect1();

    // Ajuste dinámico de altura
    fitScrollArea('.table-scroll', 260);

    // Tooltips Bootstrap
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => new bootstrap.Tooltip(el));

    // Exportar CSV
    document.getElementById('btnExportPerm')?.addEventListener('click', () => {
      exportCSV('permisos-table', 'permisos.csv');
    });

    // Validación/máscara suave de cédula
    document.getElementById('cedulaInput')?.addEventListener('input', (e) => {
      const el = e.target;
      el.value = el.value.replace(/\D/g,'').slice(0, 10);
      el.classList.toggle('is-invalid', el.value.length > 0 && el.value.length < 10);
    });
  });

    function buildPager(containerId, page, totalPages, onGo) {
  const el = document.getElementById(containerId);
  if (!el) return;
  const btn = (label, p, disabled=false, active=false) =>
    `<button class="page-link ${active?'fw-bold':''}" ${disabled?'disabled':''} data-page="${p}">${label}</button>`;

  let html = '';
  html += btn('«', 1, page===1);
  html += btn('‹', Math.max(1, page-1), page===1);

  // rango corto (1..n) con ventana
  const win = 2;
  const start = Math.max(1, page-win);
  const end   = Math.min(totalPages, page+win);
  if (start > 1) html += '<span class="text-muted small">…</span>';
  for (let p=start; p<=end; p++){
    html += `<span class="${p===page?'active':''}">` + btn(p, p, false, p===page) + `</span>`;
  }
  if (end < totalPages) html += '<span class="text-muted small">…</span>';

  html += btn('›', Math.min(totalPages, page+1), page===totalPages || totalPages===0);
  html += btn('»', totalPages, page===totalPages || totalPages===0);

  el.innerHTML = html;

  // Delegación
  el.querySelectorAll('.page-link[data-page]').forEach(b=>{
    b.addEventListener('click', ()=> onGo(parseInt(b.dataset.page,10)));
  });
}

function slicePage(arr, page, size){
  const total = arr.length;
  const totalPages = Math.max(1, Math.ceil(total / size));
  const p = Math.min(Math.max(1, page), totalPages);
  const start = (p-1) * size;
  return { page: p, totalPages, rows: arr.slice(start, start + size) };
}

  function toggleEmpty(tbodyId, emptyId){
    const tb=document.getElementById(tbodyId);
    const empty=document.getElementById(emptyId);
    const hasRows=tb && tb.querySelector('tr');
    if(empty) empty.classList.toggle('d-none', !!hasRows);
  }

  function fitScrollArea(selector, offset = 260) {
    document.querySelectorAll(selector).forEach(el=>{
      const h = Math.max(300, window.innerHeight - offset);
      el.style.maxHeight = h + 'px';
    });
  }
  window.addEventListener('resize', ()=>fitScrollArea('.table-scroll', 260));

    // === Chips descriptivos de permisos (sí/no) ===
  const chipPerm = (v, accion) => `
    <span class="chip-perm ${v ? 'chip-yes':'chip-no'}"
          title="${v ? 'Este usuario puede ' + accion : 'Este usuario NO puede ' + accion}">
      <i class="bi ${v ? 'bi-check-circle-fill' : 'bi-x-circle-fill'}"></i>
      <span>${v ? 'Permitido' : 'No permitido'}</span>
    </span>
  `;
  
  function actualizarTablaPermisos() {
  const tableBody = document.getElementById('permisos-table');
  renderSkeleton('permisos-table', 7, 4);

  axios.get(`{{ secure_url('api/userpermises/' . auth()->user()->cedula) }}`)
    .then(function(response) {
      PERM_ALL = (response.data.result || []).sort((a,b)=> a.codigo.localeCompare(b.codigo));
      PERM_FILTERED = [...PERM_ALL];
      permPage = 1;
      renderPermTable();
      // page size selector
      document.getElementById('permPageSize')?.addEventListener('change', (e)=>{
        permPageSize = parseInt(e.target.value, 10) || 10; permPage = 1; renderPermTable();
      });
      // buscador
      hookSearch('searchInput1', 'PERM');
    })
    .catch(function(error) {
      console.error(error);
      tableBody.innerHTML = '';
      toastERR('No se pudo cargar la lista de permisos');
    });
}

function renderPermTable(){
  const tb = document.getElementById('permisos-table');
  tb.innerHTML = '';
  const { page, totalPages, rows } = slicePage(PERM_FILTERED, permPage, permPageSize);
  permPage = page;

  rows.forEach(permiso=>{
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td>${permiso.codigo}</td>
      <td>${permiso.user}</td>
      <td>${chipPerm(permiso.read, 'ver')}</td>
      <td>${chipPerm(permiso.write, 'crear')}</td>
      <td>${chipPerm(permiso.update, 'editar')}</td>
      <td>${chipPerm(permiso.delete, 'eliminar')}</td>
      <td class="text-end">
        <button class="btn btn-danger btn-sm" data-action="del-perm" data-id="${permiso._id}" data-label="Permiso de ${permiso.user} • ${permiso.codigo}">
          Eliminar
        </button>
      </td>
    `;
    tb.appendChild(tr);
  });

  buildPager('permPager', permPage, totalPages, (p)=>{ permPage = p; renderPermTable(); });
  toggleEmpty('permisos-table','emptyPermisos');
}


  // ===== Estado de paginación (frontend) =====
  let FUNC_ALL = [];          // dataset completo funciones
  let FUNC_FILTERED = [];     // dataset filtrado por buscador
  let funcPage = 1;
  let funcPageSize = 10;

  let PERM_ALL = [];          // dataset completo permisos
  let PERM_FILTERED = [];     // dataset filtrado por buscador
  let permPage = 1;
  let permPageSize = 10;


  function actualizarTablaDatos() {
  const tableBody = document.getElementById('articulos-table');
  renderSkeleton('articulos-table', 3, 4);

  axios.get(`{{ secure_url('api/servicesfun/' . auth()->user()->cedula) }}`)
    .then(function(response) {
      FUNC_ALL = (response.data.result || []).sort((a,b)=> a.codigo.localeCompare(b.codigo));
      FUNC_FILTERED = [...FUNC_ALL];
      funcPage = 1;
      renderFuncTable();
      // page size selector
      document.getElementById('funcPageSize')?.addEventListener('change', (e)=>{
        funcPageSize = parseInt(e.target.value, 10) || 10; funcPage = 1; renderFuncTable();
      });
      // buscador
      hookSearch('searchInput', 'FUNC');
    })
    .catch(function(error) {
      console.error(error);
      tableBody.innerHTML = '';
      toastERR('No se pudo cargar la lista de funciones');
    });
}

function renderFuncTable(){
  const tb = document.getElementById('articulos-table');
  tb.innerHTML = '';
  const { page, totalPages, rows } = slicePage(FUNC_FILTERED, funcPage, funcPageSize);
  funcPage = page;

  rows.forEach(dato=>{
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td>${dato.codigo}</td>
      <td>${dato.nombre}</td>
      <td class="text-end">
        <button class="btn btn-danger btn-sm" data-action="del-func" data-id="${dato.codigo}" data-label="Función ${dato.nombre} (${dato.codigo})">
          Eliminar
        </button>
      </td>
    `;
    tb.appendChild(tr);
  });

  buildPager('funcPager', funcPage, totalPages, (p)=>{ funcPage = p; renderFuncTable(); });
  toggleEmpty('articulos-table','emptyFunciones');
}


  function agregarFuncionalidadBusqueda(inputId, tableId) {
    var searchInput = document.getElementById(inputId);
    var table = document.getElementById(tableId);
    if(!searchInput || !table) return;

    let t;
    searchInput.oninput = function() {
      clearTimeout(t);
      const filter = this.value.toLowerCase().trim();
      t = setTimeout(()=>{
        Array.from(table.getElementsByTagName('tr')).forEach(tr=>{
          tr.style.display = tr.textContent.toLowerCase().includes(filter) ? '' : 'none';
        });
      }, 120);
    };
  }

    function hookSearch(inputId, type){ // type: 'FUNC' | 'PERM'
  const input = document.getElementById(inputId);
  if(!input) return;

  let t;
  input.oninput = function(){
    clearTimeout(t);
    const q = this.value.toLowerCase().trim();
    t = setTimeout(()=>{
      if(type==='FUNC'){
        FUNC_FILTERED = !q ? [...FUNC_ALL] :
          FUNC_ALL.filter(x => (`${x.codigo} ${x.nombre}`).toLowerCase().includes(q));
        funcPage = 1; renderFuncTable();
      }else{
        PERM_FILTERED = !q ? [...PERM_ALL] :
          PERM_ALL.filter(x => (`${x.codigo} ${x.user} ${x.read} ${x.write} ${x.update} ${x.delete}`).toLowerCase().includes(q));
        permPage = 1; renderPermTable();
      }
    }, 120);
  };
}

  // === Eliminar con modal de confirmación ===
  async function eliminarDato(codigo, labelText) {
    const ok = await showConfirm(labelText || `la función ${codigo}`);
    if(!ok) return;
    try{
      btnLoading('confirmYes','confirmSpinner',true);
      const res = await axios.delete(`{{ secure_url('api/servicefun') }}/${codigo}/${userCedula}`);
      if (res.data.message === "Deleted") {
        toastOK('Función eliminada');
        actualizarTablaPermisos();
        actualizarTablaDatos();
      }
    }catch(e){
      console.error(e); toastERR('Error al eliminar la función');
    }finally{
      btnLoading('confirmYes','confirmSpinner',false);
    }
  }

  async function eliminarPermiso(permisoId, labelText) {
    const ok = await showConfirm(labelText || 'este permiso');
    if(!ok) return;
    try{
      btnLoading('confirmYes','confirmSpinner',true);
      const res = await axios.delete(`{{ secure_url('api/userpermis') }}/${permisoId}/${userCedula}`);
      if (res.data.message === "Deleted") {
        toastOK('Permiso eliminado');
        actualizarTablaPermisos();
      }
    }catch(e){
      console.error(e); toastERR('Error al eliminar el permiso');
    }finally{
      btnLoading('confirmYes','confirmSpinner',false);
    }
  }

  // Delegación: botones de eliminar
  document.addEventListener('click', function(e){
    const btn = e.target.closest('button[data-action]');
    if(!btn) return;
    const action = btn.dataset.action;
    if(action==='del-func') eliminarDato(btn.dataset.id, btn.dataset.label);
    if(action==='del-perm') eliminarPermiso(btn.dataset.id, btn.dataset.label);
  });

  // === Guardar permisos ===
  document.getElementById('submitForm1').addEventListener('click', function() {
    const cedulaInput = document.querySelector('input[name="user"]');
    const nombreUsuarioInput = document.getElementById('nombreUsuario');
    const codigoInput1 = document.getElementById('codigo');
    const form = document.getElementById('permisosForm');
    const formData = new FormData(form);

    if (nombreUsuarioInput.value.trim() === '' || cedulaInput.value.trim() === '' || codigoInput1.value.trim() === '') {
      toastERR('Completa todos los campos antes de guardar.');
      return;
    }

    btnLoading('submitForm1','btnLoad1',true);
    axios.post(`{{ secure_url('api/userpermis/' . auth()->user()->cedula) }}`, formData)
      .then(function(response) {
        if (response.data.result) {
          toastOK('Permisos guardados');
          form.reset();
          actualizarTablaPermisos();
        }
      })
      .catch(function(error) {
        console.error(error);
        toastERR('No se pudo guardar. ¿El permiso ya existe?');
      })
      .finally(()=> btnLoading('submitForm1','btnLoad1',false));
  });

  // === Buscar nombre por cédula ===
  document.getElementById('buscarNombreBtn').addEventListener('click', function() {
    const cedulaInput = document.getElementById('cedulaInput');
    const nombreUsuarioInput = document.getElementById('nombreUsuario');

    axios.get(`{{ secure_url('api/usersystem/?cedula=') }}${cedulaInput.value}`)
      .then(function(response) {
        const users = response.data.result || [];
        if (users.length > 0) {
          nombreUsuarioInput.value = users[0].name;
        } else {
          toastERR('No se encontró un nombre asociado a esta cédula');
          nombreUsuarioInput.value = '';
        }
      })
      .catch(function(error) {
        console.error(error);
        toastERR('Error al buscar el usuario');
      });
  });

  // === Poblar select funciones + Choices ===
  function actualizarselect1() {
    const select = document.getElementById('funcionSelect');
    select.innerHTML = '';

    axios.get(`{{ secure_url('api/servicesfun/' . auth()->user()->cedula) }}`)
      .then(function(response) {
        const funciones = response.data.result || [];

        const optionNone = document.createElement('option');
        optionNone.value = '';
        optionNone.textContent = 'Ninguna';
        select.appendChild(optionNone);

        funciones.forEach(function(funcion) {
          const option = document.createElement('option');
          option.value = funcion.nombre;
          option.textContent = funcion.nombre;
          option.dataset.codigo = funcion.codigo;
          select.appendChild(option);
        });

        enhanceFuncionSelect();
      })
      .catch(function(error) {
        console.error(error);
        toastERR('No se pudo cargar el listado de funciones');
      });
  }

  // === Guardar función ===
  document.getElementById('submitForm').addEventListener('click', function() {
    const codigoInput = document.querySelector('input[name="codigo"]');
    const nombreInput = document.querySelector('input[name="nombre"]');

    if (codigoInput.value.trim() === '' || nombreInput.value.trim() === '') {
      toastERR('Completa todos los campos antes de guardar.');
      return;
    }

    btnLoading('submitForm','btnLoad0',true);
    axios.post(`{{ secure_url('api/servicefun/' . auth()->user()->cedula) }}`, {
      codigo: codigoInput.value,
      nombre: nombreInput.value
    })
    .then(function(response) {
      if (response.data.result) {
        toastOK('Función guardada');
        document.getElementById('funcionesForm').reset();
        actualizarTablaDatos();
      }
    })
    .catch(function(error) {
      console.error(error);
      toastERR('Error al guardar la función');
    })
    .finally(()=> btnLoading('submitForm','btnLoad0',false));
  });
</script>

@endsection
