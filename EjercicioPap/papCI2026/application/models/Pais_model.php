<?php
class Pais_model extends CI_Model
{
    public function c($nombre)
    {
        $nombre = trim((string) $nombre);
        if ($nombre == '') {
            throw new Exception("El nombre de pais no puede estar vacío");
        }
        if (R::findOne('pais', 'nombre=:nombre', [':nombre' => $nombre]) != null) {
            throw new Exception("El pais $nombre ya existe");
        }
        $pais = R::dispense('pais');
        $pais->nombre = $nombre;
        R::store($pais);
    }
    public function r()
    {
        return R::findAll('pais');
    }
    public function d($id)
    {
        if ($id == null) {
            throw new Exception("El id de pais no puede ser nulo");
        }
        $pais = R::load('pais', $id);
        if ($pais->id == 0) {
            throw new Exception("El pais de id $id no existe");
        }
        if (count($pais->ownPersonaList) > 0) {
            throw new Exception("No se puede borrar el país $pais->nombre porque tiene personas asociadas");
        }
        R::trash($pais);
    }
    public function getById($id)
    {
        if ($id == null) {
            throw new Exception("El id de pais no puede ser nulo");
        }
        $pais = R::load('pais', $id);
        if ($pais->id == 0) {
            throw new Exception("El pais de id $id no existe");
        }
        return $pais;
    }

    public function u($id, $nombre)
    {
        $nombre = trim((string) $nombre);
        if ($nombre == '') {
            throw new Exception("El nombre de pais no puede estar vacío");
        }
        $pais = R::load('pais', $id);
        if ($pais->id == 0) {
            throw new Exception("El id de pais no existe");
        }
        if (R::findOne('pais', 'nombre=:nombre AND id!=:id', [':nombre' => $nombre, ':id' => $id]) != null) {
            throw new Exception("El pais $nombre ya existe");
        }
        $pais->nombre = $nombre;
        R::store($pais);
    }
}
?>