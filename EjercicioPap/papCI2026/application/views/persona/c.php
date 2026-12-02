<div class="container">
    <h1>Crear persona</h1>
    <?php if (empty($paiss)): ?>
        <div class="alert alert-warning">
            No hay países registrados. <a href="<?= base_url() ?>pais/c">Crea un país primero</a> para poder asignar dónde vive la persona.
        </div>
    <?php else: ?>
        <form action="<?= base_url() ?>persona/cPost" method="post">
            <div class="mb-3">
                <label for="id-nombre" class="form-label">Nombre</label>
                <input id="id-nombre" class="form-control" type="text" name="nombre" autofocus="autofocus" required="required" />
            </div>

            <div class="mb-3">
                <label for="id-pais" class="form-label">País donde vive</label>
                <select id="id-pais" class="form-select" name="idPais" required="required">
                    <option value="">-- Selecciona un país --</option>
                    <?php foreach ($paiss as $pais): ?>
                        <option value="<?= $pais->id ?>">
                            <?= htmlspecialchars($pais->nombre, ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <fieldset class="mb-3">
                <legend class="col-form-label">Aficiones (0 a N)</legend>
                <?php if (empty($aficiones)): ?>
                    <p class="text-muted">No hay aficiones registradas todavía.</p>
                <?php else: ?>
                    <?php foreach ($aficiones as $aficion): ?>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="idsAficion[]"
                                value="<?= $aficion->id ?>" id="id-aficion-<?= $aficion->id ?>" />
                            <label class="form-check-label" for="id-aficion-<?= $aficion->id ?>">
                                <?= htmlspecialchars($aficion->nombre, ENT_QUOTES, 'UTF-8') ?>
                            </label>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </fieldset>

            <input type="submit" class="btn btn-primary" value="Guardar" />
        </form>
    <?php endif; ?>
</div>
