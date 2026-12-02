<?php
class Aficion_model extends CI_Model
{
    public function c($nombre)
    {
        $nombre = trim((string) $nombre);
        if ($nombre == '') {
            throw new Exception("El nombre de afición no puede estar vacío");
        }
        if (R::findOne('aficion', 'nombre=:nombre', [':nombre' => $nombre]) != null) {
            throw new Exception("La afición $nombre ya existe");
        }
        $aficion = R::dispense('aficion');
        $aficion->nombre = $nombre;
        R::store($aficion);
    }

    public function r()
    {
        return R::findAll('aficion');
    }

    public function d($id)
    {
        if ($id == null) {
            throw new Exception("El id de afición no puede ser nulo");
        }
        $aficion = R::load('aficion', $id);
        if ($aficion->id == 0) {
            throw new Exception("La afición de id $id no existe");
        }
        R::trash($aficion);
    }

    public function getById($id)
    {
        if ($id == null) {
            throw new Exception("El id de afición no puede ser nulo");
        }
        $aficion = R::load('aficion', $id);
        if ($aficion->id == 0) {
            throw new Exception("La afición de id $id no existe");
        }
        return $aficion;
    }

    public function u($id, $nombre)
    {
        $nombre = trim((string) $nombre);
        if ($nombre == '') {
            throw new Exception("El nombre de afición no puede estar vacío");
        }
        $aficion = R::load('aficion', $id);
        if ($aficion->id == 0) {
            throw new Exception("El id de afición no existe");
        }
        if (R::findOne('aficion', 'nombre=:nombre AND id!=:id', [':nombre' => $nombre, ':id' => $id]) != null) {
            throw new Exception("La afición $nombre ya existe");
        }
        $aficion->nombre = $nombre;
        R::store($aficion);
    }
}
?>
