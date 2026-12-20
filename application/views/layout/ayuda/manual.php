<?php
  $rolActual = isset($_SESSION['rol']) ? $_SESSION['rol'] : 'Estudiante';
  $esAdmin = ($rolActual === 'Admin');

  $guias = array(
    'Admin' => array(
      'titulo' => 'Manual del Administrador',
      'subtitulo' => 'Configuración general del plantel, programas, jefes de programa, geolocalización y correo.',
      'badge' => 'Administrador',
      'color' => '#1d4ed8',
      'pasos' => array(
        array(
          'id' => 'adm_1',
          'icono' => 'fas fa-cogs',
          'titulo' => '1. Subir Logo Institucional y Configurar Correo',
          'resumen' => 'Personaliza la marca del sistema y activa el envío automático de contraseñas y alertas.',
          'detalle' => 'Ingresa a Configuración en el menú lateral. En la tarjeta superior sube el logo de la institución (PNG/JPG/WEBP) para que aparezca en el Login, Sidebar y correos. Luego agrega una cuenta de correo usando Brevo API o Resend API (recomendado en la nube) o SMTP, márcala como predeterminada y usa "Enviar prueba" para verificar la entrega.',
          'tip' => 'En servidores cloud como Render Free, usa Brevo API (HTTPS) con un remitente verificado.',
          'url' => base_url() . 'configuracion/correo',
          'btn' => 'Ir a Configuración',
        ),
        array(
          'id' => 'adm_2',
          'icono' => 'fas fa-map-marker-alt',
          'titulo' => '2. Configurar Coordenadas del Plantel Educativo',
          'resumen' => 'Define la ubicación GPS oficial desde donde los estudiantes podrán marcar asistencia.',
          'detalle' => 'Abre Coordenadas en el menú izquierdo. Puedes hacer clic en "Usar mi ubicación actual" para capturar las coordenadas exactas de tu navegador o pegar latitud y longitud manualmente, y luego pulsa "Actualizar". Los estudiantes deberán estar dentro del radio permitido para registrar asistencia.',
          'tip' => 'Prueba el botón "Usar mi ubicación actual" desde el mismo plantel para máxima precisión.',
          'url' => base_url() . 'ir/a/coordenadas',
          'btn' => 'Ir a Coordenadas',
        ),
        array(
          'id' => 'adm_3',
          'icono' => 'fas fa-book',
          'titulo' => '3. Crear Programas Académicos y Cursos',
          'resumen' => 'Registra las carreras/programas y sus asignaturas o cursos correspondientes.',
          'detalle' => 'Dirígete a Programas/Cursos. Crea primero los programas académicos y luego registra los cursos disponibles que los Jefes de Programa asignarán a cada docente.',
          'tip' => 'Mantén nombres claros en cursos y programas para facilitar la búsqueda rápida en los filtros.',
          'url' => base_url() . 'ir/a/programas',
          'btn' => 'Ir a Programas/Cursos',
        ),
        array(
          'id' => 'adm_4',
          'icono' => 'fas fa-users-cog',
          'titulo' => '4. Registrar Jefes de Programa',
          'resumen' => 'Asigna un responsable por cada programa académico.',
          'detalle' => 'En Jefes de programas pulsa "Nuevo", diligencia sus datos y selecciona el programa a su cargo. Si dejas la contraseña vacía, el sistema generará una temporal y la enviará automáticamente al correo del Jefe.',
          'tip' => 'Cada Jefe de Programa solo gestionará los docentes y notas de su propio programa.',
          'url' => base_url() . 'ir/a/jefe',
          'btn' => 'Ir a Jefes de Programa',
        ),
        array(
          'id' => 'adm_5',
          'icono' => 'fas fa-sticky-note',
          'titulo' => '5. Comunicados y Notas desde el Dashboard',
          'resumen' => 'Envía notas públicas a Jefes de Programa o guarda recordatorios personales.',
          'detalle' => 'En el Dashboard puedes crear notas personales o públicas dirigidas a los Jefes de Programa, además de revisar las notas que ellos envíen a Administración y consultar los contadores globales del sistema.',
          'tip' => 'Usa los colores de etiqueta para priorizar avisos urgentes.',
          'url' => base_url() . 'dashboard/administracion',
          'btn' => 'Ir al Dashboard',
        ),
      ),
      'faqs' => array(
        array('q' => '¿Se pierde el logo si actualizo o reinicio el servidor?', 'a' => 'No. El logo se almacena directamente en la base de datos y se sirve dinámicamente en el Login, menú lateral y correos.'),
        array('q' => '¿Puedo tener varias cuentas de correo configuradas?', 'a' => 'Sí. Puedes registrar múltiples cuentas (Brevo, Resend o SMTP), cambiar cuál es la predeterminada en un clic y eliminar las que no uses.'),
      ),
    ),
    'Jefe' => array(
      'titulo' => 'Manual del Jefe de Programa',
      'subtitulo' => 'Gestión de docentes, asignación de cursos/semestres, seguimiento de estudiantes y notas.',
      'badge' => 'Jefe de Programa',
      'color' => '#0284c7',
      'pasos' => array(
        array(
          'id' => 'jef_1',
          'icono' => 'fas fa-chalkboard-teacher',
          'titulo' => '1. Registrar Docentes de tu Programa',
          'resumen' => 'Crea las cuentas de los docentes y envía sus credenciales automáticamente.',
          'detalle' => 'Entra a Docentes y haz clic en "Nuevo". Completa nombres, apellidos, cédula, teléfono, dirección y correo electrónico. Si dejas la contraseña en blanco, se generará una clave segura y se enviará al correo del docente.',
          'tip' => 'Verifica bien el correo del docente antes de guardar para que reciba sus credenciales al instante.',
          'url' => base_url() . 'ir/a/docentes',
          'btn' => 'Ir a Docentes',
        ),
        array(
          'id' => 'jef_2',
          'icono' => 'fas fa-tasks',
          'titulo' => '2. Asignar Programas, Cursos y Semestres',
          'resumen' => 'Vincula a cada docente con las materias y semestres que dictará.',
          'detalle' => 'Dentro de Docentes pulsa el botón amarillo "Asignar docentes" y luego "Asignar". Selecciona Semestre, Programa, Docente y Curso/Asignatura. La tabla se actualiza al instante y el docente ya podrá matricular estudiantes y habilitar asistencia en ese curso.',
          'tip' => 'Un mismo docente puede tener múltiples cursos y semestres asignados.',
          'url' => base_url() . 'programas/vistaAsignar',
          'btn' => 'Ir a Asignación',
        ),
        array(
          'id' => 'jef_3',
          'icono' => 'fas fa-user-graduate',
          'titulo' => '3. Consultar Estudiantes por Docente',
          'resumen' => 'Filtra rápidamente los alumnos matriculados bajo cada docente de tu programa.',
          'detalle' => 'Ingresa a Alumnos y utiliza el buscador o selector "Buscar docente por cédula" para ver los estudiantes asociados a cada docente.',
          'tip' => 'Si el docente aún no tiene alumnos matriculados, el sistema te mostrará un aviso limpio sin errores.',
          'url' => base_url() . 'ir/a/estudiantes',
          'btn' => 'Ir a Alumnos',
        ),
        array(
          'id' => 'jef_4',
          'icono' => 'fas fa-bullhorn',
          'titulo' => '4. Notas Públicas con Docentes y Administración',
          'resumen' => 'Comunícate de forma segmentada con tus docentes y con el administrador.',
          'detalle' => 'Desde el Dashboard crea notas personales, notas públicas (solo visibles para los docentes de tu programa) o notas para Administración. En el panel derecho consulta las notas que tus docentes o el Admin te hayan enviado.',
          'tip' => 'Las notas públicas están aisladas por programa: tus docentes solo verán las tuyas.',
          'url' => base_url() . 'dashboard/administracion',
          'btn' => 'Ir al Dashboard',
        ),
      ),
      'faqs' => array(
        array('q' => '¿Puedo editar o eliminar una asignación de curso?', 'a' => 'Sí. En Asignación de programas cada fila tiene botones para editar o eliminar la asignación.'),
        array('q' => '¿Los docentes de otros programas ven mis notas públicas?', 'a' => 'No. El sistema filtra automáticamente las notas para que solo las vean los docentes asignados a tu programa.'),
      ),
    ),
    'Docente' => array(
      'titulo' => 'Manual del Docente',
      'subtitulo' => 'Matrícula de alumnos, habilitación de asistencia, monitoreo en vivo y limpieza mensual.',
      'badge' => 'Docente',
      'color' => '#16a34a',
      'pasos' => array(
        array(
          'id' => 'doc_1',
          'icono' => 'fas fa-user-plus',
          'titulo' => '1. Matricular Estudiantes en tus Cursos',
          'resumen' => 'Registra alumnos nuevos o asigna un alumno existente a otro de tus cursos.',
          'detalle' => 'Ve a Alumnos y pulsa "Nuevo". Si el estudiante ya existe en la plataforma, búscalo por cédula para rellenar automáticamente sus datos personales y luego elige el Semestre (filtrará automáticamente los cursos de ese semestre), Programa y Curso. Deja la contraseña vacía para que se genere y envíe por correo.',
          'tip' => 'Al elegir un estudiante por cédula, la contraseña siempre queda vacía para que no sobrescribas su clave por error.',
          'url' => base_url() . 'ir/a/estudiantes',
          'btn' => 'Ir a Alumnos',
        ),
        array(
          'id' => 'doc_2',
          'icono' => 'fas fa-unlock-alt',
          'titulo' => '2. Habilitar y Deshabilitar Asistencias',
          'resumen' => 'Abre la ventana de registro para que tus estudiantes marquen asistencia desde su dispositivo.',
          'detalle' => 'Abre Habilitar asistencias en el menú lateral. Selecciona el Curso (automáticamente se seleccionarán su Semestre y Programa) y haz clic en "Habilitar Asistencia". Cuando termine el llamado a lista, pulsa "Deshabilitar Asistencia" para cerrar el registro.',
          'tip' => 'Mientras no habilites el curso, el botón de marcar asistencia permanecerá bloqueado para los estudiantes.',
          'url' => base_url() . 'habilitar/asistencias',
          'btn' => 'Ir a Habilitar Asistencias',
        ),
        array(
          'id' => 'doc_3',
          'icono' => 'fas fa-clipboard-check',
          'titulo' => '3. Ver Lista de Asistencias en Vivo y por Curso',
          'resumen' => 'Monitorea quién marca asistencia en tiempo real y exporta reportes.',
          'detalle' => 'Desde Habilitar asistencias pulsa "Ir asistencias". La tabla se actualiza automáticamente cada 5 segundos en vivo. Usa el selector "Filtrar por curso" para ver cada materia por separado y los botones de Copiar, Excel, PDF o CSV para exportar tus planillas.',
          'tip' => 'No necesitas recargar la página: apenas un estudiante marque, aparecerá en la tabla.',
          'url' => base_url() . 'asistencias/asistenciasMarcadas',
          'btn' => 'Ir a Lista de Asistencias',
        ),
        array(
          'id' => 'doc_4',
          'icono' => 'fas fa-trash-restore',
          'titulo' => '4. Vaciar Asistencias por Rango de Fechas',
          'resumen' => 'Limpia el historial cada mes después de exportar tus reportes.',
          'detalle' => 'En la parte superior de Lista de asistencias elige el curso (o "Todos mis cursos"), selecciona las fechas "Desde" y "Hasta" y haz clic en "Vaciar rango". El sistema pedirá confirmación antes de eliminar esos registros.',
          'tip' => 'Exporta primero a Excel o PDF antes de vaciar el mes.',
          'url' => base_url() . 'asistencias/asistenciasMarcadas',
          'btn' => 'Ir a Limpieza por Rango',
        ),
        array(
          'id' => 'doc_5',
          'icono' => 'fas fa-sticky-note',
          'titulo' => '5. Publicar Notas para Cursos o Jefe de Programa',
          'resumen' => 'Envía avisos a tus estudiantes por curso o reportes a tu Jefe de Programa.',
          'detalle' => 'En el Dashboard selecciona a quién va dirigida la nota (un curso específico o Jefe de programa), elige "Pública" y guárdala. También podrás consultar en el panel derecho las notas publicadas por tu Jefe de Programa.',
          'tip' => 'Las notas publicadas a un curso solo son visibles para los estudiantes de ese curso.',
          'url' => base_url() . 'dashboard/administracion',
          'btn' => 'Ir al Dashboard',
        ),
      ),
      'faqs' => array(
        array('q' => '¿Por qué un estudiante dice que no puede marcar asistencia?', 'a' => 'Verifica dos cosas: 1) que hayas habilitado la asistencia de ese curso, y 2) que el estudiante haya permitido la ubicación en su navegador dentro del radio del plantel.'),
        array('q' => '¿Puedo cambiar mi contraseña?', 'a' => 'Sí, desde "Mi perfil" en el menú lateral.'),
      ),
    ),
    'Estudiante' => array(
      'titulo' => 'Manual del Estudiante',
      'subtitulo' => 'Cómo activar tu ubicación, marcar asistencia en clase, revisar tu historial y cambiar contraseña.',
      'badge' => 'Estudiante',
      'color' => '#7c3aed',
      'pasos' => array(
        array(
          'id' => 'est_1',
          'icono' => 'fas fa-map-marked-alt',
          'titulo' => '1. Permitir la Ubicación del Dispositivo',
          'resumen' => 'La plataforma valida que te encuentres dentro del plantel educativo.',
          'detalle' => 'Al iniciar sesión o entrar a Asistencias, tu navegador solicitará permiso para acceder a tu ubicación. Haz clic en "Permitir". Verás una insignia verde "Ubicación activa" confirmando que tu dispositivo está listo.',
          'tip' => 'Si bloqueaste el permiso por error, haz clic en el ícono a la izquierda de la dirección web y activa "Ubicación".',
          'url' => base_url() . 'asistencia/curso',
          'btn' => 'Ir a Mis Cursos',
        ),
        array(
          'id' => 'est_2',
          'icono' => 'fas fa-check-square',
          'titulo' => '2. Marcar tu Asistencia en Clase',
          'resumen' => 'Ingresa al curso habilitado por tu docente y registra tu presencia.',
          'detalle' => 'Abre Asistencias en el menú lateral. Verás tus cursos matriculados con su estado ("Habilitada" o "No habilitada"). Cuando tu docente la habilite, haz clic en "Ir a asistencias", ubica tu nombre y pulsa "Marcar". El botón cambiará inmediatamente a "✓ Asistencia marcada".',
          'tip' => 'Por seguridad, solo puedes marcar tu propia asistencia una vez al día por curso.',
          'url' => base_url() . 'asistencia/curso',
          'btn' => 'Ir a Asistencias',
        ),
        array(
          'id' => 'est_3',
          'icono' => 'fas fa-history',
          'titulo' => '3. Consultar tu Historial de Asistencias',
          'resumen' => 'Revisa tus fechas registradas y ausencias en cada materia.',
          'detalle' => 'Dentro de Asistencias haz clic en el botón azul "Mis asistencias" en la parte superior para ver el historial completo de todas tus asistencias marcadas.',
          'tip' => 'Si te falta algún curso en la lista, comunícate con tu docente para que verifique tu matrícula.',
          'url' => base_url() . 'asistencia/curso',
          'btn' => 'Ver Mis Asistencias',
        ),
        array(
          'id' => 'est_4',
          'icono' => 'fas fa-key',
          'titulo' => '4. Cambiar tu Contraseña Temporal y Revisar Notas',
          'resumen' => 'Personaliza tu clave de acceso y consulta los avisos de tus cursos.',
          'detalle' => 'Ve a Mi perfil para actualizar tu contraseña temporal por una personal. En el Dashboard también puedes guardar tus notas personales y leer las notas públicas que tu docente publique en cada curso.',
          'tip' => 'Si olvidas tu contraseña, puedes recuperarla desde "¿Olvidaste tu contraseña?" en el Login.',
          'url' => base_url() . 'mi/perfil',
          'btn' => 'Ir a Mi Perfil',
        ),
      ),
      'faqs' => array(
        array('q' => '¿Por qué el botón "Ir a asistencias" aparece deshabilitado?', 'a' => 'Porque tu docente aún no ha habilitado la toma de asistencia para ese curso. Recarga la página apenas el docente la active.'),
        array('q' => '¿Qué hago si me dice que estoy fuera del plantel?', 'a' => 'Asegúrate de tener el GPS o ubicación precisa activada en tu dispositivo y estar dentro de la institución educativa.'),
      ),
    ),
  );

  $rolSeleccionado = $rolActual;
  if ($esAdmin && !empty($_GET['rol']) && isset($guias[$_GET['rol']])) {
    $rolSeleccionado = $_GET['rol'];
  }
  $guia = isset($guias[$rolSeleccionado]) ? $guias[$rolSeleccionado] : $guias['Estudiante'];
?>

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2 align-items-center">
        <div class="col-sm-7">
          <h1 class="mb-1">
            <i class="fas fa-book-open mr-2" style="color: <?= $guia['color']; ?>;"></i><?= $guia['titulo']; ?>
          </h1>
          <p class="text-muted mb-0" style="font-size:13.5px;"><?= $guia['subtitulo']; ?></p>
        </div>
        <div class="col-sm-5 text-sm-right mt-2 mt-sm-0">
          <span class="badge px-3 py-2 text-white" style="background:<?= $guia['color']; ?>;font-size:12.5px;border-radius:999px;">
            <i class="fas fa-user-tag mr-1"></i>Perfil: <?= $guia['badge']; ?>
          </span>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">

      <?php if ($esAdmin) { ?>
      <div class="mb-3 d-flex flex-wrap align-items-center" style="gap:8px;">
        <span class="small font-weight-bold text-muted mr-1"><i class="fas fa-eye mr-1"></i>Ver manual de otro rol:</span>
        <?php foreach ($guias as $rKey => $rInfo) { ?>
          <a href="<?= base_url(); ?>manual/ayuda?rol=<?= urlencode($rKey); ?>"
             class="btn btn-sm <?= $rolSeleccionado === $rKey ? 'btn-primary' : 'btn-outline-secondary'; ?>">
            <?= $rInfo['badge']; ?>
          </a>
        <?php } ?>
      </div>
      <?php } ?>

      <!-- Barra interactiva de búsqueda y progreso -->
      <div class="card card-outline card-primary mb-4">
        <div class="card-body">
          <div class="row align-items-center">
            <div class="col-md-6 mb-3 mb-md-0">
              <label for="buscarManual" class="small font-weight-bold text-muted mb-1">
                <i class="fas fa-search mr-1"></i>Buscar en el manual
              </label>
              <input type="text" id="buscarManual" class="form-control" placeholder="Escribe una palabra clave (ej: correo, ubicación, curso, contraseña)...">
            </div>
            <div class="col-md-6">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="small font-weight-bold text-dark"><i class="fas fa-tasks mr-1 text-primary"></i>Tu progreso en esta guía</span>
                <span id="progresoTexto" class="badge badge-primary">0% completado</span>
              </div>
              <div class="progress" style="height:10px;border-radius:999px;">
                <div id="progresoBarra" class="progress-bar bg-primary" role="progressbar" style="width:0%;transition:width 0.3s ease;"></div>
              </div>
              <div class="text-right mt-1">
                <button type="button" id="btnReiniciarProgreso" class="btn btn-link btn-xs p-0 text-muted" style="font-size:11.5px;">
                  <i class="fas fa-undo mr-1"></i>Reiniciar lista
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Pasos interactivos (Acordeón + Checklist + Acceso directo) -->
      <div class="accordion" id="accordionManual">
        <?php foreach ($guia['pasos'] as $idx => $paso) {
          $collapseId = 'pasoCollapse_' . $paso['id'];
          $headingId  = 'pasoHead_' . $paso['id'];
          $abierto    = ($idx === 0);
        ?>
        <div class="card mb-3 manual-step-card" data-search="<?= htmlspecialchars(strtolower($paso['titulo'] . ' ' . $paso['resumen'] . ' ' . $paso['detalle'] . ' ' . $paso['tip']), ENT_QUOTES, 'UTF-8'); ?>">
          <div class="card-header d-flex flex-wrap align-items-center justify-content-between" id="<?= $headingId; ?>" style="cursor:pointer;">
            <div class="d-flex align-items-center" style="gap:12px;">
              <div class="custom-control custom-checkbox" onclick="event.stopPropagation();">
                <input type="checkbox" class="custom-control-input manual-check" id="chk_<?= $paso['id']; ?>" data-step-id="<?= $paso['id']; ?>">
                <label class="custom-control-label" for="chk_<?= $paso['id']; ?>" title="Marcar paso como aprendido"></label>
              </div>
              <div class="d-flex align-items-center justify-content-center rounded-circle text-white flex-shrink-0"
                   style="width:38px;height:38px;background:<?= $guia['color']; ?>;">
                <i class="<?= $paso['icono']; ?>"></i>
              </div>
              <div data-toggle="collapse" data-target="#<?= $collapseId; ?>" aria-expanded="<?= $abierto ? 'true' : 'false'; ?>">
                <h5 class="mb-0 font-weight-bold text-dark" style="font-size:15px;"><?= $paso['titulo']; ?></h5>
                <small class="text-muted"><?= $paso['resumen']; ?></small>
              </div>
            </div>
            <button class="btn btn-sm btn-outline-primary mt-2 mt-sm-0" type="button" data-toggle="collapse" data-target="#<?= $collapseId; ?>">
              <i class="fas fa-chevron-down mr-1"></i>Ver pasos
            </button>
          </div>

          <div id="<?= $collapseId; ?>" class="collapse <?= $abierto ? 'show' : ''; ?>" aria-labelledby="<?= $headingId; ?>" data-parent="#accordionManual">
            <div class="card-body">
              <p class="mb-3 text-dark" style="font-size:14px;line-height:1.65;"><?= $paso['detalle']; ?></p>
              <div class="alert alert-light border-left mb-3" style="border-left:4px solid <?= $guia['color']; ?> !important;background:#f8fafc;">
                <strong style="color:<?= $guia['color']; ?>;"><i class="fas fa-lightbulb mr-1"></i>Consejo práctico:</strong>
                <span class="text-secondary"><?= $paso['tip']; ?></span>
              </div>
              <div class="d-flex flex-wrap justify-content-between align-items-center">
                <a href="<?= $paso['url']; ?>" class="btn btn-primary btn-sm">
                  <i class="fas fa-external-link-alt mr-1"></i><?= $paso['btn']; ?>
                </a>
                <button type="button" class="btn btn-outline-success btn-sm btn-marcar-hecho" data-step-id="<?= $paso['id']; ?>">
                  <i class="fas fa-check mr-1"></i>Marcar como entendido
                </button>
              </div>
            </div>
          </div>
        </div>
        <?php } ?>
      </div>

      <!-- Matriz clara: ¿Cómo funcionan las Notas para cada rol? -->
      <div class="card card-outline card-info mt-4 manual-step-card" data-search="notas personales publicas admin jefe docente estudiante visibilidad publicar ver">
        <div class="card-header">
          <h3 class="card-title"><i class="fas fa-sticky-note text-info mr-2"></i>¿Cómo funcionan las Notas para cada rol?</h3>
        </div>
        <div class="card-body">
          <p class="text-secondary mb-3" style="font-size:13.5px;">
            Las notas del Dashboard funcionan como un tablero de recordatorios personales y mensajería segmentada por jerarquía y curso. Así opera la visibilidad para cada perfil:
          </p>
          <div class="table-responsive">
            <table class="table table-bordered table-sm mb-0">
              <thead>
                <tr>
                  <th style="width:16%;">Rol</th>
                  <th style="width:42%;">¿Qué notas puede crear / publicar?</th>
                  <th style="width:42%;">¿Qué notas públicas puede ver?</th>
                </tr>
              </thead>
              <tbody>
                <tr class="<?= $rolSeleccionado === 'Admin' ? 'table-primary' : ''; ?>">
                  <td><strong><i class="fas fa-user-shield text-primary mr-1"></i>Administrador</strong></td>
                  <td>
                    <ul class="mb-0 pl-3">
                      <li><strong>Personal:</strong> solo la ve el Administrador.</li>
                      <li><strong>Pública (Jefe de programas):</strong> la ven todos los Jefes de Programa.</li>
                    </ul>
                  </td>
                  <td>
                    <ul class="mb-0 pl-3">
                      <li>Sus propias <strong>Notas personales</strong>.</li>
                      <li>Las notas enviadas por los <strong>Jefes de Programa</strong> dirigidas a <em>Administración</em>.</li>
                    </ul>
                  </td>
                </tr>
                <tr class="<?= $rolSeleccionado === 'Jefe' ? 'table-info' : ''; ?>">
                  <td><strong><i class="fas fa-user-tie text-info mr-1"></i>Jefe de Programa</strong></td>
                  <td>
                    <ul class="mb-0 pl-3">
                      <li><strong>Personal:</strong> solo la ve el Jefe.</li>
                      <li><strong>Pública (Docentes):</strong> solo la ven los <strong>docentes asignados a su programa</strong>.</li>
                      <li><strong>Administración:</strong> la ve únicamente el <strong>Administrador</strong>.</li>
                    </ul>
                  </td>
                  <td>
                    <ul class="mb-0 pl-3">
                      <li>Sus propias <strong>Notas personales</strong>.</li>
                      <li>Notas enviadas por <strong>sus docentes</strong> (aisladas a su programa, sin duplicados).</li>
                      <li>Notas enviadas por <strong>Administración</strong>.</li>
                    </ul>
                  </td>
                </tr>
                <tr class="<?= $rolSeleccionado === 'Docente' ? 'table-success' : ''; ?>">
                  <td><strong><i class="fas fa-chalkboard-teacher text-success mr-1"></i>Docente</strong></td>
                  <td>
                    <ul class="mb-0 pl-3">
                      <li><strong>Personal:</strong> solo la ve el Docente.</li>
                      <li><strong>Pública a un Curso:</strong> solo la ven los <strong>estudiantes matriculados en ese curso</strong>.</li>
                      <li><strong>Pública a Jefe de programa:</strong> solo la ve el <strong>Jefe de su programa</strong>.</li>
                    </ul>
                  </td>
                  <td>
                    <ul class="mb-0 pl-3">
                      <li>Sus propias <strong>Notas personales</strong>.</li>
                      <li>Notas públicas de <strong>cada curso</strong> que dicta (seleccionando el curso).</li>
                      <li>Notas públicas enviadas por <strong>su(s) Jefe(s) de programa</strong>.</li>
                    </ul>
                  </td>
                </tr>
                <tr class="<?= $rolSeleccionado === 'Estudiante' ? 'table-warning' : ''; ?>">
                  <td><strong><i class="fas fa-user-graduate text-warning mr-1"></i>Estudiante</strong></td>
                  <td>
                    <ul class="mb-0 pl-3">
                      <li><strong>Personal (por curso):</strong> solo la ve el propio Estudiante.</li>
                      <li><strong>Pública (a un curso):</strong> la ven los <strong>compañeros y el docente de ese curso</strong>.</li>
                    </ul>
                  </td>
                  <td>
                    <ul class="mb-0 pl-3">
                      <li>Sus propias <strong>Notas personales</strong>.</li>
                      <li>Las <strong>Notas públicas</strong> del curso que seleccione (publicadas por su docente o compañeros del mismo curso).</li>
                    </ul>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Preguntas Frecuentes (FAQ) -->
      <?php if (!empty($guia['faqs'])) { ?>
      <div class="card card-outline card-secondary mt-4">
        <div class="card-header">
          <h3 class="card-title"><i class="fas fa-question-circle text-primary mr-2"></i>Preguntas Frecuentes (<?= $guia['badge']; ?>)</h3>
        </div>
        <div class="card-body">
          <?php foreach ($guia['faqs'] as $fIdx => $faq) { ?>
          <div class="manual-faq-item <?= $fIdx > 0 ? 'mt-3 pt-3 border-top' : ''; ?>" data-search="<?= htmlspecialchars(strtolower($faq['q'] . ' ' . $faq['a']), ENT_QUOTES, 'UTF-8'); ?>">
            <p class="font-weight-bold text-dark mb-1"><i class="fas fa-angle-right text-primary mr-1"></i><?= $faq['q']; ?></p>
            <p class="text-secondary mb-0" style="font-size:13.5px;"><?= $faq['a']; ?></p>
          </div>
          <?php } ?>
        </div>
      </div>
      <?php } ?>

      <div id="sinResultadosManual" class="alert alert-warning text-center mt-3" style="display:none;">
        <i class="fas fa-search mr-1"></i>No se encontraron temas que coincidan con tu búsqueda.
      </div>
    </div>
  </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  var storageKey = 'manual_progreso_<?= preg_replace("/[^a-zA-Z0-9_]/", "", $rolSeleccionado); ?>';
  var checks = Array.prototype.slice.call(document.querySelectorAll('.manual-check'));
  var barra = document.getElementById('progresoBarra');
  var texto = document.getElementById('progresoTexto');

  function loadState() {
    try { return JSON.parse(localStorage.getItem(storageKey) || '{}'); } catch (e) { return {}; }
  }
  function saveState(obj) {
    try { localStorage.setItem(storageKey, JSON.stringify(obj)); } catch (e) {}
  }

  function updateProgress() {
    var total = checks.length;
    var done = checks.filter(function(c) { return c.checked; }).length;
    var pct = total > 0 ? Math.round((done / total) * 100) : 0;
    if (barra) barra.style.width = pct + '%';
    if (texto) texto.textContent = pct + '% completado (' + done + '/' + total + ')';
  }

  var state = loadState();
  checks.forEach(function(chk) {
    var id = chk.getAttribute('data-step-id');
    if (state[id]) chk.checked = true;
    chk.addEventListener('change', function() {
      var st = loadState();
      st[id] = chk.checked;
      saveState(st);
      updateProgress();
    });
  });

  document.querySelectorAll('.btn-marcar-hecho').forEach(function(btn) {
    btn.addEventListener('click', function() {
      var id = btn.getAttribute('data-step-id');
      var chk = document.getElementById('chk_' + id);
      if (chk) {
        chk.checked = true;
        chk.dispatchEvent(new Event('change'));
      }
      Swal.fire({ position: 'top-end', icon: 'success', title: '¡Paso marcado como entendido!', showConfirmButton: false, timer: 1400 });
    });
  });

  var btnReset = document.getElementById('btnReiniciarProgreso');
  if (btnReset) {
    btnReset.addEventListener('click', function() {
      saveState({});
      checks.forEach(function(c) { c.checked = false; });
      updateProgress();
    });
  }

  var inputSearch = document.getElementById('buscarManual');
  var emptyMsg = document.getElementById('sinResultadosManual');
  if (inputSearch) {
    inputSearch.addEventListener('input', function() {
      var q = inputSearch.value.trim().toLowerCase();
      var visible = 0;
      document.querySelectorAll('.manual-step-card').forEach(function(card) {
        var hay = (card.getAttribute('data-search') || '').indexOf(q) !== -1;
        card.style.display = hay ? '' : 'none';
        if (hay) visible++;
      });
      if (emptyMsg) emptyMsg.style.display = (visible === 0 && q !== '') ? 'block' : 'none';
    });
  }

  updateProgress();
});
</script>
