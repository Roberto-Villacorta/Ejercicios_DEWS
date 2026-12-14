<div class="container">
    <h1>Registrar resultado</h1>

    <form action="<?= base_url() . 'resultado/cPost' ?>" method="post">
        <div>
            <label for="idJornada">Jornada num.</label>
            <select name="idJornada" id="idJornada">
                <?php foreach ($jornadas as $jornada): ?>
                    <option value="<?= $jornada->id ?>">
                        <?= htmlspecialchars($jornada->numero, ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label for="idEquipo1">Equipo local</label>
            <select name="idEquipo1" id="idEquipo1">
                <?php foreach ($equipos as $equipo): ?>
                    <option value="<?= $equipo->id ?>">
                        <?= htmlspecialchars($equipo->nombre, ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="resultado1">Goles</label>
            <input type="text" name="resultado1" id="resultado1" />
        </div>

        <div>
            <label for="idEquipo2">Equipo visitante</label>
            <select name="idEquipo2" id="idEquipo2">
                <?php foreach ($equipos as $equipo): ?>
                    <option value="<?= $equipo->id ?>">
                        <?= htmlspecialchars($equipo->nombre, ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="resultado2">Goles</label>
            <input type="text" name="resultado2" id="resultado2" />
        </div>

        <div>
            <input type="submit" value="Enviar" />
        </div>
    </form>
</div>
