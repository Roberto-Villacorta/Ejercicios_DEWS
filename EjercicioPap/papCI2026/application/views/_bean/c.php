<div class="container">
    <h1>Crear _bean</h1>
    <form action="<?= base_url() ?>_bean/cPost" method="post">
        <label for="id-nombre">Nombre</label>
        <input id="id-nombre" type="text" name="nombre" autofocus="autofocus" required="required" />
        <br />
        <input type="submit" />
    </form>
</div>