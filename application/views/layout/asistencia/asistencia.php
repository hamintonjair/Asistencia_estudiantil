<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div>
                    <h1>Lista de cursos </h1>
                </div>
                <div class="col-sm-6">
                    <button type="button" class="btn btn-primary" onclick="openModalAsistenciasA();"
                        data-toggle="modal">Mis asistencias</button>
                   
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Estos son los cursos a los cuales te encuentras matriculado. (<font color="red">
                            Si no aparece alguno de los cursos matrículados, comunícate con el docente. 
                        </font>) </h3>
                    </div>
                    <?php $Cursos; ?>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <div class='table-responsive'>
                            <table class="table table-light table-hover table-bordered">
                                <tr class="thead-dark">
                                    <th>Nombre del Curso</th>
                                    <th class="centered">Estado</th>
                                    <th class="centered">Acción</th>
                                </tr>
                                <?php if (empty($Cursos)) { ?>
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">No tienes cursos matriculados actualmente.</td>
                                </tr>
                                <?php } else { foreach ($Cursos as $curs): $estaHabilitada = !empty($curs->habilitada); ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($curs->curso, ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td style="text-align:center;">
                                        <?php if ($estaHabilitada): ?>
                                            <span class="badge badge-success px-2 py-1">Habilitada</span>
                                        <?php else: ?>
                                            <span class="badge badge-secondary px-2 py-1">No habilitada</span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="text-align: center;">
                                        <?php if ($estaHabilitada): ?>
                                            <a class="btn btn-primary" href="<?php echo base_url().'asistencias/asistenciasHabilitada/'.$curs->id ?>">
                                                <i class="fas fa-check-circle mr-1"></i> Ir a asistencias
                                            </a>
                                        <?php else: ?>
                                            <button type="button" class="btn btn-secondary" disabled title="El docente aún no ha habilitado la asistencia para este curso" style="cursor:not-allowed;opacity:0.65;">
                                                <i class="fas fa-lock mr-1"></i> Ir a asistencias
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; } ?>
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

<script>

    function vista(id) {
   
    let base_url = '/';

    $.ajax({
        url: base_url + 'asistencias/marcar/' + id,
        type: "GET",
        dataType: "json",
        data: {
            id: id
        },
    });
}
</script>