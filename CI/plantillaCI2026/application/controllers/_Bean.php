<?php
class _Bean extends CI_Controller
{
    function index()
    {
        $this->r();
    }

    function c()
    {
        frame($this, '_bean/c');
    }

    function cPost()
    {
        $nombre = isset($_POST['nombre']) ? $_POST['nombre'] : null;
        $this->load->model('_Bean_model');
        try {
            $this->_Bean_model->c($nombre);
            header('Location:' . base_url() . '_bean/r');
        } catch (Exception $e) {
            header('Location:' . base_url() . '_bean/error?mensaje=' . $e->getMessage());
        }
    }

    function r()
    {
        $this->load->model('_Bean_model');
        $data['_beans'] = $this->_Bean_model->r();
        frame($this, '_bean/r', $data);
    }

    function error()
    {
        $data['mensaje'] = isset($_GET['mensaje']) ? $_GET['mensaje'] : 'Ha ocuurrido un error';
        frame($this, '_templates/error', $data);
    }
}
?>