<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Control de Asistencia Estudiantil | Restaurar Contraseña</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/dist/css/adminlte.min.css">
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/libreria/sweetalert2/dist/sweetalert2.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    body.asistencia-login-body {
      margin: 0;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
      background: radial-gradient(circle at 15% 20%, rgba(59, 130, 246, 0.35), transparent 45%),
                  linear-gradient(135deg, #0f172a 0%, #1e3a8a 55%, #1d4ed8 100%);
    }
    .login-stage {
      flex: 1 0 auto;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 28px 16px;
    }
    .recover-card {
      width: 100%;
      max-width: 440px;
      background: #ffffff;
      border-radius: 20px;
      padding: 34px 30px;
      box-shadow: 0 25px 60px rgba(2, 6, 23, 0.45);
    }
    .brand-logo-wrap {
      background: #f8fafc;
      border: 1px solid #e2e8f0;
      border-radius: 14px;
      padding: 10px 16px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 18px;
    }
    .brand-logo-wrap img {
      max-height: 50px;
      max-width: 190px;
      object-fit: contain;
    }
    .login-footer {
      flex-shrink: 0;
      text-align: center;
      padding: 14px 16px 18px;
      font-size: 12.5px;
      color: rgba(241, 245, 249, 0.9);
      background: rgba(15, 23, 42, 0.28);
      border-top: 1px solid rgba(255, 255, 255, 0.1);
    }
    .login-footer a { color: #ffffff; text-decoration: underline; font-weight: 700; }
  </style>
</head>
<body class="asistencia-login-body">
  <main class="login-stage">
    <div class="recover-card">
      <div class="text-center">
        <div class="brand-logo-wrap">
          <?php
            $CI =& get_instance();
            $CI->load->model('CorreoModel');
            $logoLogin = $CI->CorreoModel->getLogoUrl();
          ?>
          <img src="<?php echo htmlspecialchars($logoLogin, ENT_QUOTES, 'UTF-8'); ?>" alt="Logo Institucional">
        </div>
        <h2 style="font-size:21px;font-weight:800;color:#0f172a;margin:0 0 6px;">Restaurar Contraseña</h2>
        <p style="font-size:13px;color:#64748b;margin-bottom:22px;">
          Ingresa tu correo electrónico registrado para enviarte el enlace de recuperación.
        </p>
      </div>

      <form id="formRecetPass" method="post" autocomplete="off">
        <div class="form-group">
          <label for="resetEmail" style="font-size:12.5px;font-weight:600;color:#334155;">Correo electrónico</label>
          <div class="input-group">
            <input type="email" name="resetEmail" id="resetEmail" class="form-control" style="height:44px;border-radius:10px 0 0 10px;" placeholder="correo@institucion.edu.co" required>
            <div class="input-group-append">
              <div class="input-group-text" style="border-radius:0 10px 10px 0;background:#f8fafc;">
                <span class="fas fa-envelope"></span>
              </div>
            </div>
          </div>
        </div>
        <button type="submit" class="btn btn-primary btn-block" style="height:44px;border-radius:10px;background:linear-gradient(135deg,#1d4ed8,#2563eb);border:none;font-weight:700;">
          <i class="fas fa-paper-plane mr-2"></i>Enviar enlace de recuperación
        </button>
      </form>

      <p class="mt-3 mb-0 text-center">
        <a href="<?php echo base_url(); ?>login" style="font-size:13px;font-weight:600;color:#1d4ed8;">
          <i class="fas fa-arrow-left mr-1"></i>Volver al inicio de sesión
        </a>
      </p>
    </div>
  </main>

  <footer class="login-footer">
    Copyright &copy; <?php echo date("Y"); ?> Todos los derechos reservados &bull;
    <a href="https://dev-jojama.onrender.com/" target="_blank" rel="noopener noreferrer">Developer Jojama — Visite mi página web</a>
  </footer>

  <script src="<?php echo base_url(); ?>assets/plugins/jquery/jquery.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/dist/js/adminlte.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/libreria/sweetalert2/dist/sweetalert2.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/dist/js/login.js"></script>
</body>
</html>
