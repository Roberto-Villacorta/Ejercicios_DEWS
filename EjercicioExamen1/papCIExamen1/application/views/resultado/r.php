<div class="container">
    <h1>Jornada número <?= htmlspecialchars($jornada->numero, ENT_QUOTES, 'UTF-8') ?></h1>

    <table border="1" style="border-collapse: separate; border-spacing: 2px; border: 1px solid #808080;">
        <thead>
            <tr>
                <th style="border: 1px solid #808080; padding: 2px 6px; text-align: center;">Equipos</th>
                <th style="border: 1px solid #808080; padding: 2px 6px; text-align: center;">Resultado</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($resultados as $resultado): ?>
                <?php
                $equipoLocal = $resultado->fetchAs('equipo')->equipo1;
                $equipoVisitante = $resultado->fetchAs('equipo')->equipo2;
                ?>
                <tr>
                    <td style="border: 1px solid #808080; padding: 2px 6px;">
                        <?= htmlspecialchars($equipoLocal->nombre, ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars($equipoVisitante->nombre, ENT_QUOTES, 'UTF-8') ?>
                    </td>
                    <td style="border: 1px solid #808080; padding: 2px 6px;">
                        <?= htmlspecialchars($resultado->resultado1, ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars($resultado->resultado2, ENT_QUOTES, 'UTF-8') ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <a href="<?= base_url() . 'jornada/r' ?>">Volver</a>
</div>
