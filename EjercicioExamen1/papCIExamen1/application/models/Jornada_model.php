<?php
class Jornada_model extends CI_Model
{
    private function normalizarFecha($fecha, $etiqueta)
    {
        $fecha = trim((string) $fecha);
        if ($fecha === '') {
            throw new Exception("La $etiqueta no puede estar vacía");
        }
        foreach (['Y-m-d', 'd/m/Y'] as $formato) {
            $dt = DateTime::createFromFormat('!' . $formato, $fecha);
            if ($dt && $dt->format($formato) === $fecha) {
                return $dt->format('Y-m-d');
            }
        }
        throw new Exception("La $etiqueta no tiene un formato válido");
    }

    public function c($numero, $fechaInicio, $fechaFin)
    {
        $numero = trim((string) $numero);
        if ($numero === '') {
            throw new Exception("El número de jornada no puede estar vacío");
        }
        if (!ctype_digit($numero) || (int) $numero <= 0) {
            throw new Exception("El número de jornada debe ser un número entero positivo");
        }
        if (R::findOne('jornada', 'numero = :numero', [':numero' => (int) $numero]) != null) {
            throw new Exception("La jornada número $numero ya existe");
        }

        $fechaInicioNorm = $this->normalizarFecha($fechaInicio, 'fecha de inicio');
        $fechaFinNorm = $this->normalizarFecha($fechaFin, 'fecha de finalización');

        if ($fechaFinNorm < $fechaInicioNorm) {
            throw new Exception("La fecha de finalización no puede ser anterior a la fecha de inicio");
        }

        $jornada = R::dispense('jornada');
        $jornada->numero = (int) $numero;
        $jornada->fecha_inicio = $fechaInicioNorm;
        $jornada->fecha_fin = $fechaFinNorm;
        R::store($jornada);
    }

    public function r()
    {
        return R::findAll('jornada', 'ORDER BY numero ASC');
    }

    public function getById($id)
    {
        $id = trim((string) $id);
        if ($id === '' || !ctype_digit($id)) {
            throw new Exception("El id de jornada no es válido");
        }
        $jornada = R::load('jornada', (int) $id);
        if ($jornada->id == 0) {
            throw new Exception("La jornada de id $id no existe");
        }
        return $jornada;
    }
}
?>
