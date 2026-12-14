<div class="container">
    <h1>Borrar _bean</h1>
    <?php if (isset($_bean)): ?>
        <p>¿Estás seguro de que quieres borrar el _bean <strong><?= htmlspecialchars($_bean->nombre) ?></strong>?</p>
        <form action="<?= base_url() ?>_bean/dPost" method="post">
            <input type="hidden" name="id" value="<?= $_bean->id ?>" />
            <input type="submit" value="Borrar" class="btn btn-danger" />
            <a href="<?= base_url() ?>_bean/r" class="btn btn-secondary">Cancelar</a>
        </form>
    <?php elseif (!empty($_beans)): ?>
        <form action="<?= base_url() ?>_bean/dPost" method="post">
            <div class="mb-3">
                <label for="id-bean" class="form-label">Selecciona el _bean a borrar</label>
                <select id="id-bean" name="id" class="form-select">
                    <?php foreach ($_beans as $_beanItem): ?>
                        <option value="<?= $_beanItem->id ?>"><?= htmlspecialchars($_beanItem->nombre) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <input type="submit" value="Borrar" class="btn btn-danger" />
            <a href="<?= base_url() ?>_bean/r" class="btn btn-secondary">Cancelar</a>
        </form>
    <?php else: ?>
        <p>No hay _beans para borrar.</p>
        <a href="<?= base_url() ?>_bean/r" class="btn btn-secondary">Volver</a>
    <?php endif; ?>
</div>
