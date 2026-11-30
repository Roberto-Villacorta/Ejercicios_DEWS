<?php
class _Bean_model extends CI_Model
{
    public function c($nombre)
    {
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
}
?>