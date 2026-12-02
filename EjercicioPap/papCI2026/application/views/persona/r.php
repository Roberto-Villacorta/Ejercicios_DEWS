<div class="container">
    <button onclick="window.location.href='<?= base_url() . 'persona/c' ?>'" autofocus="autofocus">
        Crear
    </button>
    <h1>Lista de personas</h1>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>País</th>
                <th>Aficiones</th>
                <th>Editar</th>
                <th>Borrar</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($personas as $persona): ?>
                <tr>
                    <td><?= htmlspecialchars($persona->nombre, ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <?= ($persona->pais && $persona->pais->id != 0)
                            ? htmlspecialchars($persona->pais->nombre, ENT_QUOTES, 'UTF-8')
                            : '<span class="text-muted">Sin país</span>' ?>
                    </td>
                    <td>
                        <?php
                        $aficiones = $persona->sharedAficionList;
                        if (empty($aficiones)) {
                            echo '<span class="text-muted">Ninguna</span>';
                        } else {
                            $nombres = array_map(function ($a) {
                                return htmlspecialchars($a->nombre, ENT_QUOTES, 'UTF-8');
                            }, $aficiones);
                            echo implode(', ', $nombres);
                        }
                        ?>
                    </td>
                    <td>
                        <form action="<?= base_url() ?>persona/u" method="get">
                            <input type="hidden" name="id" value="<?= $persona->id ?>" />
                            <button type="submit">
                                <img src="<?= base_url() ?>assets/img/icons/edit.png" height="20" width="20" alt="Editar" />
                            </button>
                        </form>
                    </td>
                    <td>
                        <form action="<?= base_url() ?>persona/dPost" method="post">
                            <input type="hidden" name="id" value="<?= $persona->id ?>" />
                            <button type="submit">
                                <img src="<?= base_url() ?>assets/img/icons/trash.png" height="20" width="20" alt="Borrar" />
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
