<div class="container">
    <button onclick="window.location.href='<?= base_url() . '_bean/c' ?>'">
        Crear
    </button>
    <h1>Lista de _bean</h1>
    <table class="table table-striped">
        <thead>
            <th>Nombre</th>
            <th>Editar</th>
            <th>Borrar</th>
        </thead>
        <tbody>
            <?php foreach ($_beans as $_bean): ?>
                <tr>
                    <td><?= $_bean->nombre ?></td>
                    <td>
                        <form id="idFormEditar" action="<?= base_url() ?>_bean/u" method="get">
                            <input type="hidden" name="id" value="<?= $_bean->id ?>" />
                            <button onclick="document.getElementById('idFormEditar').submit()">
                                <img src="<?= base_url() ?>assets/img/icons/edit.png" height="20" width="20" />
                            </button>
                        </form>
                    </td>
                    <td>
                        <form id="idFormBorrar" action="<?= base_url() ?>_bean/dPost" method="post">
                            <input type="hidden" name="id" value="<?= $_bean->id ?>" />
                            <button onclick="document.getElementById('idFormBorrar').submit()">
                                <img src="<?= base_url() ?>assets/img/icons/trash.png" height="20" width="20" />
                            </button>
                        </form>

                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>