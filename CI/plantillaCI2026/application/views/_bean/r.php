<div class="container">
    <button onclick="window.location.href='<?= base_url() . '_bean/c' ?>'">
        Crear
    </button>
    <button onclick="window.location.href='<?= base_url() . '_bean/d' ?>'">
        Borrar
    </button>
    <h1>Lista de _bean</h1>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($_beans as $_bean): ?>
                <tr>
                    <td><?= htmlspecialchars($_bean->nombre) ?></td>
                    <td>
                        <a href="<?= base_url() . '_bean/d/' . $_bean->id ?>" title="Borrar">
                            <img src="<?= base_url() ?>assets/img/icons/trash.png" alt="Borrar" style="width:20px;">
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>