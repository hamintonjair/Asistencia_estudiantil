  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
      <!-- Content Header (Page header) -->
      <div class="content-header">
          <div class="container-fluid">
              <div class="row mb-2">
                  <div class="col-sm-6">
                      <h1 class="m-0 text-dark">Dashboard</h1>
                  </div><!-- /.col -->

              </div><!-- /.row -->
          </div><!-- /.container-fluid -->
      </div>
      <!-- /.content-header -->
      <!-- Main content -->
      <section class="content">
          <div class="container-fluid">
              <!-- Info boxes -->
              <div class="row">
                  <div class="col-12 col-sm-6 col-md-3">
                      <div class="info-box">
                          <span class="info-box-icon bg-info elevation-1"><i class="fas fa-users"></i></span>

                          <div class="info-box-content">
                              <span class="info-box-text">Docente</span>
                              <span class="info-box-number">
                                  <?php echo $docentes ?>
                              </span>

                          </div>
                          <?php if($_SESSION['rol'] == "Jefe" ){; ?>
                          <a href="<?php echo base_url(); ?>ir/a/docentes">
                              <h6>ir a docentes</h6>
                          </a>
                          <?php }; ?>
                          <!-- /.info-box-content -->
                      </div>
                      <!-- /.info-box -->
                  </div>
                  <!-- /.col -->
                  <div class="col-12 col-sm-6 col-md-3">
                      <div class="info-box mb-3">
                          <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-users"></i></span>

                          <div class="info-box-content">
                              <span class="info-box-text">Alumnos</span>
                              <span class="info-box-number"><?php echo $alumnos ?></span>
                          </div>
                          <?php if($_SESSION['rol'] == "Docente" ){; ?>
                          <a href="<?php echo base_url(); ?>ir/a/estudiantes">
                              <h6>ir a alumnos</h6>
                          </a>
                          <?php }; ?>
                          <!-- /.info-box-content -->
                      </div>
                      <!-- /.info-box -->
                  </div>
                  <!-- /.col -->

                  <!-- fix for small devices only -->
                  <div class="clearfix hidden-md-up"></div>

                  <div class="col-12 col-sm-6 col-md-3">
                      <div class="info-box mb-3">
                          <span class="info-box-icon bg-success elevation-1"><i class="fas fa-book"></i></span>

                          <div class="info-box-content">
                              <span class="info-box-text">Programas</span>
                              <span class="info-box-number"><?php echo $programas ?></span>
                          </div>
                          <?php if($_SESSION['rol'] == "Admin" ){; ?>
                          <a href="<?php echo base_url(); ?>ir/a/programas">
                              <h6>ir a programas</h6>
                          </a>
                          <?php }; ?>
                          <!-- /.info-box-content -->
                      </div>
                      <!-- /.info-box -->
                  </div>
                  <!-- /.col -->
                  <div class="col-12 col-sm-6 col-md-3">
                      <div class="info-box mb-3">
                          <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-book"></i></span>

                          <div class="info-box-content">
                              <span class="info-box-text">Cursos</span>
                              <span class="info-box-number"><?php echo $cursos ?></span>
                          </div>
                          <?php if($_SESSION['rol'] == "Admin" ){; ?>
                          <a href="<?php echo base_url(); ?>programas/cursos_">
                              <h6>ir a cursos</h6>
                          </a>
                          <?php }; ?>
                          <!-- /.info-box-content -->
                      </div>
                      <!-- /.info-box -->
                  </div>
                  <!-- /.col -->
              </div>
              <!-- /.row -->

              <div class="row">
                  <div class="col-md-12">
                      <div class="card">
                          <!-- /.card-header -->
                          <div class="card-body">
                              <div class="row">
                                  <div class="col-md-8">
                                      <p class="text-center">
                                          <strong>Calendario</strong>
                                      </p>

                                      <div class="calendar">
                                          <div class="header">
                                              <button id="prevMonth">Anterior</button>
                                              <h2 id="currentMonthYear" style="font-size:18px; text-align:center"></h2>
                                              <button id="nextMonth">Siguiente</button>
                                          </div>
                                          <table id="calendarBody"></table>

                                      </div>

                                      <!-- /.chart-responsive -->
                                  </div>
                                  <!-- /.col -->
                                  <div class="col-md-4">
                                      <p class="text-center">
                                          <strong>Gráfica porcentual</strong>
                                      </p>

                                      <div class="progress-group">
                                          Docente
                                          <span class="float-right"><b><?php echo $docentes ?></span>
                                          <div class="progress progress-sm">
                                              <div class="progress-bar bg-primary"
                                                  style="width: <?php echo $docentes ?>%"></div>
                                          </div>
                                      </div>
                                      <!-- /.progress-group -->

                                      <div class="progress-group">
                                          Alumnos
                                          <span class="float-right"><b><?php echo $alumnos ?></b></span>
                                          <div class="progress progress-sm">
                                              <div class="progress-bar bg-danger" style="width:<?php echo $alumnos ?>%">
                                              </div>
                                          </div>
                                      </div>

                                      <!-- /.progress-group -->
                                      <div class="progress-group">
                                          <span class="progress-text">Programas</span>
                                          <span class="float-right"><b><?php echo $programas ?></b></span>
                                          <div class="progress progress-sm">
                                              <div class="progress-bar bg-success"
                                                  style="width: <?php echo $programas ?>%"></div>
                                          </div>
                                      </div>

                                      <!-- /.progress-group -->
                                      <div class="progress-group">
                                          Cursos
                                          <span class="float-right"><b><?php echo $cursos ?></b></span>
                                          <div class="progress progress-sm">
                                              <div class="progress-bar bg-warning"
                                                  style="width: <?php echo $cursos ?>%"></div>
                                          </div>
                                      </div>
                                      <!-- /.progress-group -->
                                      <!-- <canvas id="graficaPorcentual" width="400" height="200"></canvas> -->
                                  </div>
                                  <!-- /.col -->
                              </div>
                              <!-- /.row -->
                          </div>
                          <!-- ./card-body -->
                      </div>
                      <!-- /.card -->
                  </div>
                  <!-- /.col -->
              </div>
              <div class="row pb-5 mb-3">
                  <div class="col-md-6 mb-4">
                      <div class="card card-primary card-outline h-100 shadow-sm">
                          <div class="card-header">
                              <h3 class="card-title font-weight-bold">
                                  <i class="fas fa-sticky-note text-primary mr-2"></i>Crear nueva nota
                              </h3>
                          </div>
                          <div class="card-body">
                              <!-- Formulario para ingresar una nueva nota -->
                              <form id="nuevaNotaForm">
                                  <?php if( $_SESSION['rol'] == 'Admin'): ?>
                                  <div class="form-group">
                                      <label for="tipo_nota">Tipo de nota: Personal / Pública para Jefe de programa (<span class="text-danger">*</span>)</label>
                                      <select class="form-control" name="tipo_nota" id="tipo_nota">
                                          <option value="personal">Personal</option>
                                          <option value="publica">Jefe de programas</option>
                                      </select>
                                  </div>
                                  <?php endif; ?>
                                  <?php if( $_SESSION['rol'] == 'Jefe'): ?>
                                  <div class="form-group">
                                      <label for="tipo_nota">Tipo de nota: Personal / Pública para Docentes / Administración (<span class="text-danger">*</span>)</label>
                                      <select class="form-control" name="tipo_nota" id="tipo_nota">
                                          <option value="personal">Personal</option>
                                          <option value="publica">Pública (Docentes)</option>
                                          <option value="admin">Administración</option>
                                      </select>
                                  </div>
                                  <?php endif; ?>

                                  <?php if($_SESSION['rol'] == 'Docente'): ?>
                                  <div class='form-group'>
                                      <label for='idCurso'>¿Su nota es para?</label>
                                      <input type="text" id="buscador3" class="form-control mb-2" placeholder="Buscar curso..."
                                          oninput="filtrarCurso()">
                                      <select class="form-control" id="idCurso" name="idCurso">
                                          <option selected="selected">Seleccionar..</option>
                                          <?php foreach ($curso as $row){ ?>
                                          <option value="<?php echo $row->idCurso; ?>"><?php echo $row->curso; ?></option>
                                          <?php }; ?>
                                          <option value="Jefe">Jefe de programa</option>
                                      </select>
                                  </div>
                                  <div class="form-group">
                                      <label for="tipo_nota">Personal / Pública (<span class="text-danger">*</span>)</label>
                                      <select class="form-control" name="tipo_nota" id="tipo_nota">
                                          <option value="personal">Personal</option>
                                          <option value="publica">Pública</option>
                                      </select>
                                  </div>
                                  <?php endif; ?>
                                  <?php if( $_SESSION['rol'] == 'Estudiante'): ?>
                                  <div class='form-group'>
                                      <label for='idCurso'>¿Su nota es para?</label>
                                      <input type="text" id="buscador3" class="form-control mb-2" placeholder="Buscar curso..."
                                          oninput="filtrarCurso()">
                                      <select class="form-control" id="idCurso" name="idCurso">
                                          <option selected="selected">Seleccionar..</option>
                                          <?php foreach ($curso as $row){ ?>
                                          <option value="<?php echo $row->idCurso; ?>"><?php echo $row->curso; ?></option>
                                          <?php }; ?>
                                      </select>
                                  </div>
                                  <div class="form-group">
                                      <label for="tipo_nota">Personal / Pública (<span class="text-danger">*</span>)</label>
                                      <select class="form-control" name="tipo_nota" id="tipo_nota">
                                          <option value="personal">Personal</option>
                                          <option value="publica">Pública</option>
                                      </select>
                                  </div>
                                  <?php endif; ?>

                                  <div class="form-group">
                                      <label for="titulo">Título (<span class="text-danger">*</span>)</label>
                                      <input type="text" class="form-control" name="titulo" id="titulo" placeholder="Escribe un título breve">
                                  </div>
                                  <div class="form-group">
                                      <label for="contenido">Contenido (<span class="text-danger">*</span>)</label>
                                      <textarea class="form-control" name="contenido" id="contenido" rows="3"
                                          placeholder="Escribe el contenido de tu nota..."></textarea>
                                  </div>
                                  <div class="form-group">
                                      <label for="color">Color de etiqueta (<span class="text-danger">*</span>)</label>
                                      <select class="form-control" name="color" id="color">
                                          <option value="yellow">Amarillo</option>
                                          <option value="blue">Azul</option>
                                          <option value="cyan">Cian</option>
                                          <option value="gray">Gris</option>
                                          <option value="orange">Naranja</option>
                                          <option value="magenta">Magenta</option>
                                          <option value="maroon">Marrón</option>
                                          <option value="purple">Morado</option>
                                          <option value="olive">Oliva</option>
                                          <option value="gold">Oro</option>
                                          <option value="silver">Plata</option>
                                          <option value="red">Rojo</option>
                                          <option value="pink">Rosa</option>
                                          <option value="salmon">Salmón</option>
                                          <option value="green">Verde</option>
                                          <option value="violet">Violeta</option>
                                      </select>
                                  </div>
                                  <button type="submit" class="btn btn-primary btn-block">
                                      <i class="fas fa-save mr-1"></i> Guardar Nota
                                  </button>
                              </form>
                          </div>
                      </div>
                  </div>

                  <div class="col-md-6 mb-4">
                      <!-- Notas personales -->
                      <div class="card card-info card-outline shadow-sm mb-4">
                          <div class="card-header">
                              <h3 class="card-title font-weight-bold">
                                  <i class="fas fa-bookmark text-info mr-2"></i>Notas personales
                              </h3>
                          </div>
                          <div class="card-body" style="max-height:300px;overflow-y:auto;">
                              <?php if(empty($notasPersonal)): ?>
                              <p class="text-center text-muted mb-0 py-3">No hay notas personales disponibles en este momento.</p>
                              <?php else: ?>
                              <ul class="notas-lista list-unstyled mb-0">
                                  <?php foreach ($notasPersonal as $nota): ?>
                                  <li class="nota-item nota-card-clean mb-2" data-id="<?php echo $nota->id; ?>"
                                      style="border-left: 5px solid <?php echo htmlspecialchars($nota->color, ENT_QUOTES, 'UTF-8'); ?>;">
                                      <div class="d-flex justify-content-between align-items-start">
                                          <strong class="text-dark">
                                              <?php if($_SESSION['rol'] == 'Estudiante'): ?>
                                                  <?php echo htmlspecialchars($nota->titulo, ENT_QUOTES, 'UTF-8'); ?> : <?php echo htmlspecialchars($nota->curso, ENT_QUOTES, 'UTF-8'); ?>
                                              <?php else: ?>
                                                  <?php echo htmlspecialchars($nota->titulo, ENT_QUOTES, 'UTF-8'); ?>
                                              <?php endif; ?>
                                          </strong>
                                          <button class="btnEliminarNota btn btn-outline-danger btn-xs ml-2">
                                              <i class="fas fa-trash-alt mr-1"></i>Eliminar
                                          </button>
                                      </div>
                                      <?php if(!empty($nota->contenido)): ?>
                                      <div class="contenido-nota text-secondary mt-1">
                                          <?php echo htmlspecialchars($nota->contenido, ENT_QUOTES, 'UTF-8'); ?>
                                      </div>
                                      <?php endif; ?>
                                  </li>
                                  <?php endforeach; ?>
                              </ul>
                              <?php endif; ?>
                          </div>
                      </div>

                      <!-- Notas públicas según el rol -->
                      <div class="card card-secondary card-outline shadow-sm mb-0">
                          <div class="card-header">
                              <h3 class="card-title font-weight-bold">
                                  <i class="fas fa-bullhorn text-secondary mr-2"></i>Notas públicas
                              </h3>
                          </div>
                          <div class="card-body">
                              <?php if($_SESSION['rol'] == 'Docente' || $_SESSION['rol'] == 'Estudiante'): ?>
                              <div class='form-group'>
                                  <label for='idCursos'>Notas públicas por curso</label>
                                  <input type="text" id="buscador34" class="form-control mb-2" placeholder="Buscar curso..."
                                      oninput="filtrarCursos()">
                                  <select class="form-control" id="idCursos" name="idCursos">
                                      <option selected="selected">Seleccionar..</option>
                                      <?php foreach ($curso as $row){ ?>
                                      <option value="<?php echo $row->idCurso; ?>"><?php echo $row->curso; ?></option>
                                      <?php }; ?>
                                  </select>
                              </div>
                              <div id="notasContainer" class="notas-publicas-box mb-3"></div>
                              <?php endif; ?>

                              <?php if( $_SESSION['rol'] == 'Jefe'): ?>
                              <div class='form-group'>
                                  <label for='idDocente'>Notas públicas de docentes y administración</label>
                                  <select class="form-control" id="idDocente" name="idDocente">
                                      <option selected="selected">Seleccionar..</option>
                                      <option value="Docente">Docente</option>
                                      <option value="Admin">Administración</option>
                                  </select>
                              </div>
                              <div id="notasContainerr" class="notas-publicas-box"></div>
                              <?php endif; ?>

                              <?php if( $_SESSION['rol'] == 'Docente'): ?>
                              <div class='form-group mt-3'>
                                  <label for='idJefe'>Notas públicas del jefe de programa</label>
                                  <select class="form-control" id="idJefe" name="idJefe">
                                      <option selected="selected">Seleccionar..</option>
                                      <option value="Jefe">Jefe de programa</option>
                                  </select>
                              </div>
                              <div id="notasContainerJ" class="notas-publicas-box"></div>
                              <?php endif; ?>

                              <?php if( $_SESSION['rol'] == 'Admin'): ?>
                              <div class='form-group'>
                                  <label for='idAdmin'>Notas públicas del jefe de programa</label>
                                  <select class="form-control" id="idAdmin" name="idAdmin">
                                      <option selected="selected">Seleccionar..</option>
                                      <option value="Jefe">Jefe de programa</option>
                                  </select>
                              </div>
                              <div id="notasContainerA" class="notas-publicas-box"></div>
                              <?php endif; ?>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
          <!--/. container-fluid -->
      </section>
      <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <style>
    .content-wrapper > .content {
      padding-bottom: 36px;
    }
    .nota-card-clean {
      background: #f8f9fa !important;
      color: #212529 !important;
      border-radius: 8px;
      padding: 12px 14px;
      border-top: 1px solid #e9ecef;
      border-right: 1px solid #e9ecef;
      border-bottom: 1px solid #e9ecef;
      box-shadow: 0 1px 2px rgba(0,0,0,0.04);
    }
    .nota-card-clean .contenido-nota {
      color: #495057 !important;
      font-size: 13.5px;
      font-weight: 400;
    }
    .notas-publicas-box .nota-item,
    .notas-publicas-box .nota {
      border-radius: 8px !important;
      padding: 12px 14px !important;
      margin-bottom: 10px !important;
      box-shadow: 0 1px 3px rgba(0,0,0,0.08);
    }
    .notas-publicas-box .nota-item *,
    .notas-publicas-box .nota * {
      text-shadow: none !important;
    }
  </style>

  <script>
// Obtén los datos de porcentajes por categoría (pueden ser proporcionados por el controlador o modelo)
document.addEventListener("DOMContentLoaded", function() {
    const data = {
        labels: ["Docentes", "Alumnos", "Programas", "Cursos"],
        datasets: [{
            data: [<?php echo $docentes ?>, <?php echo $alumnos ?>, <?php echo $programas ?>,
                <?php echo $cursos ?>
            ],
            backgroundColor: ["rgba(75, 192, 192, 0.2)", "rgba(255, 99, 132, 0.2)",
                "rgba(75, 192, 192, 0.2)", "rgba(255, 205, 86, 0.2)"
            ],
            borderColor: ["rgba(75, 192, 192, 1)", "rgba(255, 99, 132, 1)", "rgba(75, 192, 192, 1)",
                "rgba(255, 205, 86, 1)"
            ],
            borderWidth: 1
        }]
    };

    const canvasEl = document.getElementById("graficaPorcentual");
    if (!canvasEl) return;
    const ctx = canvasEl.getContext("2d");

    const graficaPorcentual = new Chart(ctx, {
        type: "bar",
        data: data,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
});
  </script>