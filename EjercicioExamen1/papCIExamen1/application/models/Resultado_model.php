<?php
class Resultado_model extends CI_Model
{
    public function c($idJornada, $idEquipo1, $idEquipo2, $resultado1, $resultado2)
    {
        $idJornada = trim((string) $idJornada);
        if ($idJornada === '' || !ctype_digit($idJornada)) {
            throw new Exception("Debes seleccionar una jornada válida");
        }

        $idEquipo1 = trim((string) $idEquipo1);
        if ($idEquipo1 === '' || !ctype_digit($idEquipo1)) {
            throw new Exception("Debes seleccionar el equipo local");
        }

        $idEquipo2 = trim((string) $idEquipo2);
        if ($idEquipo2 === '' || !ctype_digit($idEquipo2)) {
            throw new Exception("Debes seleccionar el equipo visitante");
        }

        $resultado1 = trim((string) $resultado1);
        if ($resultado1 === '') {
            throw new Exception("Debes introducir los goles del equipo local");
        }

        $resultado2 = trim((string) $resultado2);
        if ($resultado2 === '') {
            throw new Exception("Debes introducir los goles del equipo visitante");
        }

        if (!ctype_digit($resultado1) || !ctype_digit($resultado2)) {
            throw new Exception("Los goles deben ser números enteros no negativos");
        }

        $jornada = R::load('jornada', (int) $idJornada);
        if ($jornada->id == 0) {
            throw new Exception("La jornada de id $idJornada no existe");
        }

        $equipo1 = R::load('equipo', (int) $idEquipo1);
        if ($equipo1->id == 0) {
            throw new Exception("El equipo de id $idEquipo1 no existe");
        }

        $equipo2 = R::load('equipo', (int) $idEquipo2);
        if ($equipo2->id == 0) {
            throw new Exception("El equipo de id $idEquipo2 no existe");
        }

        $resultado = R::dispense('resultado');
        $resultado->jornada = $jornada;
        $resultado->equipo1 = $equipo1;
        $resultado->equipo2 = $equipo2;
        $resultado->resultado1 = (int) $resultado1;
        $resultado->resultado2 = (int) $resultado2;

        R::store($resultado);
    }

    public function rPorJornada($idJornada)
    {
        $idJornada = trim((string) $idJornada);
        if ($idJornada === '' || !ctype_digit($idJornada)) {
            throw new Exception("El id de jornada no es válido");
        }
        return R::find('resultado', 'jornada_id = :idJornada ORDER BY id ASC', [':idJornada' => (int) $idJornada]);
    }
}
?>
