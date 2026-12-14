<div class="container">
    <h1>Crear un equipo</h1>
    <form action="<?= base_url() ?>equipo/cPost" method="post">
        <label for="id-nombre">Nombre</label>
        <input id="id-nombre" type="text" name="nombre" autofocus="autofocus" required="required" />
        <br />
        <input type="submit" />
    </form>
</div>