<?php
function frame($controlador, $rutaVista, $datos = [])
{
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    if (isset($_SESSION['persona'])) {
        $datos['_header']['user'] = $_SESSION['user'];
    }
    $controlador->load->view('_t/head', $datos);
    $controlador->load->view('_t/header', $datos);
    $controlador->load->view('_t/nav', $datos);
    $controlador->load->view($rutaVista, $datos);
    $controlador->load->view('_t/footer', $datos);
    $controlador->load->view('_t/end');
}

function prg($mensaje = 'Pulsa el botón para volver', $link = '', $severidad = 'danger')
{
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION['_msg']['text'] = $mensaje;
    $_SESSION['_msg']['uri'] = $link;
    $_SESSION['_msg']['severity'] = $severidad;

    header('Location:' . base_url() . 'info');
}

?>