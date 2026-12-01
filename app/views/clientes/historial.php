
<?php
include __DIR__ . '/../layouts/cliente_topbar.php';

function escaparHistorial($valor)
{
    return htmlspecialchars((string)($valor ?? ''), ENT_QUOTES, 'UTF-8');
}

function formatoEstadoHistorial($estado)
{
    $estados = [
        'PENDIENTE' => 'Pendiente',
        'CONFIRMADA' => 'Confirmada',
        'ENTREGADA' => 'Entregada',
        'CANCELADA' => 'Cancelada'
    ];

    return $estados[$estado] ?? $estado;
}
?>

<section class="welcome-section">
    <h1>Mi historial de reservas 📜</h1>
    <p>Aquí puedes consultar las reservaciones que has realizado.</p>
</section>

<section class="dashboard-card">

    <?php if (empty($reservaciones)): ?>

        <div class="empty-state">
            <h2>Aún no tienes reservaciones</h2>
            <p>Cuando realices una reservación, aparecerá aquí.</p>
            <a href="/el_papelito/public/cliente/productos">
                Ver productos
            </a>
        </div>

    <?php else: ?>

        <div class="tabla-contenedor">
            <table class="tabla-cliente">
                <thead>
                    <tr>
                        <th>Reserva</th>
                        <th>Fecha</th>
                        <th>Productos</th>
                        <th>Unidades</th>
                        <th>Total estimado</th>
                        <th>Estado</th>
                        <th>Detalle</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($reservaciones as $reserva): ?>
                        <tr>
                            <td>
                                #<?= (int)$reserva['id_reserva'] ?>
                            </td>

                            <td>
                                <?= escaparHistorial(
                                    date('d/m/Y', strtotime($reserva['fecha_reserva']))
                                ) ?>
                            </td>

                            <td>
                                <?= (int)$reserva['cantidad_productos'] ?>
                            </td>

                            <td>
                                <?= (int)$reserva['unidades'] ?>
                            </td>

                            <td>
                                $<?= number_format((float)$reserva['total'], 2) ?>
                            </td>

                            <td>
                                <span class="estado">
                                    <?= escaparHistorial(
                                        formatoEstadoHistorial($reserva['estado'])
                                    ) ?>
                                </span>
                            </td>

                            <td>
                                <a href="/el_papelito/public/cliente/historial/detalle?id=<?= (int)$reserva['id_reserva'] ?>">
                                    Ver detalle
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    <?php endif; ?>

</section>

</main>
</div>
</body>
</html>
