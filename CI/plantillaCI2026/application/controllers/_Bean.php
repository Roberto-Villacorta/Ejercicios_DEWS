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

    function d($id = null)
    {
        if ($id === null && isset($_GET['id'])) {
            $id = $_GET['id'];
        }
        $this->load->model('_Bean_model');
        $data = [];
        try {
            if ($id !== null) {
                $data['_bean'] = $this->_Bean_model->getById($id);
            } else {
                $data['_beans'] = $this->_Bean_model->r();
            }
            frame($this, '_bean/d', $data);
        } catch (Exception $e) {
            header('Location:' . base_url() . '_bean/error?mensaje=' . urlencode($e->getMessage()));
        }
    }

    function dPost()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : null;
        $this->load->model('_Bean_model');
        try {
            $this->_Bean_model->d($id);
            header('Location:' . base_url() . '_bean/r');
        } catch (Exception $e) {
            header('Location:' . base_url() . '_bean/error?mensaje=' . urlencode($e->getMessage()));
        }
    }

    function error()
    {
        $data['mensaje'] = isset($_GET['mensaje']) ? $_GET['mensaje'] : 'Ha ocurrido un error';
        frame($this, '_templates/error', $data);
    }
}
?>