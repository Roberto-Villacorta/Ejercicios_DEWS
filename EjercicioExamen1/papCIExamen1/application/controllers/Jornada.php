<?php
class Jornada extends CI_Controller
{
    public function index()
    {
        $this->r();
    }

    public function c()
    {
        frame($this, 'jornada/c');
    }

    public function cPost()
    {
        $numero = isset($_POST['numero']) ? $_POST['numero'] : null;
        $fechaInicio = isset($_POST['fecha_inicio']) ? $_POST['fecha_inicio'] : null;
        $fechaFin = isset($_POST['fecha_fin']) ? $_POST['fecha_fin'] : null;

        $this->load->model('Jornada_model');
        try {
            $this->Jornada_model->c($numero, $fechaInicio, $fechaFin);
            header('Location:' . base_url() . 'jornada/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'jornada/c', 'danger');
        }
    }

    public function r()
    {
        $this->load->model('Jornada_model');
        $data['jornadas'] = $this->Jornada_model->r();
        frame($this, 'jornada/r', $data);
    }
}
?>
