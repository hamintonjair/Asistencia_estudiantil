<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Correo extends CI_Controller
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (empty($_SESSION['activo']) || $_SESSION['rol'] !== 'Admin') {
            header('Location: /login');
            exit;
        }
        parent::__construct();
        $this->load->model('CorreoModel');
    }

    public function index()
    {
        $data['cuentas'] = $this->CorreoModel->getCuentas();
        $data['logo_actual'] = $this->CorreoModel->getLogoUrl();
        $this->load->view('layout/template/header', $data);
        $this->load->view('layout/template/aside');
        $this->load->view('layout/correo/configuracion_correo', $data);
        $this->load->view('layout/template/footer');
    }

    public function guardarLogo()
    {
        ob_start();
        if (empty($_FILES['logo']['tmp_name']) || $_FILES['logo']['error'] !== UPLOAD_ERR_OK) {
            $res = array('status' => false, 'msg' => 'Selecciona una imagen válida para el logo.');
        } elseif ($_FILES['logo']['size'] > 2 * 1024 * 1024) {
            $res = array('status' => false, 'msg' => 'La imagen supera el tamaño máximo de 2 MB.');
        } else {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $_FILES['logo']['tmp_name']);
            finfo_close($finfo);
            $allowed = array('image/jpeg', 'image/png', 'image/webp', 'image/gif');
            if (!in_array($mime, $allowed, true)) {
                $res = array('status' => false, 'msg' => 'Formato no permitido. Usa PNG, JPG, WEBP o GIF.');
            } else {
                $bin = file_get_contents($_FILES['logo']['tmp_name']);
                $dataUri = 'data:' . $mime . ';base64,' . base64_encode($bin);
                $ok = $this->CorreoModel->saveLogo($dataUri);
                $res = $ok
                    ? array('status' => true, 'msg' => 'Logo actualizado correctamente en Login y Menú lateral.', 'logo' => $dataUri)
                    : array('status' => false, 'msg' => 'No se pudo guardar el logo en la base de datos.');
            }
        }
        while (ob_get_level() > 0) { ob_end_clean(); }
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($res, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function guardar()
    {
        ob_start();
        $id = intval($this->input->post('id'));
        $nombre = trim((string)$this->input->post('nombre_config')) ?: 'Cuenta Principal';
        $proveedor = strtolower(trim((string)$this->input->post('proveedor'))) ?: 'brevo';
        $fromEmail = trim((string)$this->input->post('from_email'));
        $fromName = trim((string)$this->input->post('from_name')) ?: 'Sistema de Asistencias';
        $esPred = $this->input->post('es_predeterminada') ? 1 : 0;

        if ($fromEmail === '') {
            $res = array('status' => false, 'msg' => 'El correo remitente (From Email) es obligatorio.');
        } else {
            $payload = array(
                'nombre_config' => $nombre,
                'proveedor' => $proveedor,
                'smtp_host' => trim((string)$this->input->post('smtp_host')),
                'smtp_port' => intval($this->input->post('smtp_port')) ?: 587,
                'smtp_crypto' => trim((string)$this->input->post('smtp_crypto')) ?: 'tls',
                'smtp_user' => trim((string)$this->input->post('smtp_user')),
                'from_email' => $fromEmail,
                'from_name' => $fromName,
                'es_predeterminada' => $esPred,
                'activo' => 1,
            );
            $smtpPass = trim((string)$this->input->post('smtp_pass'));
            $apiKey = trim((string)$this->input->post('api_key'));
            if ($smtpPass !== '' || $id === 0) {
                $payload['smtp_pass'] = $smtpPass;
            }
            if ($apiKey !== '' || $id === 0) {
                $payload['api_key'] = $apiKey;
            }

            $savedId = $this->CorreoModel->saveCuenta($payload, $id);
            $res = $savedId
                ? array('status' => true, 'msg' => 'Configuración de correo guardada correctamente.')
                : array('status' => false, 'msg' => 'No se pudo guardar la configuración.');
        }

        while (ob_get_level() > 0) { ob_end_clean(); }
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($res, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function predeterminar()
    {
        ob_start();
        $id = intval($this->input->post('id'));
        $ok = $id > 0 ? $this->CorreoModel->setPredeterminada($id) : false;
        while (ob_get_level() > 0) { ob_end_clean(); }
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(array(
            'status' => (bool)$ok,
            'msg' => $ok ? 'Cuenta establecida como predeterminada.' : 'No se pudo actualizar.'
        ), JSON_UNESCAPED_UNICODE);
        die();
    }

    public function eliminar()
    {
        ob_start();
        $id = intval($this->input->post('id'));
        $ok = $id > 0 ? $this->CorreoModel->deleteCuenta($id) : false;
        while (ob_get_level() > 0) { ob_end_clean(); }
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(array(
            'status' => (bool)$ok,
            'msg' => $ok ? 'Cuenta de correo eliminada.' : 'No se pudo eliminar la cuenta.'
        ), JSON_UNESCAPED_UNICODE);
        die();
    }

    public function probar()
    {
        ob_start();
        $destino = trim((string)$this->input->post('email_prueba'));
        $cuentaId = intval($this->input->post('cuenta_id'));
        if ($destino === '' || !filter_var($destino, FILTER_VALIDATE_EMAIL)) {
            $res = array('status' => false, 'msg' => 'Ingresa un correo de destino válido.');
        } else {
            $html = '<div style="font-family:Arial,sans-serif;max-width:560px;margin:0 auto;border:1px solid #e5e7eb;border-radius:10px;overflow:hidden;">'
                . '<div style="background:#007bff;color:#fff;padding:18px 24px;"><h2 style="margin:0;font-size:18px;">Correo de Prueba — Sistema de Asistencias</h2></div>'
                . '<div style="padding:22px 24px;color:#333;font-size:14px;line-height:1.6;">'
                . '<p>¡Hola! Este es un correo de prueba enviado desde la <strong>Configuración de Correo</strong> del Sistema de Control de Asistencia Estudiantil.</p>'
                . '<p style="color:#16a34a;font-weight:bold;">✔ La conexión con tu servicio de correo funciona correctamente.</p>'
                . '</div></div>';
            $err = '';
            $ok = $this->CorreoModel->dispatchRawEmail($destino, $destino, 'Correo de prueba — Sistema de Asistencias', $html, $err, $cuentaId);
            $res = $ok
                ? array('status' => true, 'msg' => 'Correo de prueba enviado correctamente a ' . $destino)
                : array('status' => false, 'msg' => 'Error al enviar: ' . $err);
        }
        while (ob_get_level() > 0) { ob_end_clean(); }
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($res, JSON_UNESCAPED_UNICODE);
        die();
    }
}
