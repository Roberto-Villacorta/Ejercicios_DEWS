<?php
class Resultado extends CI_Controller
{
    public function index()
    {
        $this->c();
    }

    public function c()
    {
        $this->load->model('Equipo_model');
        $this->load->model('Jornada_model');

        $data['equipos'] = $this->Equipo_model->r();
        $data['jornadas'] = $this->Jornada_model->r();

        frame($this, 'resultado/c', $data);
    }

    public function cPost()
    {
        $idJornada = isset($_POST['idJornada']) ? $_POST['idJornada'] : null;
        $idEquipo1 = isset($_POST['idEquipo1']) ? $_POST['idEquipo1'] : null;
        $idEquipo2 = isset($_POST['idEquipo2']) ? $_POST['idEquipo2'] : null;
        $resultado1 = isset($_POST['resultado1']) ? $_POST['resultado1'] : null;
        $resultado2 = isset($_POST['resultado2']) ? $_POST['resultado2'] : null;

        try {
            $this->load->model('Resultado_model');

            $this->Resultado_model->c(
                $idJornada,
                $idEquipo1,
                $idEquipo2,
                $resultado1,
                $resultado2
            );

            header('Location:' . base_url() . 'resultado/r/' . $idJornada);
        } catch (Exception $e) {
            prg($e->getMessage(), 'resultado/c', 'danger');
        }
    }

    public function r($idJornada = null)
    {
        if ($idJornada === null && isset($_GET['id'])) {
            $idJornada = $_GET['id'];
        } elseif ($idJornada === null && isset($_GET['idJornada'])) {
            $idJornada = $_GET['idJornada'];
        }

        $this->load->model('Jornada_model');
        $this->load->model('Resultado_model');

        try {
            $data['jornada'] = $this->Jornada_model->getById($idJornada);
            $data['resultados'] = $this->Resultado_model->rPorJornada($idJornada);
            frame($this, 'resultado/r', $data);
        } catch (Exception $e) {
            prg($e->getMessage(), 'jornada/r', 'danger');
        }
    }
}
?>
