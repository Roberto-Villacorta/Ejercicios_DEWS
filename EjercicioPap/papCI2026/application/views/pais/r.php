<div class="container">
    <button onclick="window.location.href='<?= base_url() . 'pais/c' ?>'" autofocus="autofocus">
        Crear
    </button>
    <h1>Lista de países</h1>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Personas</th>
                <th>Editar</th>
                <th>Borrar</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($paiss as $pais): ?>
                <tr>
                    <td><?= htmlspecialchars($pais->nombre, ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <?php
                        $personas = $pais->ownPersonaList;
                        if (empty($personas)) {
                            echo '<span class="text-muted">Ninguna</span>';
                        } else {
                            $nombres = array_map(function ($p) {
                                return htmlspecialchars($p->nombre, ENT_QUOTES, 'UTF-8');
                            }, $personas);
                            echo implode(', ', $nombres);
                        }
                        ?>
                    </td>
                    <td>
                        <form action="<?= base_url() ?>pais/u" method="get">
                            <input type="hidden" name="id" value="<?= $pais->id ?>" />
                            <button type="submit">
                                <img src="<?= base_url() ?>assets/img/icons/edit.png" height="20" width="20" alt="Editar" />
                            </button>
                        </form>
                    </td>
                    <td>
                        <form action="<?= base_url() ?>pais/dPost" method="post">
                            <input type="hidden" name="id" value="<?= $pais->id ?>" />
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