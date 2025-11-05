@extends('index')

@section('content')

{{-- ======= Estilos locales ======= --}}
<style>
  .card{border-radius:.75rem}
  .input-icon{position:relative}
  .input-icon>i{position:absolute;left:.75rem;top:50%;transform:translateY(-50%);opacity:.6}
  .input-icon>.form-control{padding-left:2.25rem}
  .btn .spinner-border{margin-right:.5rem}

  /* Tabla con scroll y thead fijo */
  .table-scroll{max-height:min(60vh,520px);overflow:auto;border-radius:.5rem}
  .table-sticky thead th{position:sticky;top:0;background:#f8f9fa;z-index:2}

  /* Badges de estado */
  .badge-soft-success{background:#e7f6ec;color:#1e7e34}
  .badge-soft-danger{background:#fde7ea;color:#b02a37}

  /* Espaciado lateral similar al módulo de permisos */
  .section-wrap{padding-left:1rem;padding-right:1rem}
  @media (min-width:992px){ .section-wrap{padding-left:1.5rem;padding-right:1.5rem} }

  /* Barra de fuerza contraseña (simple visual) */
  .pw-meter{height:6px;border-radius:4px;background:#e9ecef;overflow:hidden}
  .pw-meter>span{display:block;height:100%;transition:width .25s}
    

</style>

{{-- ======= Dependencias UI ======= --}}
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="container-fluid section-wrap py-3">
  <div class="text-center mb-4">
    <h2 class="fw-bold text-primary"><i class="bi bi-people-fill"></i> Control de Usuarios</h2>
    <p class="text-muted mb-0">Administra los usuarios registrados y su acceso al sistema.</p>
  </div>

  {{-- =================== Formulario de registro =================== --}}
  <div class="card shadow border-0 mb-4">
    <div class="card-header bg-primary text-white">
      <h5 class="mb-0"><i class="bi bi-person-plus-fill"></i> Formulario de Registro</h5>
    </div>
    <div class="card-body">
      <form id="registroUsuarioForm" method="post" autocomplete="off">
        @csrf
        <div class="row g-3">
          <div class="col-lg-6">
            <label class="form-label">Nombre</label>
            <div class="input-icon">
              <i class="bi bi-person-circle"></i>
              <input type="text" name="name" class="form-control" placeholder="Nombre y apellido" required>
            </div>
          </div>
          <div class="col-lg-6">
            <label class="form-label">Cédula</label>
            <div class="input-icon">
              <i class="bi bi-credit-card-2-front"></i>
              <input type="text" name="cedula" class="form-control" placeholder="Ej.: 0605123456" required>
            </div>
          </div>

          <div class="col-lg-6">
            <label class="form-label">Contraseña</label>
            <div class="input-group">
              <div class="input-icon flex-grow-1">
                <i class="bi bi-lock-fill"></i>
                <input type="password" name="password" id="pw" class="form-control" placeholder="Mínimo 8 caracteres" required>
              </div>
              <button class="btn btn-outline-secondary" type="button" id="togglePw"><i class="bi bi-eye"></i></button>
            </div>
            <div class="pw-meter mt-2" aria-hidden="true"><span id="pwBar" style="width:0;background:#dc3545"></span></div>
            <small id="pwHint" class="text-muted">Usa letras y números para mayor seguridad.</small>
          </div>

          <div class="col-lg-6">
            <label class="form-label">Confirmar Contraseña</label>
            <div class="input-group">
              <div class="input-icon flex-grow-1">
                <i class="bi bi-lock-fill"></i>
                <input type="password" name="password_confirmation" id="pw2" class="form-control" placeholder="Repite la contraseña" required>
              </div>
              <button class="btn btn-outline-secondary" type="button" id="togglePw2"><i class="bi bi-eye"></i></button>
            </div>
          </div>
        </div>

        <button type="submit" class="btn btn-primary mt-3" id="submitRegistroUsuario">
          <span class="spinner-border spinner-border-sm d-none" id="btnLoad" role="status"></span>
          <span>Registrar Usuario</span>
        </button>
      </form>
    </div>
  </div>

  {{-- =================== Usuarios Ingresados =================== --}}
  <div class="mb-2 d-flex align-items-baseline justify-content-between">
    <div>
      <h5 class="mb-0">Usuarios Ingresados</h5>
      <small class="text-muted">Si restableces la contraseña, la nueva será <code>password</code>.</small>
    </div>
    <div class="text-muted small">Total: <strong id="totalUsers">0</strong></div>
  </div>

  <div class="card shadow border-0">
    <div class="card-header py-3 d-flex align-items-center justify-content-between">
      <h6 class="m-0 font-weight-bold text-primary"><i class="bi bi-people"></i> Usuarios Registrados</h6>
      <button class="btn btn-outline-primary btn-sm" id="btnExportCsv"><i class="bi bi-download"></i> Exportar CSV</button>
    </div>
    <div class="card-body">
      <div class="row mb-3">
        <div class="col-lg-6">
          <div class="input-icon">
            <i class="bi bi-search"></i>
            <input type="text" class="form-control" id="searchInput" placeholder="Buscar por cédula o nombre...">
          </div>
        </div>
      </div>

      <div class="table-responsive table-scroll">
        <table class="table table-bordered table-sticky align-middle mb-0">
          <thead>
            <tr>
              <th style="min-width:140px">Cédula</th>
              <th style="min-width:220px">Usuario</th>
              <th style="min-width:160px">Contraseña</th>
              <th class="text-end" style="min-width:140px">Acciones</th>
            </tr>
          </thead>
          <tbody id="usuarios-table"></tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script src="{{ secure_asset('public/js/axios.min.js') }}"></script>
<script>
  // ===== Utilidades UI =====
  function toastOK(msg){ Swal.fire({icon:'success',title: msg || 'Operación exitosa', timer:1300, showConfirmButton:false}); }
  function toastERR(msg){ Swal.fire({icon:'error',title:'Error', text: msg || 'Ocurrió un problema'}); }
  function confirmDlg(title, text){ 
    return Swal.fire({title, text, icon:'warning', showCancelButton:true, confirmButtonText:'Sí, continuar', cancelButtonText:'Cancelar'}); 
  }
  function btnLoading(state){
    const b=document.getElementById('submitRegistroUsuario'), s=document.getElementById('btnLoad');
    if(!b||!s) return; b.disabled=!!state; s.classList.toggle('d-none', !state);
  }

  // ===== Password helpers (mostrar/ocultar y "fuerza" simple) =====
  const pw = document.getElementById('pw');
  const pw2 = document.getElementById('pw2');
  document.getElementById('togglePw').onclick = ()=>{ pw.type = pw.type==='password'?'text':'password'; };
  document.getElementById('togglePw2').onclick= ()=>{ pw2.type= pw2.type==='password'?'text':'password'; };

  pw?.addEventListener('input', ()=>{
    const v = pw.value || '';
    const score = Math.min(100, (v.length>=8?40:10) + (/[A-Z]/.test(v)?15:0) + (/[a-z]/.test(v)?15:0) + (/\d/.test(v)?15:0) + (/[^A-Za-z0-9]/.test(v)?15:0));
    const bar = document.getElementById('pwBar');
    bar.style.width = score + '%';
    bar.style.background = score<40 ? '#dc3545' : score<70 ? '#ffc107' : '#28a745';
  });

  // ===== Estado global de usuarios (para exportar/buscar) =====
  let usuariosData = [];

  // ===== Carga inicial =====
  document.addEventListener('DOMContentLoaded', ()=>{
    actualizarTablaUsuarios();
  });

  // ===== Registrar Usuario =====
  var userCedula = '{{ auth()->user()->cedula }}';
  document.getElementById('registroUsuarioForm').addEventListener('submit', function(event) {
    event.preventDefault();

    const name = this.querySelector('[name="name"]').value.trim();
    const cedula = this.querySelector('[name="cedula"]').value.trim();
    const password = this.querySelector('[name="password"]').value.trim();
    const passwordConfirmation = this.querySelector('[name="password_confirmation"]').value.trim();

    if(!name || !cedula || !password){ return toastERR('Completa todos los campos.'); }
    if(password !== passwordConfirmation){ return toastERR('Las contraseñas no coinciden.'); }

    const formData = new FormData(this);
    btnLoading(true);
    axios.post(`{{ secure_url('api/registro')}}`, formData)
      .then(function(response) {
        if (response.data.result) {
          toastOK('Usuario registrado con éxito');
          document.getElementById('registroUsuarioForm').reset();
          document.getElementById('pwBar').style.width = '0';
          actualizarTablaUsuarios();
        }
      })
      .catch(function(error) {
        console.error(error);
        toastERR('No se pudo registrar. Verifica: contraseña mínimo 8 caracteres y cédula de 10.');
      })
      .finally(()=> btnLoading(false));
  });

  // ===== Render tabla =====
  function renderUsuariosTable(list){
    const tableBody = document.getElementById('usuarios-table');
    tableBody.innerHTML = '';

    list.forEach(function(usuario) {
      const row = document.createElement('tr');
      row.id = `usuario-${usuario._id}`;

      row.innerHTML = `
        <td>${usuario.cedula || ''}</td>
        <td>${usuario.name || ''}</td>
        <td>
          <button class="btn btn-warning btn-sm" data-action="reset" data-id="${usuario._id}" title="Restablecer contraseña a 'password'">
            <i class="bi bi-key"></i> <span class="d-none d-sm-inline">Restablecer</span>
          </button>
        </td>
        <td class="text-end">
          <button class="btn btn-danger btn-sm" data-action="del" data-id="${usuario._id}" title="Eliminar usuario">
            <i class="bi bi-trash"></i> <span class="d-none d-sm-inline">Eliminar</span>
          </button>
        </td>
      `;
      tableBody.appendChild(row);
    });

    document.getElementById('totalUsers').textContent = list.length;
  }

  // ===== Obtener y refrescar datos =====
  function actualizarTablaUsuarios() {
    axios.get(`{{ secure_url('api/registeruser')}}`)
      .then(function(response) {
        usuariosData = Array.isArray(response.data) ? response.data : [];
        renderUsuariosTable(usuariosData);
      })
      .catch(function(error) {
        console.error(error);
        toastERR('No se pudo cargar la lista de usuarios');
      });
  }

  // ===== Delegación de acciones (eliminar / reset) con confirm =====
  document.addEventListener('click', function(e){
    const btn = e.target.closest('button[data-action]');
    if(!btn) return;
    const id = btn.dataset.id;
    const action = btn.dataset.action;

    if(action === 'del'){
      confirmDlg('Eliminar usuario', '¿Seguro que deseas eliminar este usuario?')
        .then(res=>{
          if(!res.isConfirmed) return;
          axios.delete(`{{ secure_url('api/deleteuser') }}/${id}`)
            .then(()=>{ toastOK('Usuario eliminado'); actualizarTablaUsuarios(); })
            .catch(err=>{ console.error(err); toastERR('No se pudo eliminar'); });
        });
    }

    if(action === 'reset'){
      confirmDlg('Restablecer contraseña', "La nueva clave será 'password'. ¿Continuar?")
        .then(res=>{
          if(!res.isConfirmed) return;
          axios.put(`{{ secure_url('api/resetpassword') }}/${id}`)
            .then(()=>{ toastOK('Contraseña restablecida'); })
            .catch(err=>{ console.error(err); toastERR('No se pudo restablecer'); });
        });
    }
  });

  // ===== Búsqueda con debounce (front) =====
  const searchInput = document.getElementById('searchInput');
  let _t;
  searchInput?.addEventListener('input', ()=>{
    clearTimeout(_t);
    _t = setTimeout(()=>{
      const q = (searchInput.value||'').toLowerCase().trim();
      if(!q) return renderUsuariosTable(usuariosData);
      const filtered = usuariosData.filter(u =>
        (u.cedula||'').toLowerCase().includes(q) ||
        (u.name||'').toLowerCase().includes(q)
      );
      renderUsuariosTable(filtered);
    }, 120);
  });

  // ===== Exportar CSV =====
  document.getElementById('btnExportCsv')?.addEventListener('click', ()=>{
    if(!usuariosData.length){ return toastERR('No hay usuarios para exportar'); }
    const rows = [['Cedula','Usuario']];
    usuariosData.forEach(u => rows.push([u.cedula || '', u.name || '']));
    const csv = rows.map(r => r.map(v => `"${String(v).replace(/"/g,'""')}"`).join(',')).join('\n');
    const blob = new Blob([csv], {type:'text/csv;charset=utf-8;'});
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a'); a.href = url; a.download = 'usuarios.csv'; a.click();
    URL.revokeObjectURL(url);
  });
</script>

@endsection
