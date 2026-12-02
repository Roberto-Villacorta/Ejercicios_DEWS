<div class="container">
    <h1>Editar afición</h1>
    <form action="<?= base_url() ?>aficion/uPost" method="post">
        <label for="id-nombre">Nombre</label>
        <input type="hidden" name="id" value="<?= $aficion->id ?>" />
        <input id="id-nombre" type="text" name="nombre"
            value="<?= htmlspecialchars($aficion->nombre, ENT_QUOTES, 'UTF-8') ?>" autofocus="autofocus"
            required="required" />
        <br />
        <input type="submit" />
    </form>
</div>
