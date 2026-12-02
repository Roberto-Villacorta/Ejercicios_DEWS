<div class="container">
    <h1>Editar país</h1>
    <form action="<?= base_url() ?>pais/uPost" method="post">
        <label for="id-nombre">Nombre</label>
        <input type="hidden" name="id" value="<?= $pais->id ?>" />
        <input id="id-nombre" type="text" name="nombre" value="<?= $pais->nombre ?>" autofocus="autofocus"
            required="required" />
        <br />
        <input type="submit" />
    </form>
</div>