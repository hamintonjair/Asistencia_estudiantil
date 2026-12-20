<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div>
                    <h1>Estudiantes del curso</h1>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
                        <h3 class="card-title">Ten presente que solo puedes marcar tú asistencia. (<font color="red">"El
                                sistema no te permitirá marcar asistencia de otro estudiante."</font>) </h3>
                        <span id="estadoGeoAlumno" class="badge badge-info px-2 py-1 mt-2 mt-md-0" style="font-size:12px;">
                            <i class="fas fa-map-marker-alt mr-1"></i>Verificando ubicación...
                        </span>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <div class='table-responsive'>
                            <table class="table table-light table-hover table-bordered">
                                <tr class="thead-dark">
                                    <th>Nombre del Estudiante</th>
                                    <th class="centered">Marcar Asistencia</th>
                                </tr>
                                <?php foreach ($estudiantes as $estudent): ?>
                                <tr>
                                    <input type="hidden" id="id" value="<?php echo $estudent->id ?>">
                                    <input type="hidden" id="idDocente" value="<?php echo $estudent->idDocente ?>">
                                    <input type="hidden" id="idMateria" value="<?php echo $estudent->idMateria ?>">
                                    <input type="hidden" id="idCurso" value="<?php echo $estudent->idCurso ?>">
                                    <input type="hidden" id="semestre" value="<?php echo $estudent->semestre ?>">

                                    <td><?php echo $estudent->nombre; ?>
                                        <?php echo $estudent->apellidos; ?></td>
                                    <td style=" text-align: center;">
                                        <?php if (!empty($estudent->ya_marco)): ?>
                                            <button type="button" class="btn btn-secondary btn-sm" disabled style="cursor:not-allowed;opacity:0.7;">
                                                <i class="fas fa-check mr-1"></i>Asistencia marcada
                                            </button>
                                        <?php else: ?>
                                            <button type="button" class="marcarAsistencia btn btn-success btn-sm"
                                                data-id="<?php echo $estudent->cedula; ?>">
                                                <i class="fas fa-user-check mr-1"></i>Marcar
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </table>
                        </div>
                    </div>

                    <!-- /.card-body -->
                </div>
                <!-- /.card -->
            </div>
            <!-- /.col -->
        </div>
        <!-- /.row -->
    </section>


</div>
<div id="loading" class="loading-overlay">
    <div class="loading-spinner"></div>
</div>

<script>
// Verificar permiso y mostrar ubicación del dispositivo al entrar a la vista
(function() {
    var badge = document.getElementById('estadoGeoAlumno');
    if (!navigator.geolocation) {
        if (badge) { badge.className = 'badge badge-danger px-2 py-1'; badge.innerHTML = '<i class="fas fa-times-circle mr-1"></i>Navegador sin geolocalización'; }
        return;
    }
    navigator.geolocation.getCurrentPosition(
        function(pos) {
            try {
                sessionStorage.setItem('geo_lat', String(pos.coords.latitude));
                sessionStorage.setItem('geo_lng', String(pos.coords.longitude));
            } catch (e) {}
            if (badge) {
                badge.className = 'badge badge-success px-2 py-1';
                badge.innerHTML = '<i class="fas fa-map-marker-alt mr-1"></i>Ubicación activa (' + pos.coords.latitude.toFixed(4) + ', ' + pos.coords.longitude.toFixed(4) + ')';
            }
        },
        function() {
            if (badge) {
                badge.className = 'badge badge-warning px-2 py-1';
                badge.innerHTML = '<i class="fas fa-exclamation-triangle mr-1"></i>Permite la ubicación en el candado del navegador';
            }
        },
        { enableHighAccuracy: true, timeout: 10000 }
    );
})();

// JavaScript para obtener la ubicación y enviarla al controlador al marcar la asistencia
document.querySelectorAll('.marcarAsistencia').forEach(button => {
    button.addEventListener('click', () => {
        const row = button.closest('tr');
        function enviarAsistencia(lat, lng) {
            const cedula = button.getAttribute('data-id');
            const id = row.querySelector("input[id='id']").value;
            const idDocente = row.querySelector("input[id='idDocente']").value;
            const idMateria = row.querySelector("input[id='idMateria']").value;
            const idCurso = row.querySelector("input[id='idCurso']").value;
            const semestre = row.querySelector("input[id='semestre']").value;
            let base_url = '/marcar/asistencia';

            $('.loading-overlay').fadeIn();
            const xhttp = new XMLHttpRequest();
            xhttp.onreadystatechange = function() {
                if (this.readyState === 4) {
                    $('.loading-overlay').fadeOut();
                    if (this.status === 200) {
                        const resp = JSON.parse(this.responseText);
                        if (resp.ok) {
                            button.disabled = true;
                            button.classList.remove('btn-success');
                            button.classList.add('btn-secondary');
                            button.style.cursor = 'not-allowed';
                            button.style.opacity = '0.7';
                            button.innerHTML = '<i class="fas fa-check mr-1"></i>Asistencia marcada';
                        }
                        Swal.fire({
                            position: 'top-end',
                            icon: resp.ok ? 'success' : 'error',
                            title: resp.post,
                            showConfirmButton: false,
                            timer: 3200
                        });
                    } else {
                        Swal.fire('Error', 'No se pudo registrar la asistencia.', 'error');
                    }
                }
            };
            xhttp.open('POST', base_url, true);
            xhttp.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
            xhttp.send('lat=' + encodeURIComponent(lat) + '&lng=' + encodeURIComponent(lng) + '&idDocente=' + encodeURIComponent(idDocente) + '&idMateria=' + encodeURIComponent(idMateria) +
                '&idCurso=' + encodeURIComponent(idCurso) + '&semestre=' + encodeURIComponent(semestre) + '&cedula=' + encodeURIComponent(cedula) + '&id=' + encodeURIComponent(id));
        }

        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    try {
                        sessionStorage.setItem('geo_lat', String(position.coords.latitude));
                        sessionStorage.setItem('geo_lng', String(position.coords.longitude));
                        sessionStorage.setItem('geo_ts', String(Date.now()));
                    } catch (e) {}
                    enviarAsistencia(position.coords.latitude, position.coords.longitude);
                },
                function() {
                    var cachedLat = null, cachedLng = null;
                    try {
                        cachedLat = sessionStorage.getItem('geo_lat');
                        cachedLng = sessionStorage.getItem('geo_lng');
                    } catch (e) {}
                    if (cachedLat && cachedLng) {
                        enviarAsistencia(cachedLat, cachedLng);
                    } else {
                        Swal.fire('Ubicación requerida', 'Debes permitir el acceso a la ubicación en tu navegador para marcar asistencia.', 'warning');
                    }
                },
                { enableHighAccuracy: true, timeout: 10000, maximumAge: 60000 }
            );
        } else {
            Swal.fire({
                position: 'top-end',
                icon: 'info',
                title: 'La geolocalización no es compatible con este navegador.',
                showConfirmButton: false,
                timer: 2200
            })
        }
    });
});
</script>