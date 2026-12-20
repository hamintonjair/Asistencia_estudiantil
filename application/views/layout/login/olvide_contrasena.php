<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Uniclaretiana | Restaurar Contraseña</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/dist/css/adminlte.min.css">
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/libreria/sweetalert2/dist/sweetalert2.min.css">
  <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
</head>
<body class="hold-transition login-page">
  <div class="login-box">
    <div class="login-logo">
      <a href="<?php echo base_url(); ?>login"><b>Restaurar</b> Contraseña</a>
    </div>
    <div class="card">
      <div class="card-body login-card-body">
        <div class="text-center mb-3">
          <img src="<?php echo base_url(); ?>assets/dist/img/logo.jpeg" alt="Logo" class="brand-image img-circle elevation-3" style="max-width:140px;">
        </div>
        <p class="login-box-msg">Ingresa tu correo electrónico registrado para enviarte el enlace de recuperación.</p>

        <form id="formRecetPass" method="post" autocomplete="off">
          <div class="input-group mb-3">
            <input type="email" name="resetEmail" id="resetEmail" class="form-control" placeholder="Correo electrónico" required>
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-envelope"></span>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-12">
              <button type="submit" class="btn btn-primary btn-block">Enviar enlace de recuperación</button>
            </div>
          </div>
        </form>

        <p class="mt-3 mb-1 text-center">
          <a href="<?php echo base_url(); ?>login"><i class="fas fa-arrow-left mr-1"></i> Volver al inicio de sesión</a>
        </p>
      </div>
    </div>
    <div class="text-center mt-3" style="font-size:12px;color:#6c757d;">
      Copyright &copy; <?php echo date("Y"); ?> Todos los derechos reservados •
      <a href="https://dev-jojama.onrender.com/" target="_blank" rel="noopener noreferrer"><strong>Developer Jojama — Visite mi página web</strong></a>
    </div>
  </div>

  <script src="<?php echo base_url(); ?>assets/plugins/jquery/jquery.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/dist/js/adminlte.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/libreria/sweetalert2/dist/sweetalert2.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/dist/js/login.js"></script>
</body>
</html>
