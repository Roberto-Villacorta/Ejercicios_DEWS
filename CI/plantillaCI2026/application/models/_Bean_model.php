<?php
class _Bean_model extends CI_Model
{
    public function c($nombre)
    {
        if (trim($nombre) == "") {
            throw new Exception("El nombre no puede estar vacio");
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

    public function getById($id)
    {
        $id = trim((string)$id);
        if ($id === "" || !ctype_digit($id)) {
            throw new Exception("El id no es válido");
        }
        $_bean = R::load('bean', (int)$id);
        if ($_bean->id == 0) {
            throw new Exception("El _bean con id $id no existe");
        }
        return $_bean;
    }

    public function d($id)
    {
        $_bean = $this->getById($id);
        R::trash($_bean);
    }
}
?>