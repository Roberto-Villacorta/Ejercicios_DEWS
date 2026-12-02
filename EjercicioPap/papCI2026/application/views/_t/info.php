<div class="container">
	<h2 class="alert alert-<?= $severity ?>">
		<?= $msg ?>
	</h2>

	<button onclick="window.location.href='<?= base_url() . $uri ?>'" autofocus="autofocus">Volver</button>
</div>