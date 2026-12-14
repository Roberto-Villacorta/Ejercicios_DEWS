<div class="container">
    <button onclick="window.location.href='<?= base_url() . 'equipo/c' ?>'" autofocus="autofocus">
        Crear
    </button>
    <h1>Lista de equipos</h1>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Nombre del equipo</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($equipos as $equipo): ?>
                <tr>
                    <td><?= htmlspecialchars($equipo->nombre, ENT_QUOTES, 'UTF-8') ?></td>   
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>