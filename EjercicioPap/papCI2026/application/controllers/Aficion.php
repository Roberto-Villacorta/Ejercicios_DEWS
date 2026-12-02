<?php
class Aficion extends CI_Controller
{
    function index()
    {
        $this->r();
    }

    function c()
    {
        frame($this, 'aficion/c');
    }

    function cPost()
    {
        $nombre = isset($_POST['nombre']) ? $_POST['nombre'] : null;
        $this->load->model('Aficion_model');
        try {
            $this->Aficion_model->c($nombre);
            header('Location:' . base_url() . 'aficion/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'aficion/c');
        }
    }

    function r()
    {
        $this->load->model('Aficion_model');
        $data['aficiones'] = $this->Aficion_model->r();
        frame($this, 'aficion/r', $data);
    }

    function dPost()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : null;
        $this->load->model('Aficion_model');
        try {
            $this->Aficion_model->d($id);
            header('Location:' . base_url() . 'aficion/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'aficion/r');
        }
    }

    function u()
    {
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        $this->load->model('Aficion_model');
        try {
            $data['aficion'] = $this->Aficion_model->getById($id);
            frame($this, 'aficion/u', $data);
        } catch (Exception $e) {
            prg($e->getMessage(), 'aficion/r');
        }
    }

    function uPost()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : null;
        $nombre = isset($_POST['nombre']) ? $_POST['nombre'] : null;
        $this->load->model('Aficion_model');
        try {
            $this->Aficion_model->u($id, $nombre);
            header('Location:' . base_url() . 'aficion/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'aficion/u?id=' . $id);
        }
    }
}
?>
