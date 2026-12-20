<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Control de Asistencia Estudiantil | Iniciar Sesión</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/libreria/sweetalert2/dist/sweetalert2.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }
        body.asistencia-login-body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: radial-gradient(circle at 15% 20%, rgba(59, 130, 246, 0.35), transparent 45%),
                        radial-gradient(circle at 85% 80%, rgba(14, 165, 233, 0.25), transparent 45%),
                        linear-gradient(135deg, #0f172a 0%, #1e3a8a 55%, #1d4ed8 100%);
            color: #1f2937;
        }
        .login-stage {
            flex: 1 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 28px 16px;
        }
        .login-shell {
            width: 100%;
            max-width: 920px;
            background: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(2, 6, 23, 0.45);
            display: grid;
            grid-template-columns: 1.05fr 1fr;
        }
        .login-brand-panel {
            background: linear-gradient(160deg, #0f172a 0%, #1e3a8a 60%, #2563eb 100%);
            color: #ffffff;
            padding: 40px 36px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
        }
        .brand-logo-wrap {
            background: #ffffff;
            border-radius: 14px;
            padding: 12px 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            max-width: 220px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
            margin-bottom: 24px;
        }
        .brand-logo-wrap img {
            max-height: 54px;
            max-width: 100%;
            width: auto;
            height: auto;
            object-fit: contain;
            display: block;
        }
        .brand-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 999px;
            padding: 5px 12px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.4px;
            text-transform: uppercase;
            margin-bottom: 14px;
            width: fit-content;
        }
        .login-brand-panel h1 {
            font-size: 26px;
            font-weight: 800;
            line-height: 1.2;
            margin: 0 0 12px;
            color: #ffffff;
        }
        .login-brand-panel p.lead-desc {
            font-size: 13.5px;
            line-height: 1.6;
            color: rgba(226, 232, 240, 0.9);
            margin: 0 0 24px;
        }
        .feature-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .feature-list li {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            color: #e2e8f0;
        }
        .feature-icon {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.14);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #93c5fd;
            flex-shrink: 0;
        }
        .login-form-panel {
            padding: 40px 36px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #ffffff;
        }
        .login-form-panel h2 {
            font-size: 22px;
            font-weight: 800;
            color: #0f172a;
            margin: 0 0 4px;
        }
        .login-form-panel .sub {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 22px;
        }
        .form-label-modern {
            font-size: 12.5px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
            display: block;
        }
        .login-form-panel .form-control,
        .login-form-panel .custom-select {
            height: 44px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            font-size: 14px;
            color: #0f172a;
        }
        .login-form-panel .form-control:focus,
        .login-form-panel .custom-select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }
        .input-group .form-control {
            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
        }
        .input-group-append .btn,
        .input-group-append .input-group-text {
            border-top-right-radius: 10px !important;
            border-bottom-right-radius: 10px !important;
            border-color: #cbd5e1;
            background: #f8fafc;
            color: #475569;
        }
        .btn-login-primary {
            height: 45px;
            border-radius: 10px;
            background: linear-gradient(135deg, #1d4ed8, #2563eb);
            border: none;
            font-weight: 700;
            font-size: 14.5px;
            letter-spacing: 0.2px;
            box-shadow: 0 10px 20px rgba(37, 99, 235, 0.25);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .btn-login-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 24px rgba(37, 99, 235, 0.35);
            background: linear-gradient(135deg, #1e40af, #1d4ed8);
        }
        .demo-hint {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 10px;
            padding: 9px 12px;
            font-size: 12px;
            color: #1e3a8a;
            margin-bottom: 14px;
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
        .login-footer a {
            color: #ffffff;
            text-decoration: underline;
            font-weight: 700;
        }
        @media (max-width: 768px) {
            .login-shell {
                grid-template-columns: 1fr;
                max-width: 460px;
            }
            .login-brand-panel {
                padding: 26px 24px;
            }
            .feature-list {
                display: none;
            }
            .login-form-panel {
                padding: 28px 24px;
            }
        }
    </style>
</head>

<body class="asistencia-login-body">
    <main class="login-stage">
        <div class="login-shell">
            <!-- Panel de identidad de la plataforma -->
            <div class="login-brand-panel">
                <div>
                    <div class="brand-logo-wrap">
                        <?php
                            $CI =& get_instance();
                            $CI->load->model('CorreoModel');
                            $logoLogin = $CI->CorreoModel->getLogoUrl();
                        ?>
                        <img src="<?php echo htmlspecialchars($logoLogin, ENT_QUOTES, 'UTF-8'); ?>" alt="Logo Institucional">
                    </div>
                    <div class="brand-pill">
                        <i class="fas fa-user-check"></i> Plataforma Académica
                    </div>
                    <h1>Sistema de Control de Asistencia Estudiantil</h1>
                    <p class="lead-desc">
                        Gestiona la asistencia académica con validación de ubicación, control por roles y reportes en tiempo real.
                    </p>
                </div>

                <ul class="feature-list">
                    <li>
                        <span class="feature-icon"><i class="fas fa-map-marker-alt"></i></span>
                        <span>Registro de asistencia verificado por geolocalización</span>
                    </li>
                    <li>
                        <span class="feature-icon"><i class="fas fa-users-cog"></i></span>
                        <span>Acceso por roles: Admin, Jefe de programa, Docente y Estudiante</span>
                    </li>
                    <li>
                        <span class="feature-icon"><i class="fas fa-chart-bar"></i></span>
                        <span>Seguimiento de cursos, notas públicas y notificaciones por correo</span>
                    </li>
                </ul>
            </div>

            <!-- Panel del formulario -->
            <div class="login-form-panel">
                <h2>Iniciar Sesión</h2>
                <p class="sub">Selecciona tu perfil e ingresa tus credenciales de acceso.</p>

                <form id="frmLogin" method="post" autocomplete="off">
                    <div class="form-group">
                        <label class="form-label-modern" for="perfil">Perfil de acceso <span class="text-danger">*</span></label>
                        <select class="custom-select" name="perfil" id="perfil" required>
                            <option value="">Seleccionar perfil...</option>
                            <option value="Admin" selected>Administrador</option>
                            <option value="Jefe">Jefe de programa</option>
                            <option value="Docente">Docente</option>
                            <option value="Estudiante">Estudiante</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label-modern" for="email">Correo electrónico <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="email" name="email" id="email" class="form-control" placeholder="correo@institucion.edu.co" value="prueba@gmail.com" required>
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fas fa-envelope"></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label-modern" for="password">Contraseña <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" name="password" id="password" class="form-control" placeholder="Ingresa tu contraseña" value="123456" required>
                            <div class="input-group-append">
                                <button class="btn btn-outline-secondary" type="button" id="btnTogglePass" title="Mostrar u ocultar contraseña">
                                    <i class="fas fa-eye" id="iconTogglePass"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="demo-hint" id="demoHintBox">
                        <strong><i class="fas fa-key mr-1"></i>Demo <span id="demoRolLabel">Admin</span>:</strong> <code id="demoEmailLabel">prueba@gmail.com</code> &middot; <code>123456</code>
                    </div>

                    <div class="d-flex justify-content-end mb-3">
                        <a href="<?php echo base_url(); ?>restaurar_contrasena" style="font-size:13px;font-weight:600;color:#1d4ed8;">
                            <i class="fas fa-unlock-alt mr-1"></i>¿Olvidaste tu contraseña?
                        </a>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block btn-login-primary">
                        <i class="fas fa-sign-in-alt mr-2"></i>Iniciar Sesión
                    </button>
                    <div id="geoStatusLogin" class="text-center mt-2" style="font-size:12px;color:#64748b;">
                        <i class="fas fa-map-marker-alt mr-1 text-primary"></i>Solicitando permiso de ubicación del dispositivo...
                    </div>
                </form>
            </div>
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
    <script>
        (function() {
            var demoAccounts = {
                Admin:      { label: 'Admin',            email: 'prueba@gmail.com',       pass: '123456' },
                Jefe:       { label: 'Jefe de programa', email: 'jilmar@gmail.com',       pass: '123456' },
                Docente:    { label: 'Docente',          email: 'daniel@gmail.com',       pass: '123456' },
                Estudiante: { label: 'Estudiante',       email: 'mafia00796@outlook.com', pass: '123456' }
            };
            var selPerfil = document.getElementById('perfil');
            var inpEmail = document.getElementById('email');
            var inpPass = document.getElementById('password');
            var lblRol = document.getElementById('demoRolLabel');
            var lblEmail = document.getElementById('demoEmailLabel');

            function syncDemoCredentials() {
                if (!selPerfil) return;
                var acc = demoAccounts[selPerfil.value];
                if (!acc) return;
                if (inpEmail) inpEmail.value = acc.email;
                if (inpPass) inpPass.value = acc.pass;
                if (lblRol) lblRol.textContent = acc.label;
                if (lblEmail) lblEmail.textContent = acc.email;
            }

            if (selPerfil) {
                selPerfil.addEventListener('change', syncDemoCredentials);
                syncDemoCredentials();
            }

            // Solicitar permiso de geolocalización del dispositivo al iniciar sesión
            var geoStatus = document.getElementById('geoStatusLogin');
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    function(pos) {
                        try {
                            sessionStorage.setItem('geo_lat', String(pos.coords.latitude));
                            sessionStorage.setItem('geo_lng', String(pos.coords.longitude));
                            sessionStorage.setItem('geo_ts', String(Date.now()));
                        } catch (e) {}
                        if (geoStatus) {
                            geoStatus.innerHTML = '<i class="fas fa-check-circle mr-1 text-success"></i>Ubicación del dispositivo lista para control de asistencia.';
                            geoStatus.style.color = '#15803d';
                        }
                    },
                    function() {
                        if (geoStatus) {
                            geoStatus.innerHTML = '<i class="fas fa-exclamation-triangle mr-1 text-warning"></i>Permite la ubicación en tu navegador para poder marcar asistencia.';
                            geoStatus.style.color = '#b45309';
                        }
                    },
                    { enableHighAccuracy: true, timeout: 10000, maximumAge: 60000 }
                );
            } else if (geoStatus) {
                geoStatus.innerHTML = '<i class="fas fa-info-circle mr-1"></i>Tu navegador no soporta geolocalización.';
            }

            var btn = document.getElementById('btnTogglePass');
            if (!btn) return;
            btn.addEventListener('click', function() {
                var inp = document.getElementById('password');
                var ico = document.getElementById('iconTogglePass');
                if (!inp) return;
                if (inp.type === 'password') {
                    inp.type = 'text';
                    if (ico) { ico.classList.remove('fa-eye'); ico.classList.add('fa-eye-slash'); }
                } else {
                    inp.type = 'password';
                    if (ico) { ico.classList.remove('fa-eye-slash'); ico.classList.add('fa-eye'); }
                }
            });
        })();
    </script>
</body>

</html>
