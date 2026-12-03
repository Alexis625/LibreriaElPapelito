<?php
require __DIR__ . '/../layouts/cliente_topbar.php';
?>

<div style="max-width:800px;margin:50px auto;padding:25px;text-align:center;">
    <h2>No se pudo encontrar la reservación</h2>

    <p>
        <?= htmlspecialchars($mensajeError ?? 'No tienes acceso a esta reservación.', ENT_QUOTES, 'UTF-8') ?>
    </p>

    <a href="/el_papelito/public/cliente/historial"
       style="display:inline-block;padding:10px 16px;background:#365f50;color:white;text-decoration:none;border-radius:7px;">
        Volver al historial
    </a>
</div>

</main>
</div>
</body>
</html>