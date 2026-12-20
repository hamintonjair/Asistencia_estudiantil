<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class CorreoModel extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->ensureTable();
    }

    private function ensureTable()
    {
        $sql = "CREATE TABLE IF NOT EXISTS `configuracion_correo` (
            `id` INT(11) NOT NULL AUTO_INCREMENT,
            `nombre_config` VARCHAR(100) NOT NULL DEFAULT 'Principal',
            `proveedor` VARCHAR(30) NOT NULL DEFAULT 'brevo',
            `smtp_host` VARCHAR(150) DEFAULT NULL,
            `smtp_port` INT(11) DEFAULT 587,
            `smtp_crypto` VARCHAR(10) DEFAULT 'tls',
            `smtp_user` VARCHAR(150) DEFAULT NULL,
            `smtp_pass` TEXT DEFAULT NULL,
            `api_key` TEXT DEFAULT NULL,
            `from_email` VARCHAR(150) NOT NULL,
            `from_name` VARCHAR(150) NOT NULL DEFAULT 'Sistema de Asistencias',
            `es_predeterminada` TINYINT(1) NOT NULL DEFAULT 0,
            `activo` TINYINT(1) NOT NULL DEFAULT 1,
            `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        $this->db->query($sql);

        $sqlSys = "CREATE TABLE IF NOT EXISTS `configuracion_sistema` (
            `id` INT(11) NOT NULL AUTO_INCREMENT,
            `nombre_institucion` VARCHAR(150) NOT NULL DEFAULT 'Control de Asistencia Estudiantil',
            `logo` LONGTEXT DEFAULT NULL,
            `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        $this->db->query($sqlSys);
    }

    public function getLogoUrl()
    {
        $row = $this->db->where('id', 1)->get('configuracion_sistema')->row();
        if ($row && !empty($row->logo) && strpos($row->logo, 'data:image/') === 0) {
            return $row->logo;
        }
        return base_url() . 'assets/dist/img/logo.jpeg';
    }

    public function saveLogo($dataUri)
    {
        $row = $this->db->where('id', 1)->get('configuracion_sistema')->row();
        if ($row) {
            return $this->db->where('id', 1)->update('configuracion_sistema', array('logo' => $dataUri));
        }
        return $this->db->insert('configuracion_sistema', array(
            'id' => 1,
            'nombre_institucion' => 'Control de Asistencia Estudiantil',
            'logo' => $dataUri,
        ));
    }

    public function getCuentas()
    {
        return $this->db->order_by('es_predeterminada', 'DESC')->order_by('id', 'DESC')->get('configuracion_correo')->result();
    }

    public function getCuenta($id)
    {
        return $this->db->where('id', intval($id))->get('configuracion_correo')->row();
    }

    public function getPredeterminada()
    {
        $row = $this->db->where('es_predeterminada', 1)->where('activo', 1)->limit(1)->get('configuracion_correo')->row();
        if (!$row) {
            $row = $this->db->where('activo', 1)->order_by('id', 'DESC')->limit(1)->get('configuracion_correo')->row();
        }
        return $row;
    }

    public function saveCuenta($data, $id = 0)
    {
        $count = $this->db->count_all('configuracion_correo');
        if (!empty($data['es_predeterminada']) || $count === 0) {
            $this->db->update('configuracion_correo', array('es_predeterminada' => 0));
            $data['es_predeterminada'] = 1;
        }
        if ($id > 0) {
            $this->db->where('id', intval($id))->update('configuracion_correo', $data);
            return intval($id);
        }
        $this->db->insert('configuracion_correo', $data);
        return $this->db->insert_id();
    }

    public function setPredeterminada($id)
    {
        $this->db->update('configuracion_correo', array('es_predeterminada' => 0));
        return $this->db->where('id', intval($id))->update('configuracion_correo', array('es_predeterminada' => 1));
    }

    public function deleteCuenta($id)
    {
        $row = $this->getCuenta($id);
        $ok = $this->db->where('id', intval($id))->delete('configuracion_correo');
        if ($ok && $row && intval($row->es_predeterminada) === 1) {
            $next = $this->db->order_by('id', 'DESC')->limit(1)->get('configuracion_correo')->row();
            if ($next) {
                $this->db->where('id', $next->id)->update('configuracion_correo', array('es_predeterminada' => 1));
            }
        }
        return $ok;
    }

    public function dispatchRawEmail($toEmail, $toName, $subject, $htmlBody, &$errorMsg = '', $cuentaId = 0)
    {
        $cfg = $cuentaId > 0 ? $this->getCuenta($cuentaId) : $this->getPredeterminada();
        if (!$cfg) {
            $errorMsg = 'No hay ninguna cuenta de correo configurada. Ve a Configuración de Correo en el panel Admin.';
            return false;
        }

        $prov = strtolower(trim((string)$cfg->proveedor));
        $fromEmail = trim((string)$cfg->from_email);
        $fromName = trim((string)$cfg->from_name) ?: 'Sistema de Asistencias';

        if ($prov === 'brevo') {
            $apiKey = trim((string)$cfg->api_key);
            if ($apiKey === '') {
                $errorMsg = 'Falta la API Key de Brevo.';
                return false;
            }
            $payload = array(
                'sender' => array('name' => $fromName, 'email' => $fromEmail),
                'to' => array(array('email' => $toEmail, 'name' => $toName ?: $toEmail)),
                'subject' => $subject,
                'htmlContent' => $htmlBody,
            );
            $ch = curl_init('https://api.brevo.com/v3/smtp/email');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'accept: application/json',
                'content-type: application/json',
                'api-key: ' . $apiKey,
            ));
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
            curl_setopt($ch, CURLOPT_TIMEOUT, 20);
            $resp = curl_exec($ch);
            $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlErr = curl_error($ch);
            curl_close($ch);

            if ($curlErr) {
                $errorMsg = 'Error cURL Brevo: ' . $curlErr;
                return false;
            }
            if ($code >= 200 && $code < 300) {
                return true;
            }
            $errorMsg = 'Brevo API (' . $code . '): ' . $resp;
            return false;
        }

        if ($prov === 'resend') {
            $apiKey = trim((string)$cfg->api_key);
            if ($apiKey === '') {
                $errorMsg = 'Falta la API Key de Resend.';
                return false;
            }
            $payload = array(
                'from' => $fromName . ' <' . $fromEmail . '>',
                'to' => array($toEmail),
                'subject' => $subject,
                'html' => $htmlBody,
            );
            $ch = curl_init('https://api.resend.com/emails');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Authorization: Bearer ' . $apiKey,
                'Content-Type: application/json',
            ));
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
            curl_setopt($ch, CURLOPT_TIMEOUT, 20);
            $resp = curl_exec($ch);
            $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlErr = curl_error($ch);
            curl_close($ch);

            if ($curlErr) {
                $errorMsg = 'Error cURL Resend: ' . $curlErr;
                return false;
            }
            if ($code >= 200 && $code < 300) {
                return true;
            }
            $errorMsg = 'Resend API (' . $code . '): ' . $resp;
            return false;
        }

        // SMTP fallback
        try {
            $config = array(
                'protocol' => 'smtp',
                'smtp_host' => $cfg->smtp_host,
                'smtp_user' => $cfg->smtp_user,
                'smtp_pass' => $cfg->smtp_pass,
                'smtp_port' => intval($cfg->smtp_port) ?: 587,
                'smtp_crypto' => $cfg->smtp_crypto ?: 'tls',
                'smtp_timeout' => 15,
                'mailtype' => 'html',
                'wordwrap' => TRUE,
                'charset' => 'utf-8',
                'newline' => "\r\n",
                'crlf' => "\r\n",
            );
            $this->load->library('email');
            $this->email->clear(TRUE);
            $this->email->initialize($config);
            $this->email->from($fromEmail, $fromName);
            $this->email->to($toEmail, $toName ?: $toEmail);
            $this->email->subject($subject);
            $this->email->message($htmlBody);
            if ($this->email->send(FALSE)) {
                return true;
            }
            $errorMsg = strip_tags($this->email->print_debugger(array('headers')));
            return false;
        } catch (Exception $e) {
            $errorMsg = $e->getMessage();
            return false;
        }
    }
}
