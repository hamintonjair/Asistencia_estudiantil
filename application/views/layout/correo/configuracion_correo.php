<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1><i class="fas fa-cogs text-primary mr-2"></i>Configuración del Sistema</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url(); ?>dashboard/administracion">Dashboard</a></li>
            <li class="breadcrumb-item active">Configuración</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <!-- Logo Institucional (Login y Sidebar) -->
      <div class="card card-primary card-outline mb-4">
        <div class="card-header">
          <h3 class="card-title"><i class="fas fa-image text-primary mr-2"></i>Logo Institucional (Login y Menú Lateral)</h3>
        </div>
        <div class="card-body">
          <form id="frmLogoSistema" enctype="multipart/form-data">
            <div class="row align-items-center">
              <div class="col-md-4 text-center mb-3 mb-md-0">
                <div class="p-3 bg-light border rounded d-inline-flex align-items-center justify-content-center" style="min-height:90px;min-width:200px;max-width:100%;">
                  <img id="previewLogoActual" src="<?= htmlspecialchars($logo_actual, ENT_QUOTES, 'UTF-8'); ?>" alt="Logo actual" style="max-height:70px;max-width:220px;object-fit:contain;">
                </div>
                <div class="small text-muted mt-1">Vista previa actual (se guarda en la base de datos)</div>
              </div>
              <div class="col-md-8">
                <div class="form-group mb-2">
                  <label for="inputLogoFile">Seleccionar nuevo logo (PNG, JPG, WEBP — máx. 2 MB)</label>
                  <input type="file" class="form-control-file" id="inputLogoFile" name="logo" accept="image/png,image/jpeg,image/webp,image/gif" required>
                </div>
                <button type="submit" class="btn btn-primary mt-2" id="btnGuardarLogo">
                  <i class="fas fa-upload mr-1"></i> Actualizar Logo
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>

      <div class="alert alert-info">
        <i class="fas fa-info-circle mr-1"></i>
        <strong>Nota para servidores en la nube (Render Free):</strong> los puertos SMTP (25/465/587) están bloqueados. Recomendamos usar <strong>Brevo API (HTTPS)</strong> o <strong>Resend API (HTTPS)</strong> con un remitente verificado.
      </div>

      <div class="row">
        <div class="col-md-5">
          <div class="card card-primary card-outline">
            <div class="card-header">
              <h3 class="card-title"><i class="fas fa-plus-circle mr-1"></i>Agregar / Editar Servicio de Correo</h3>
            </div>
            <div class="card-body">
              <form id="frmCorreoConfig">
                <input type="hidden" name="id" id="cfg_id" value="0">
                <div class="form-group">
                  <label>Nombre identificador</label>
                  <input type="text" class="form-control" name="nombre_config" id="cfg_nombre" placeholder="Ej: Brevo Institucional" required>
                </div>
                <div class="form-group">
                  <label>Proveedor</label>
                  <select class="form-control" name="proveedor" id="cfg_proveedor">
                    <option value="brevo">Brevo API (HTTPS - Recomendado)</option>
                    <option value="resend">Resend API (HTTPS)</option>
                    <option value="smtp">SMTP (Servidor local / VPS)</option>
                  </select>
                </div>
                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label>Correo remitente (From) *</label>
                    <input type="email" class="form-control" name="from_email" id="cfg_from_email" placeholder="tu-correo@dominio.com" required>
                  </div>
                  <div class="form-group col-md-6">
                    <label>Nombre remitente</label>
                    <input type="text" class="form-control" name="from_name" id="cfg_from_name" value="Sistema de Asistencias">
                  </div>
                </div>

                <div id="bloqueApi">
                  <div class="form-group">
                    <label>API Key (Brevo / Resend)</label>
                    <input type="password" class="form-control" name="api_key" id="cfg_api_key" placeholder="Pega aquí tu API Key">
                  </div>
                </div>

                <div id="bloqueSmtp" style="display:none;">
                  <div class="form-row">
                    <div class="form-group col-md-6">
                      <label>Host SMTP</label>
                      <input type="text" class="form-control" name="smtp_host" id="cfg_smtp_host" placeholder="smtp.gmail.com">
                    </div>
                    <div class="form-group col-md-3">
                      <label>Puerto</label>
                      <input type="number" class="form-control" name="smtp_port" id="cfg_smtp_port" value="587">
                    </div>
                    <div class="form-group col-md-3">
                      <label>Cifrado</label>
                      <select class="form-control" name="smtp_crypto" id="cfg_smtp_crypto">
                        <option value="tls">TLS</option>
                        <option value="ssl">SSL</option>
                      </select>
                    </div>
                  </div>
                  <div class="form-row">
                    <div class="form-group col-md-6">
                      <label>Usuario SMTP</label>
                      <input type="text" class="form-control" name="smtp_user" id="cfg_smtp_user">
                    </div>
                    <div class="form-group col-md-6">
                      <label>Contraseña SMTP</label>
                      <input type="password" class="form-control" name="smtp_pass" id="cfg_smtp_pass">
                    </div>
                  </div>
                </div>

                <div class="form-group form-check">
                  <input type="checkbox" class="form-check-input" name="es_predeterminada" id="cfg_pred" value="1" checked>
                  <label class="form-check-label" for="cfg_pred">Usar como cuenta predeterminada</label>
                </div>

                <button type="submit" class="btn btn-primary btn-block" id="btnGuardarCorreo">
                  <i class="fas fa-save mr-1"></i> Guardar configuración
                </button>
              </form>
            </div>
          </div>
        </div>

        <div class="col-md-7">
          <div class="card card-outline card-secondary">
            <div class="card-header">
              <h3 class="card-title"><i class="fas fa-list mr-1"></i>Cuentas configuradas</h3>
            </div>
            <div class="card-body table-responsive p-0">
              <table class="table table-hover table-sm mb-0">
                <thead>
                  <tr>
                    <th>Nombre</th>
                    <th>Proveedor</th>
                    <th>Remitente</th>
                    <th>Estado</th>
                    <th class="text-right">Acciones</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (empty($cuentas)) { ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">Aún no hay cuentas de correo registradas.</td></tr>
                  <?php } else { foreach ($cuentas as $c) { ?>
                    <tr>
                      <td><strong><?= htmlspecialchars($c->nombre_config, ENT_QUOTES, 'UTF-8'); ?></strong></td>
                      <td><span class="badge badge-info text-uppercase"><?= htmlspecialchars($c->proveedor, ENT_QUOTES, 'UTF-8'); ?></span></td>
                      <td><?= htmlspecialchars($c->from_email, ENT_QUOTES, 'UTF-8'); ?></td>
                      <td>
                        <?php if ($c->es_predeterminada) { ?>
                          <span class="badge badge-success"><i class="fas fa-star"></i> Predeterminada</span>
                        <?php } else { ?>
                          <button type="button" class="btn btn-xs btn-outline-secondary btn-pred" data-id="<?= $c->id; ?>">Usar</button>
                        <?php } ?>
                      </td>
                      <td class="text-right">
                        <button type="button" class="btn btn-xs btn-danger btn-del-correo" data-id="<?= $c->id; ?>" title="Eliminar">
                          <i class="fas fa-trash"></i>
                        </button>
                      </td>
                    </tr>
                  <?php } } ?>
                </tbody>
              </table>
            </div>
          </div>

          <div class="card card-outline card-success">
            <div class="card-header">
              <h3 class="card-title"><i class="fas fa-paper-plane mr-1"></i>Enviar correo de prueba</h3>
            </div>
            <div class="card-body">
              <form id="frmProbarCorreo" class="form-inline">
                <input type="email" class="form-control flex-grow-1 mr-2" name="email_prueba" id="email_prueba" placeholder="correo-destino@ejemplo.com" required style="min-width:260px;">
                <button type="submit" class="btn btn-success" id="btnProbarCorreo">
                  <i class="fas fa-paper-plane mr-1"></i> Enviar prueba
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  var inputLogo = document.getElementById('inputLogoFile');
  if (inputLogo) {
    inputLogo.addEventListener('change', function() {
      var file = this.files && this.files[0];
      if (!file) return;
      var reader = new FileReader();
      reader.onload = function(ev) {
        var img = document.getElementById('previewLogoActual');
        if (img) img.src = ev.target.result;
      };
      reader.readAsDataURL(file);
    });
  }

  var frmLogo = document.getElementById('frmLogoSistema');
  if (frmLogo) {
    frmLogo.addEventListener('submit', function(e) {
      e.preventDefault();
      var btn = document.getElementById('btnGuardarLogo');
      btn.disabled = true;
      fetch('<?= base_url(); ?>correo/guardarLogo', { method: 'POST', body: new FormData(this) })
        .then(function(r) { return r.json(); })
        .then(function(res) {
          Swal.fire(res.status ? '¡Listo!' : 'Error', res.msg, res.status ? 'success' : 'error')
            .then(function() { if (res.status) window.location.reload(); });
        })
        .catch(function() { Swal.fire('Error', 'No se pudo subir el logo.', 'error'); })
        .finally(function() { btn.disabled = false; });
    });
  }

  var selProv = document.getElementById('cfg_proveedor');
  function toggleFields() {
    var v = selProv.value;
    document.getElementById('bloqueApi').style.display = (v === 'smtp') ? 'none' : 'block';
    document.getElementById('bloqueSmtp').style.display = (v === 'smtp') ? 'block' : 'none';
  }
  selProv.addEventListener('change', toggleFields);
  toggleFields();

  document.getElementById('frmCorreoConfig').addEventListener('submit', function(e) {
    e.preventDefault();
    var btn = document.getElementById('btnGuardarCorreo');
    btn.disabled = true;
    fetch('<?= base_url(); ?>correo/guardar', { method: 'POST', body: new FormData(this) })
      .then(function(r) { return r.json(); })
      .then(function(res) {
        Swal.fire(res.status ? '¡Listo!' : 'Error', res.msg, res.status ? 'success' : 'error')
          .then(function() { if (res.status) window.location.reload(); });
      })
      .catch(function() { Swal.fire('Error', 'No se pudo guardar.', 'error'); })
      .finally(function() { btn.disabled = false; });
  });

  document.querySelectorAll('.btn-pred').forEach(function(b) {
    b.addEventListener('click', function() {
      var fd = new FormData();
      fd.append('id', this.getAttribute('data-id'));
      fetch('<?= base_url(); ?>correo/predeterminar', { method: 'POST', body: fd })
        .then(function(r) { return r.json(); })
        .then(function(res) {
          Swal.fire(res.status ? 'Actualizado' : 'Error', res.msg, res.status ? 'success' : 'error')
            .then(function() { if (res.status) window.location.reload(); });
        });
    });
  });

  document.querySelectorAll('.btn-del-correo').forEach(function(b) {
    b.addEventListener('click', function() {
      var id = this.getAttribute('data-id');
      Swal.fire({
        title: '¿Eliminar esta cuenta?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
      }).then(function(result) {
        if (!result.isConfirmed) return;
        var fd = new FormData();
        fd.append('id', id);
        fetch('<?= base_url(); ?>correo/eliminar', { method: 'POST', body: fd })
          .then(function(r) { return r.json(); })
          .then(function(res) {
            Swal.fire(res.status ? 'Eliminada' : 'Error', res.msg, res.status ? 'success' : 'error')
              .then(function() { if (res.status) window.location.reload(); });
          });
      });
    });
  });

  document.getElementById('frmProbarCorreo').addEventListener('submit', function(e) {
    e.preventDefault();
    var btn = document.getElementById('btnProbarCorreo');
    btn.disabled = true;
    fetch('<?= base_url(); ?>correo/probar', { method: 'POST', body: new FormData(this) })
      .then(function(r) { return r.json(); })
      .then(function(res) {
        Swal.fire(res.status ? 'Enviado' : 'Error', res.msg, res.status ? 'success' : 'error');
      })
      .catch(function() { Swal.fire('Error', 'No se pudo enviar el correo de prueba.', 'error'); })
      .finally(function() { btn.disabled = false; });
  });
});
</script>
