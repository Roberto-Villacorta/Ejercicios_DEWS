<div class="container">
    <h1>Editar _bean</h1>
    <form action="<?= base_url() ?>_bean/uPost" method="post">
        <label for="id-nombre">Nombre</label>
        <input type="hidden" name="id" value="<?= $bean->id ?>" />
        <input id="id-nombre" type="text" name="nombre" value="<?= $bean->nombre ?>" autofocus="autofocus"
            required="required" />
        <br />
        <input type="submit" />
    </form>
</div>