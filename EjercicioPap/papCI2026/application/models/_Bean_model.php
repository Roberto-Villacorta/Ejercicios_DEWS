<?php
class _Bean_model extends CI_Model
{
    public function c($nombre)
    {
        if ($nombre == '') {
            throw new Exception("El nombre de _bean no puede estar vacío");
        }
        if (R::findOne('bean', 'nombre=:nombre', [':nombre' => $nombre]) != null) {
            throw new Exception("El _bean $nombre ya existe");
        }
        $_bean = R::dispense('bean');
        $_bean->nombre = $nombre;
        R::store($_bean);


    }
    public function r()
    {
        return R::findAll('bean');
    }
    public function d($id)
    {
        if ($id == null) {
            throw new Exception("El id de _bean no puede ser nulo");
        }
        if (R::findOne('bean', 'id=:id', [':id' => $id]) == null) {
            throw new Exception("El _bean de id $id no existe");
        }
        R::trash('bean', $id);
    }
    public function getById($id)
    {
        if ($id == null) {
            throw new Exception("El id de _bean no puede ser nulo");
        }
        if (R::findOne('bean', 'id=:id', [':id' => $id]) == null) {
            throw new Exception("El _bean de id $id no existe");
        }
        return R::load('bean', $id);
    }

    public function u($id, $nombre)
    {
        if ($nombre == '') {
            throw new Exception("El nombre de _bean no puede estar vacío");
        }
        $_bean = R::load('bean', $id);
        if ($_bean->id == 0) {
            throw new Exception("El id de _bean no existe");
        }
        if (R::findOne('bean', 'nombre=:nombre', [':nombre' => $nombre]) != null) {
            throw new Exception("El _bean $nombre ya existe");
        }
        $_bean->nombre = $nombre;
        R::store($_bean);
    }
}
?>