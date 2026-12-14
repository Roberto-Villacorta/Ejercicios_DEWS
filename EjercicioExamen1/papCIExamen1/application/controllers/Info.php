<?php
class Info extends CI_Controller
{
    public function index()
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        $data['mensaje'] = isset($_SESSION['_mensaje']) ? $_SESSION['_mensaje'] : 'Pulsa el botón para volver';
        $data['link'] = isset($_SESSION['_link']) ? $_SESSION['_link'] : '';
        $data['severidad'] = isset($_SESSION['_severidad']) ? $_SESSION['_severidad'] : 'info';

        frame($this, '_templates/info', $data);
    }
}
?>
