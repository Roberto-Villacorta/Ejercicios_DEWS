<div class="container">
    <h1>Nueva jornada</h1>
    <form action="<?= base_url() ?>jornada/cPost" method="post">
        <div>
            <label for="numero">Número</label>
            <input id="numero" type="text" name="numero" autofocus="autofocus" />
        </div>
        <div>
            <label for="fecha_inicio">Fecha de inicio</label>
            <input id="fecha_inicio" type="date" name="fecha_inicio" />
        </div>
        <div>
            <label for="fecha_fin">Fecha de finalización</label>
            <input id="fecha_fin" type="date" name="fecha_fin" />
        </div>
        <div>
            <input type="submit" value="Enviar" />
        </div>
    </form>
</div>
