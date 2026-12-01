<?php
require __DIR__ . '/../layouts/cliente_topbar.php';

function escaparDetalleHistorial($valor)
{
    return htmlspecialchars((string)($valor ?? ''), ENT_QUOTES, 'UTF-8');
}

$estado = $reservacion['estado'];

$estados = [
    'PENDIENTE' => 'Pendiente',
    'CONFIRMADA' => 'Confirmada',
    'ENTREGADA' => 'Entregada',
    'CANCELADA' => 'Cancelada'
];

$estadoTexto = $estados[$estado] ?? ucfirst(strtolower($estado));

$fecha = !empty($reservacion['fecha_reserva'])
    ? date('d/m/Y H:i', strtotime($reservacion['fecha_reserva']))
    : 'No disponible';

$fechaLimite = !empty($reservacion['fecha_limite_retiro'])
    ? date('d/m/Y', strtotime($reservacion['fecha_limite_retiro']))
    : 'No especificada';
?>

<style>
    .detalle-container {
        max-width: 1050px;
        margin: 35px auto;
        padding: 0 20px;
    }

    .detalle-header {
        margin-bottom: 22px;
    }

    .detalle-header h1 {
        color: #263238;
        margin-bottom: 8px;
    }

    .detalle-header p {
        color: #68757c;
    }

    .detalle-card {
        background: white;
        border: 1px solid #e8e8e8;
        border-radius: 12px;
        padding: 22px;
        margin-bottom: 20px;
    }

    .detalle-datos {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 18px;
    }

    .detalle-datos small {
        display: block;
        color: #7b858b;
        margin-bottom: 6px;
    }

    .detalle-datos strong {
        color: #263238;
    }

    .tabla-detalle {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }

    .tabla-detalle th,
    .tabla-detalle td {
        padding: 13px 10px;
        border-bottom: 1px solid #eee;
        text-align: left;
    }

    .tabla-detalle th {
        background: #f6f8f7;
        color: #35443e;
    }

    .tabla-detalle td:last-child,
    .tabla-detalle th:last-child {
        text-align: right;
    }

    .total-detalle {
        text-align: right;
        font-size: 20px;
        font-weight: bold;
        margin-top: 20px;
        color: #263238;
    }

    .btn-volver {
        display: inline-block;
        background: #365f50;
        color: white;
        text-decoration: none;
        padding: 10px 16px;
        border-radius: 7px;
        font-weight: 600;
    }

    .observaciones-detalle {
        color: #56636a;
        white-space: pre-wrap;
        margin-top: 8px;
    }

    @media (max-width: 650px) {
        .detalle-container {
            padding: 0 12px;
        }

        .detalle-card {
            overflow-x: auto;
            padding: 15px;
        }

        .tabla-detalle {
            min-width: 550px;
        }
    }
</style>

<div class="detalle-container">

    <div class="detalle-header">
        <h1>
            Reservación #<?= escaparDetalleHistorial($reservacion['id_reserva']) ?>
        </h1>
        <p>Información y productos de tu reservación.</p>
    </div>

    <div class="detalle-card">

        <div class="detalle-datos">

            <div>
                <small>Cliente</small>
                <strong><?= escaparDetalleHistorial($reservacion['nombre_completo']) ?></strong>
            </div>

            <div>
                <small>Fecha de solicitud</small>
                <strong><?= escaparDetalleHistorial($fecha) ?></strong>
            </div>

            <div>
                <small>Fecha límite de retiro</small>
                <strong><?= escaparDetalleHistorial($fechaLimite) ?></strong>
            </div>

            <div>
                <small>Estado</small>
                <strong><?= escaparDetalleHistorial($estadoTexto) ?></strong>
            </div>

        </div>

        <?php if (!empty($reservacion['observaciones'])): ?>
            <hr>
            <strong>Observaciones</strong>
            <div class="observaciones-detalle">
                <?= escaparDetalleHistorial($reservacion['observaciones']) ?>
            </div>
        <?php endif; ?>

    </div>

    <div class="detalle-card">

        <h3>Productos reservados</h3>

        <?php if (empty($detalles)): ?>

            <p>No hay productos registrados en esta reservación.</p>

        <?php else: ?>

            <table class="tabla-detalle">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Producto</th>
                        <th>Precio</th>
                        <th>Cantidad</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($detalles as $detalle): ?>
                        <tr>
                            <td><?= escaparDetalleHistorial($detalle['codigo']) ?></td>

                            <td><?= escaparDetalleHistorial($detalle['nombre']) ?></td>

                            <td>
                                $<?= number_format((float)$detalle['precio_venta'], 2) ?>
                            </td>

                            <td><?= (int)$detalle['cantidad'] ?></td>

                            <td>
                                $<?= number_format((float)$detalle['subtotal'], 2) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="total-detalle">
                Total estimado: $<?= number_format((float)$total, 2) ?>
            </div>

        <?php endif; ?>

    </div>

    <a href="/el_papelito/public/cliente/historial" class="btn-volver">
        Volver al historial
    </a>

</div>

</main>
</div>
</body>
</html>