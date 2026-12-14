<?php
class Equipo extends CI_Controller
{
    function index()
    {
        $this->r();
    }

    function c()
    {
        frame($this, 'equipo/c');
    }

    function cPost()
    {
        $nombre = isset($_POST['nombre']) ? $_POST['nombre'] : null;
        $this->load->model('Equipo_model');
        try {
            $this->Equipo_model->c($nombre);
            header('Location:' . base_url() . 'equipo/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'equipo/c');
        }
    }

    function r()
    {
        $this->load->model('Equipo_model');
        $data['equipos'] = $this->Equipo_model->r();
        frame($this, 'equipo/r', $data);
    }

}
?>