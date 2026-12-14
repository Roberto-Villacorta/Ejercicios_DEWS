<?php
class Equipo_model extends CI_Model
{
    public function c($nombre)
    {
        $nombre = trim((string) $nombre);
        if ($nombre == '') {
            throw new Exception("El nombre de equipo no puede estar vacío");
        }
        if (R::findOne('equipo', 'nombre=:nombre', [':nombre' => $nombre]) != null) {
            throw new Exception("El equipo $nombre ya existe");
        }
        $equipo = R::dispense('equipo');
        $equipo->nombre = $nombre;
        R::store($equipo);
    }
    public function r()
    {
        return R::findAll('equipo');
    }
    public function d($id)
    {
        if ($id == null) {
            throw new Exception("El id de equipo no puede ser nulo");
        }
        $equipo = R::load('equipo', $id);
        if ($equipo->id == 0) {
            throw new Exception("El equipo de id $id no existe");
        }
        if (count($equipo->ownPersonaList) > 0) {
            throw new Exception("No se puede borrar el país $equipo->nombre porque tiene personas asociadas");
        }
        R::trash($equipo);
    }
    public function getById($id)
    {
        if ($id == null) {
            throw new Exception("El id de equipo no puede ser nulo");
        }
        $equipo = R::load('equipo', $id);
        if ($equipo->id == 0) {
            throw new Exception("El equipo de id $id no existe");
        }
        return $equipo;
    }

    public function u($id, $nombre)
    {
        $nombre = trim((string) $nombre);
        if ($nombre == '') {
            throw new Exception("El nombre de equipo no puede estar vacío");
        }
        $equipo = R::load('equipo', $id);
        if ($equipo->id == 0) {
            throw new Exception("El id de equipo no existe");
        }
        if (R::findOne('equipo', 'nombre=:nombre AND id!=:id', [':nombre' => $nombre, ':id' => $id]) != null) {
            throw new Exception("El equipo $nombre ya existe");
        }
        $equipo->nombre = $nombre;
        R::store($equipo);
    }
}
?>