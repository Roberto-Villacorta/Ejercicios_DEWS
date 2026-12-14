<div class="container">
    <h1>Listado de jornadas</h1>
    <table style="border-collapse: separate; border-spacing: 12px 4px;">
        <thead>
            <tr>
                <th>Número</th>
                <th>Fecha de inicio</th>
                <th>Fecha de finalización</th>
                <th>Resultados</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($jornadas as $jornada): ?>
                <tr>
                    <td><?= htmlspecialchars($jornada->numero, ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($jornada->fecha_inicio, ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($jornada->fecha_fin, ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <a href="<?= base_url() . 'resultado/r/' . $jornada->id ?>">Ver</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <a href="<?= base_url() . 'home' ?>">Volver</a>
</div>
