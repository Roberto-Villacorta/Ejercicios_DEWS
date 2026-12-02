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
            prg($e->getMessage(), '_bean/c');
        }
    }

    function r()
    {
        $this->load->model('_Bean_model');
        $data['_beans'] = $this->_Bean_model->r();
        frame($this, '_bean/r', $data);
    }

    function dPost()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : null;
        $this->load->model('_Bean_model');
        try {
            $this->_Bean_model->d($id);
            header('Location:' . base_url() . '_bean/r');
        } catch (Exception $e) {
            prg($e->getMessage(), '_bean/r');
        }
    }
    function u()
    {
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        $this->load->model('_Bean_model');
        try {
            $data['bean'] = $this->_Bean_model->getById($id);
            frame($this, '_bean/u', $data);
        } catch (Exception $e) {
            prg($e->getMessage(), '_bean/r');
        }
    }

    function uPost()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : null;
        $nombre = isset($_POST['nombre']) ? $_POST['nombre'] : null;
        $this->load->model('_Bean_model');
        try {
            $this->_Bean_model->u($id, $nombre);
            header('Location:' . base_url() . '_bean/r');
        } catch (Exception $e) {
            prg($e->getMessage(), '_bean/u?id=' . $id);
        }
    }

}
?>