<?php
class Persona_model extends CI_Model
{
    public function c($nombre, $idPais, $idsAficion = [])
    {
        $nombre = trim((string) $nombre);
        if ($nombre == '') {
            throw new Exception("El nombre de persona no puede estar vacío");
        }
        if ($idPais == null || $idPais === '') {
            throw new Exception("La persona debe vivir en un país");
        }
        $pais = R::load('pais', $idPais);
        if ($pais->id == 0) {
            throw new Exception("El país de id $idPais no existe");
        }

        $persona = R::dispense('persona');
        $persona->nombre = $nombre;
        $persona->pais = $pais;

        if (is_array($idsAficion)) {
            foreach (array_unique($idsAficion) as $idAficion) {
                $aficion = R::load('aficion', $idAficion);
                if ($aficion->id == 0) {
                    throw new Exception("La afición de id $idAficion no existe");
                }
                $persona->sharedAficionList[] = $aficion;
            }
        }

        R::store($persona);
    }

    public function r()
    {
        return R::findAll('persona');
    }

    public function d($id)
    {
        if ($id == null) {
            throw new Exception("El id de persona no puede ser nulo");
        }
        $persona = R::load('persona', $id);
        if ($persona->id == 0) {
            throw new Exception("La persona de id $id no existe");
        }
        R::trash($persona);
    }

    public function getById($id)
    {
        if ($id == null) {
            throw new Exception("El id de persona no puede ser nulo");
        }
        $persona = R::load('persona', $id);
        if ($persona->id == 0) {
            throw new Exception("La persona de id $id no existe");
        }
        return $persona;
    }

    public function u($id, $nombre, $idPais, $idsAficion = [])
    {
        $nombre = trim((string) $nombre);
        if ($nombre == '') {
            throw new Exception("El nombre de persona no puede estar vacío");
        }
        $persona = R::load('persona', $id);
        if ($persona->id == 0) {
            throw new Exception("El id de persona no existe");
        }
        if ($idPais == null || $idPais === '') {
            throw new Exception("La persona debe vivir en un país");
        }
        $pais = R::load('pais', $idPais);
        if ($pais->id == 0) {
            throw new Exception("El país de id $idPais no existe");
        }

        $persona->nombre = $nombre;
        $persona->pais = $pais;

        // Cargar la lista actual antes de vaciarla para que RedBean detecte las bajas
        $persona->sharedAficionList;
        $persona->sharedAficionList = [];

        if (is_array($idsAficion)) {
            foreach (array_unique($idsAficion) as $idAficion) {
                $aficion = R::load('aficion', $idAficion);
                if ($aficion->id == 0) {
                    throw new Exception("La afición de id $idAficion no existe");
                }
                $persona->sharedAficionList[] = $aficion;
            }
        }

        R::store($persona);
    }
}
?>
