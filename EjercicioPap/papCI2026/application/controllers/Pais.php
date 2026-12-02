<?php
class Pais extends CI_Controller
{
    function index()
    {
        $this->r();
    }

    function c()
    {
        frame($this, 'pais/c');
    }

    function cPost()
    {
        $nombre = isset($_POST['nombre']) ? $_POST['nombre'] : null;
        $this->load->model('Pais_model');
        try {
            $this->Pais_model->c($nombre);
            header('Location:' . base_url() . 'pais/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'pais/c');
        }
    }

    function r()
    {
        $this->load->model('Pais_model');
        $data['paiss'] = $this->Pais_model->r();
        frame($this, 'pais/r', $data);
    }

    function dPost()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : null;
        $this->load->model('Pais_model');
        try {
            $this->Pais_model->d($id);
            header('Location:' . base_url() . 'pais/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'pais/r');
        }
    }
    function u()
    {
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        $this->load->model('Pais_model');
        try {
            $data['pais'] = $this->Pais_model->getById($id);
            frame($this, 'pais/u', $data);
        } catch (Exception $e) {
            prg($e->getMessage(), 'pais/r');
        }
    }

    function uPost()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : null;
        $nombre = isset($_POST['nombre']) ? $_POST['nombre'] : null;
        $this->load->model('Pais_model');
        try {
            $this->Pais_model->u($id, $nombre);
            header('Location:' . base_url() . 'pais/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'pais/u?id=' . $id);
        }
    }

}
?>