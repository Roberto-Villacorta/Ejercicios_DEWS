<div class="container">
    <button onclick="window.location.href='<?= base_url() . '_bean/c' ?>'">
        Crear
    </button>
    <h1>Lista de _bean</h1>
    <table class="table table-striped">
        <thead>
            <th>Nombre</th>
        </thead>
        <tbody>
            <?php foreach ($_beans as $_bean): ?>
                <tr>
                    <th><?= $_bean->nombre ?></th>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>