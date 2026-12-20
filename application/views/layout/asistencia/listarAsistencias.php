<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2 align-items-center">
                <div class="col-sm-6 d-flex align-items-center" style="gap:10px;">
                    <h1 class="mb-0">Lista de asistencias</h1>
                    <button type="button" class="btn btn-primary btn-sm" onclick="openModalVolver();">
                        <i class="fas fa-arrow-left mr-1"></i>Volver
                    </button>
                </div>
                <div class="col-sm-6 text-sm-right mt-2 mt-sm-0">
                    <span class="badge badge-success px-2 py-1" style="font-size:12px;">
                        <i class="fas fa-circle mr-1" style="font-size:8px;"></i>En vivo (actualiza cada 5s)
                    </span>
                </div>
            </div>
        </div>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-12">
                <!-- Barra de filtros por curso y vaciado por rango de fechas -->
                <div class="card card-outline card-primary mb-3">
                    <div class="card-body py-3">
                        <div class="row align-items-end">
                            <div class="col-md-4 mb-2 mb-md-0">
                                <label for="filtroCursoAsistencia" class="small font-weight-bold mb-1">
                                    <i class="fas fa-book mr-1 text-primary"></i>Filtrar por curso
                                </label>
                                <select id="filtroCursoAsistencia" class="form-control">
                                    <?php if (!empty($cursosDocente)) { ?>
                                        <?php foreach ($cursosDocente as $idx => $c) { ?>
                                            <option value="<?= intval($c->idCurso); ?>" <?= $idx === 0 ? 'selected' : ''; ?>>
                                                <?= htmlspecialchars($c->curso, ENT_QUOTES, 'UTF-8'); ?>
                                                <?= !empty($c->semestre) ? ' (Sem. ' . htmlspecialchars($c->semestre, ENT_QUOTES, 'UTF-8') . ')' : ''; ?>
                                            </option>
                                        <?php } ?>
                                        <option value="0">Todos mis cursos</option>
                                    <?php } else { ?>
                                        <option value="0" selected>Todos mis cursos</option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="col-md-3 mb-2 mb-md-0">
                                <label for="fechaDesdeVaciar" class="small font-weight-bold mb-1">Desde</label>
                                <input type="date" id="fechaDesdeVaciar" class="form-control" value="<?= date('Y-m-01'); ?>">
                            </div>
                            <div class="col-md-3 mb-2 mb-md-0">
                                <label for="fechaHastaVaciar" class="small font-weight-bold mb-1">Hasta</label>
                                <input type="date" id="fechaHastaVaciar" class="form-control" value="<?= date('Y-m-d'); ?>">
                            </div>
                            <div class="col-md-2">
                                <button type="button" id="btnVaciarRango" class="btn btn-danger btn-block" title="Eliminar registros en el rango de fechas seleccionado">
                                    <i class="fas fa-trash-alt mr-1"></i>Vaciar rango
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Administración de las asistencias marcadas por los estudiantes de cada curso y programa.</h3>
                    </div>
                    <div class="card-body">
                        <div class='table-responsive'>
                            <table id="tableAsistencias" class="table table-light table-hover table-bordered">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>Nombre</th>
                                        <th>Apellidos</th>
                                        <th>Cédula</th>
                                        <th>Programa</th>
                                        <th>Curso</th>
                                        <th>Semestre</th>
                                        <th>Fecha asistencias</th>
                                        <th class="centered">Asistencia</th>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var selCurso = document.getElementById('filtroCursoAsistencia');
    if (selCurso) {
        selCurso.addEventListener('change', function() {
            if ($.fn.DataTable.isDataTable('#tableAsistencias')) {
                $('#tableAsistencias').DataTable().ajax.reload();
            }
        });
    }

    // Actualización en tiempo real cada 5 segundos
    setInterval(function() {
        if ($.fn.DataTable.isDataTable('#tableAsistencias')) {
            $('#tableAsistencias').DataTable().ajax.reload(null, false);
        }
    }, 5000);

    var btnVaciar = document.getElementById('btnVaciarRango');
    if (btnVaciar) {
        btnVaciar.addEventListener('click', function() {
            var desde = document.getElementById('fechaDesdeVaciar').value;
            var hasta = document.getElementById('fechaHastaVaciar').value;
            var idCurso = selCurso ? selCurso.value : '0';
            var cursoTxt = (selCurso && selCurso.selectedIndex >= 0) ? selCurso.options[selCurso.selectedIndex].text.trim() : 'Todos mis cursos';

            if (!desde || !hasta) {
                Swal.fire('Atención', 'Selecciona fecha Desde y Hasta.', 'warning');
                return;
            }
            if (desde > hasta) {
                Swal.fire('Atención', 'La fecha inicial no puede ser mayor que la final.', 'warning');
                return;
            }

            Swal.fire({
                title: '¿Vaciar asistencias del rango?',
                html: 'Se eliminarán los registros de <strong>' + cursoTxt + '</strong> entre <strong>' + desde + '</strong> y <strong>' + hasta + '</strong>. Esta acción no se puede deshacer.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Sí, vaciar',
                cancelButtonText: 'Cancelar'
            }).then(function(result) {
                if (!result.isConfirmed) return;
                btnVaciar.disabled = true;
                var fd = new FormData();
                fd.append('fecha_desde', desde);
                fd.append('fecha_hasta', hasta);
                fd.append('idCurso', idCurso);
                fetch('<?= base_url(); ?>Asistencias/eliminarPorRango', { method: 'POST', body: fd })
                    .then(function(r) { return r.json(); })
                    .then(function(res) {
                        Swal.fire(res.ok ? '¡Listo!' : 'Atención', res.post, res.ok ? 'success' : 'info');
                        if (res.ok && $.fn.DataTable.isDataTable('#tableAsistencias')) {
                            $('#tableAsistencias').DataTable().ajax.reload();
                        }
                    })
                    .catch(function() { Swal.fire('Error', 'No se pudo vaciar el rango.', 'error'); })
                    .finally(function() { btnVaciar.disabled = false; });
            });
        });
    }
});
</script>
