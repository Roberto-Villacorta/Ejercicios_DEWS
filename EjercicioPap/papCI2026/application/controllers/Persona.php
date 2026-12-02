<?php
class Persona extends CI_Controller
{
    function index()
    {
        $this->r();
    }

    function c()
    {
        $this->load->model('Pais_model');
        $this->load->model('Aficion_model');
        $data['paiss'] = $this->Pais_model->r();
        $data['aficiones'] = $this->Aficion_model->r();
        frame($this, 'persona/c', $data);
    }

    function cPost()
    {
        $nombre = isset($_POST['nombre']) ? $_POST['nombre'] : null;
        $idPais = isset($_POST['idPais']) ? $_POST['idPais'] : null;
        $idsAficion = isset($_POST['idsAficion']) ? $_POST['idsAficion'] : [];
        $this->load->model('Persona_model');
        try {
            $this->Persona_model->c($nombre, $idPais, $idsAficion);
            header('Location:' . base_url() . 'persona/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'persona/c');
        }
    }

    function r()
    {
        $this->load->model('Persona_model');
        $data['personas'] = $this->Persona_model->r();
        frame($this, 'persona/r', $data);
    }

    function dPost()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : null;
        $this->load->model('Persona_model');
        try {
            $this->Persona_model->d($id);
            header('Location:' . base_url() . 'persona/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'persona/r');
        }
    }

    function u()
    {
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        $this->load->model('Persona_model');
        $this->load->model('Pais_model');
        $this->load->model('Aficion_model');
        try {
            $data['persona'] = $this->Persona_model->getById($id);
            $data['paiss'] = $this->Pais_model->r();
            $data['aficiones'] = $this->Aficion_model->r();
            frame($this, 'persona/u', $data);
        } catch (Exception $e) {
            prg($e->getMessage(), 'persona/r');
        }
    }

    function uPost()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : null;
        $nombre = isset($_POST['nombre']) ? $_POST['nombre'] : null;
        $idPais = isset($_POST['idPais']) ? $_POST['idPais'] : null;
        $idsAficion = isset($_POST['idsAficion']) ? $_POST['idsAficion'] : [];
        $this->load->model('Persona_model');
        try {
            $this->Persona_model->u($id, $nombre, $idPais, $idsAficion);
            header('Location:' . base_url() . 'persona/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'persona/u?id=' . $id);
        }
    }
}
?>
