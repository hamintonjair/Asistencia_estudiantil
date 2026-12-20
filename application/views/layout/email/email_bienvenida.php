<?php
  $logoUrl = base_url() . 'login/logoInstitucion';
  $loginUrl = base_url() . 'login';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bienvenido al Sistema de Asistencia Estudiantil</title>
</head>
<body style="margin:0;padding:0;background-color:#f1f5f9;font-family:Arial,Helvetica,sans-serif;color:#1e293b;">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f1f5f9;padding:28px 12px;">
    <tr>
      <td align="center">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background:#ffffff;border-radius:14px;overflow:hidden;border:1px solid #e2e8f0;">
          <tr>
            <td style="background:#1e3a8a;padding:26px 28px;text-align:center;">
              <img src="<?= $logoUrl; ?>" alt="Logo Institucional" style="max-height:56px;max-width:190px;background:#ffffff;padding:8px 14px;border-radius:10px;margin-bottom:12px;">
              <h1 style="margin:0;color:#ffffff;font-size:20px;letter-spacing:0.4px;text-transform:uppercase;">Sistema de Control de Asistencia Estudiantil</h1>
            </td>
          </tr>
          <tr>
            <td style="padding:32px 28px;text-align:center;">
              <h2 style="margin:0 0 10px;color:#0f172a;font-size:21px;">¡Hola, <?= htmlspecialchars($nombreUsuario, ENT_QUOTES, 'UTF-8'); ?>!</h2>
              <p style="margin:0 0 18px;color:#475569;font-size:14.5px;line-height:1.6;">
                Bienvenido a la plataforma de control de asistencia estudiantil. Ya puedes iniciar sesión para gestionar tus clases, cursos y asistencias.
              </p>

              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:10px;margin:18px 0;">
                <tr>
                  <td style="padding:18px 20px;text-align:left;">
                    <p style="margin:0 0 8px;font-size:12px;color:#1e40af;font-weight:bold;text-transform:uppercase;letter-spacing:0.4px;">Tus credenciales de acceso</p>
                    <p style="margin:0 0 6px;font-size:14px;color:#0f172a;"><strong>Usuario (Correo):</strong> <?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?></p>
                    <p style="margin:0 0 12px;font-size:14px;color:#0f172a;"><strong>Contraseña temporal:</strong> <span style="background:#ffffff;padding:3px 9px;border-radius:6px;border:1px solid #93c5fd;font-family:monospace;font-weight:bold;color:#1d4ed8;"><?= htmlspecialchars($password, ENT_QUOTES, 'UTF-8'); ?></span></p>
                    <p style="margin:0;padding:10px 12px;background:#fef3c7;border-left:4px solid #d97706;border-radius:4px;font-size:13px;color:#78350f;line-height:1.5;">
                      <strong>Importante:</strong> Por tu seguridad, te recomendamos <strong>cambiar esta contraseña temporal</strong> al iniciar sesión desde la opción <em>Mi perfil</em>.
                    </p>
                  </td>
                </tr>
              </table>

              <a href="<?= $loginUrl; ?>" target="_blank" style="display:inline-block;background:#2563eb;color:#ffffff;text-decoration:none;font-weight:bold;font-size:15px;padding:13px 34px;border-radius:10px;margin-top:8px;">
                ACCEDER AHORA
              </a>
            </td>
          </tr>
          <tr>
            <td style="background:#0f172a;padding:16px 24px;text-align:center;color:#cbd5e1;font-size:12px;">
              Sistema de Control de Asistencia Estudiantil &middot; <a href="<?= $loginUrl; ?>" style="color:#93c5fd;text-decoration:underline;">Ir a la plataforma</a>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
