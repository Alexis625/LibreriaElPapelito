<?php

require_once __DIR__ . '/../app/controllers/HomeController.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/DashboardController.php';
require_once __DIR__ . '/../app/controllers/ProductoController.php';
require_once __DIR__ . '/../app/models/Producto.php';
require_once __DIR__ . '/../app/controllers/ProveedorController.php';
require_once __DIR__ . '/../app/controllers/CompraController.php';
require_once __DIR__ . '/../app/controllers/ClienteController.php';
require_once __DIR__ . '/../app/controllers/CuentaClienteController.php';
require_once __DIR__ . '/../app/controllers/ReporteController.php';
require_once __DIR__ . '/../app/controllers/VentaController.php';
require_once __DIR__ . '/../app/controllers/ReservacionController.php';
require_once __DIR__ . '/../app/controllers/MovimientoInventarioController.php';
require_once __DIR__ . '/../app/controllers/UsuarioController.php';
require_once __DIR__ . '/../app/controllers/ReservacionClienteController.php';

// Obtener la ruta solicitada
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$base = '/el_papelito/public';

$ruta = substr($uri, strlen($base));

$ruta = $ruta === '' ? '/' : $ruta;

// Crear el controlador de autenticación
$authController = new AuthController($conexion);

switch ($ruta) {

    case '/':
        $controller = new HomeController();
        $controller->index();
        break;

    case '/login':
        $authController->login();
        break;

    case '/logout':
        session_unset();
        session_destroy();

        header('Location: /el_papelito/public/login');
        exit;

    case '/dashboard':

        if (!isset($_SESSION['usuario'])) {
            header('Location: /el_papelito/public/login');
            exit;
        }

        $dashboardController = new DashboardController($conexion);
        $dashboardController->index();

        break;

    case '/productos':

        if (!isset($_SESSION['usuario'])) {
            header('Location: /el_papelito/public/login');
            exit;
        }

        $productoController = new ProductoController($conexion);
        $productoController->index();

        break;

    case '/categorias/listar':

        if (!isset($_SESSION['usuario'])) {
            header('Location: /el_papelito/public/login');
            exit;
        }

        $categoriaController = new CategoriaController($conexion);

        header('Content-Type: application/json; charset=utf-8');

        echo json_encode(
            $categoriaController->index(),
            JSON_UNESCAPED_UNICODE
        );

        break;

    case '/categorias/crear':

        if (!isset($_SESSION['usuario'])) {
            http_response_code(401);
            exit;
        }

        header('Content-Type: application/json; charset=utf-8');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode([
                'exito' => false,
                'mensaje' => 'Método no permitido.'
            ]);
            exit;
        }

        $categoriaController = new CategoriaController($conexion);

        $resultado = $categoriaController->guardar();

        echo json_encode([
            'exito' => $resultado,
            'mensaje' => $resultado
                ? 'Categoría registrada correctamente.'
                : 'No se pudo registrar la categoría.'
        ], JSON_UNESCAPED_UNICODE);

        break;

    case '/categorias/eliminar':

        if (!isset($_SESSION['usuario'])) {
            http_response_code(401);
            exit;
        }

        header('Content-Type: application/json; charset=utf-8');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode([
                'exito' => false,
                'mensaje' => 'Método no permitido.'
            ]);
            exit;
        }

        $categoriaController = new CategoriaController($conexion);

        $resultado = $categoriaController->eliminar();

        echo json_encode([
            'exito' => $resultado,
            'mensaje' => $resultado
                ? 'Categoría eliminada correctamente.'
                : 'No se pudo eliminar. Verifica si tiene productos asociados.'
        ], JSON_UNESCAPED_UNICODE);

        break;

    case '/productos/crear':

        if (!isset($_SESSION['usuario'])) {
            header('Location: /el_papelito/public/login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /el_papelito/public/productos');
            exit;
        }

        $productoController = new ProductoController($conexion);

        $resultado = $productoController->crear();

        if ($resultado) {
            header('Location: /el_papelito/public/productos?registro=exitoso');
        } else {
            header('Location: /el_papelito/public/productos?registro=error');
        }

        exit;

    case '/productos/editar':

        if (!isset($_SESSION['usuario'])) {
            http_response_code(401);
            exit;
        }

        header('Content-Type: application/json; charset=utf-8');

        $productoController = new ProductoController($conexion);

        $producto = $productoController->editar();

        if ($producto) {
            echo json_encode($producto, JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(404);

            echo json_encode([
                'exito' => false,
                'mensaje' => 'Producto no encontrado.'
            ], JSON_UNESCAPED_UNICODE);
        }

        break;

    case '/productos/actualizar':

        if (!isset($_SESSION['usuario'])) {
            header('Location: /el_papelito/public/login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /el_papelito/public/productos');
            exit;
        }

        $productoController = new ProductoController($conexion);

        $resultado = $productoController->actualizar();

        if ($resultado) {
            header('Location: /el_papelito/public/productos?actualizacion=exitosa');
        } else {
            header('Location: /el_papelito/public/productos?actualizacion=error');
        }

        exit;

    case '/productos/estado':

        if (!isset($_SESSION['usuario'])) {
            http_response_code(401);
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /el_papelito/public/productos');
            exit;
        }

        $productoController = new ProductoController($conexion);

        $resultado = $productoController->cambiarEstado();

        if ($resultado) {
            header('Location: /el_papelito/public/productos?estado=exitoso');
        } else {
            header('Location: /el_papelito/public/productos?estado=error');
        }

        exit;

    case '/productos/ajustar-inventario':

        if (!isset($_SESSION['usuario'])) {
            header('Location: /el_papelito/public/login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /el_papelito/public/productos');
            exit;
        }

        $productoController = new ProductoController($conexion);

        $resultado = $productoController->ajustarInventario();

        if ($resultado) {
            header('Location: /el_papelito/public/productos?inventario=exitoso');
        } else {
            header('Location: /el_papelito/public/productos?inventario=error');
        }

        exit;

    // Listar proveedores
    case '/proveedores':
        if (!isset($_SESSION['usuario'])) {
            header('Location: /el_papelito/public/login');
            exit;
        }

        $controlador = new ProveedorController($conexion);
        $controlador->index();
        break;

    // Registrar proveedor
    case '/proveedores/crear':
        if (!isset($_SESSION['usuario'])) {
            header('Location: /el_papelito/public/login');
            exit;
        }

        $controlador = new ProveedorController($conexion);
        $resultado = $controlador->crear();

        header('Location: /el_papelito/public/proveedores?registro=' .
            ($resultado ? 'exitoso' : 'error'));
        exit;

    // Consultar proveedor
    case '/proveedores/editar':
        if (!isset($_SESSION['usuario'])) {
            http_response_code(401);
            exit;
        }

        $controlador = new ProveedorController($conexion);
        header('Content-Type: application/json');
        echo json_encode($controlador->editar());
        exit;

    // Actualizar proveedor
    case '/proveedores/actualizar':
        if (!isset($_SESSION['usuario'])) {
            header('Location: /el_papelito/public/login');
            exit;
        }

        $controlador = new ProveedorController($conexion);
        $resultado = $controlador->actualizar();

        header('Location: /el_papelito/public/proveedores?actualizacion=' .
            ($resultado ? 'exitosa' : 'error'));
        exit;

    // Cambiar estado del proveedor
    case '/proveedores/estado':
        if (!isset($_SESSION['usuario'])) {
            header('Location: /el_papelito/public/login');
            exit;
        }

        $controlador = new ProveedorController($conexion);
        $resultado = $controlador->cambiarEstado();

        header('Location: /el_papelito/public/proveedores?estado=' .
            ($resultado ? 'exitoso' : 'error'));
        exit;


    // Eliminar proveedor
    case '/proveedores/eliminar':
        if (!isset($_SESSION['usuario'])) {
            header('Location: /el_papelito/public/login');
            exit;
        }

        $controlador = new ProveedorController($conexion);
        $resultado = $controlador->eliminar();

        if ($resultado) {
            header('Location: /el_papelito/public/proveedores?eliminacion=exitosa');
        } else {
            header('Location: /el_papelito/public/proveedores?eliminacion=error');
        }
        exit;

    case '/compras':
        $controlador = new CompraController($conexion);
        $controlador->index();
        break;

    case '/compras/crear':
        $controlador = new CompraController($conexion);
        $controlador->crear();
        break;

    case '/compras/obtener-detalle':
        $controlador = new CompraController($conexion);
        $controlador->obtenerDetalleAjax();
        break;

    case '/compras/anular':
        $controlador = new CompraController($conexion);
        $controlador->anular();
        break;

    // =========================================
    // MÓDULO DE VENTAS
    // =========================================

    // Listar ventas
    case '/ventas':

        if (!isset($_SESSION['usuario'])) {
            header('Location: /el_papelito/public/login');
            exit;
        }

        $controlador = new VentaController($conexion);
        $controlador->index();
        break;


    // Registrar venta
    case '/ventas/crear':

        if (!isset($_SESSION['usuario'])) {
            header('Location: /el_papelito/public/login');
            exit;
        }

        $controlador = new VentaController($conexion);
        $resultado = $controlador->crear();

        if (!empty($resultado['exito'])) {
            header('Location: /el_papelito/public/ventas?registro=exito');
        } else {
            $_SESSION['error_venta'] = $resultado['mensaje'] ?? 'No fue posible registrar la venta.';
            header('Location: /el_papelito/public/ventas?registro=error');
        }

        exit;


    // Consultar detalle de venta
    case '/ventas/obtener-detalle':

        if (!isset($_SESSION['usuario'])) {
            http_response_code(401);
            header('Content-Type: application/json; charset=utf-8');

            echo json_encode([
                'exito' => false,
                'mensaje' => 'Debes iniciar sesión.'
            ], JSON_UNESCAPED_UNICODE);

            exit;
        }

        $controlador = new VentaController($conexion);
        $controlador->obtenerDetalleAjax();
        break;


    // Anular venta
    case '/ventas/anular':

        if (!isset($_SESSION['usuario'])) {
            header('Location: /el_papelito/public/login');
            exit;
        }

        $controlador = new VentaController($conexion);
        $resultado = $controlador->anular();

        if (!empty($resultado['exito'])) {
            header('Location: /el_papelito/public/ventas?anulacion=exito');
        } else {
            $_SESSION['error_anulacion'] = $resultado['mensaje'] ?? 'No fue posible anular la venta.';
            header('Location: /el_papelito/public/ventas?anulacion=error');
        }

        exit;

    // Listar clientes
    case '/clientes':
        if (!isset($_SESSION['usuario'])) {
            header('Location: /el_papelito/public/login');
            exit;
        }

        $controlador = new ClienteController($conexion);
        $controlador->index();
        break;

    // Registrar cliente
    case '/clientes/crear':
        if (!isset($_SESSION['usuario'])) {
            header('Location: /el_papelito/public/login');
            exit;
        }

        $controlador = new ClienteController($conexion);
        $resultado = $controlador->crear();

        header('Location: /el_papelito/public/clientes?registro=' .
            ($resultado ? 'exitoso' : 'error'));
        exit;

    // Consultar cliente
    case '/clientes/editar':
        if (!isset($_SESSION['usuario'])) {
            http_response_code(401);
            exit;
        }

        $controlador = new ClienteController($conexion);
        header('Content-Type: application/json; charset=utf-8');

        echo json_encode(
            $controlador->editar(),
            JSON_UNESCAPED_UNICODE
        );
        exit;

    // Actualizar cliente
    case '/clientes/actualizar':
        if (!isset($_SESSION['usuario'])) {
            header('Location: /el_papelito/public/login');
            exit;
        }

        $controlador = new ClienteController($conexion);
        $resultado = $controlador->actualizar();

        header('Location: /el_papelito/public/clientes?actualizacion=' .
            ($resultado ? 'exitosa' : 'error'));
        exit;

    // Activar o desactivar cliente
    case '/clientes/estado':
        if (!isset($_SESSION['usuario'])) {
            header('Location: /el_papelito/public/login');
            exit;
        }

        $controlador = new ClienteController($conexion);
        $resultado = $controlador->cambiarEstado();

        header('Location: /el_papelito/public/clientes?estado=' .
            ($resultado ? 'exitoso' : 'error'));
        exit;


    // =========================================
    // MÓDULO DE RESERVACIONES
    // =========================================

    // Listar reservaciones
    case '/reservaciones':

        if (!isset($_SESSION['usuario'])) {
            header('Location: /el_papelito/public/login');
            exit;
        }

        $controlador = new ReservacionController($conexion);
        $controlador->index();
        break;


    // Registrar reservación
    case '/reservaciones/crear':

        if (!isset($_SESSION['usuario'])) {
            header('Location: /el_papelito/public/login');
            exit;
        }

        $controlador = new ReservacionController($conexion);
        $controlador->crear();
        break;


    // Consultar detalle de reservación
    case '/reservaciones/obtener-detalle':

        if (!isset($_SESSION['usuario'])) {
            http_response_code(401);
            header('Content-Type: application/json; charset=utf-8');

            echo json_encode([
                'exito' => false,
                'mensaje' => 'Debes iniciar sesión.'
            ], JSON_UNESCAPED_UNICODE);

            exit;
        }

        $controlador = new ReservacionController($conexion);
        $controlador->obtenerDetalleAjax();
        break;


    // Actualizar estado de reservación
    case '/reservaciones/actualizar-estado':

        if (!isset($_SESSION['usuario'])) {
            header('Location: /el_papelito/public/login');
            exit;
        }

        $controlador = new ReservacionController($conexion);
        $controlador->actualizarEstado();
        break;

    // =========================================
// MÓDULO DE MOVIMIENTOS DE INVENTARIO
// =========================================

    case '/movimientos':

        if (!isset($_SESSION['usuario'])) {
            header('Location: /el_papelito/public/login');
            exit;
        }

        $controlador = new MovimientoInventarioController($conexion);
        $controlador->index();

        break;

    case '/reportes':

        if (!isset($_SESSION['usuario'])) {
            header('Location: /el_papelito/public/login');
            exit;
        }

        if (($_SESSION['usuario']['rol'] ?? '') !== 'Administrador') {
            header('Location: /el_papelito/public/dashboard');
            exit;
        }

        $reporteController = new ReporteController($conexion);
        $reporteController->index();

        break;


    case '/reportes/detalle':

        if (!isset($_SESSION['usuario'])) {
            header('Location: /el_papelito/public/login');
            exit;
        }

        $reporteController = new ReporteController($conexion);
        $reporteController->detalle();

        break;


    case '/reportes/exportar':

        if (!isset($_SESSION['usuario'])) {
            header('Location: /el_papelito/public/login');
            exit;
        }

        $reporteController = new ReporteController($conexion);
        $reporteController->exportar();

        exit;


    // =========================================
    // MÓDULO DE USUARIOS
    // =========================================

    // Listar usuarios
    case '/usuarios':

        if (!isset($_SESSION['usuario'])) {
            header('Location: /el_papelito/public/login');
            exit;
        }

        if (($_SESSION['usuario']['rol'] ?? '') !== 'Administrador') {
            header('Location: /el_papelito/public/dashboard');
            exit;
        }

        $controlador = new UsuarioController($conexion);
        $controlador->index();

        break;


    // Registrar usuario
    case '/usuarios/crear':

        if (!isset($_SESSION['usuario'])) {
            header('Location: /el_papelito/public/login');
            exit;
        }

        if (($_SESSION['usuario']['rol'] ?? '') !== 'Administrador') {
            header('Location: /el_papelito/public/dashboard');
            exit;
        }

        $controlador = new UsuarioController($conexion);
        $resultado = $controlador->crear();

        header('Location: /el_papelito/public/usuarios?registro=' .
            ($resultado ? 'exitoso' : 'error'));

        exit;


    // Consultar usuario para editar
    case '/usuarios/editar':

        if (!isset($_SESSION['usuario'])) {
            http_response_code(401);
            exit;
        }

        if (($_SESSION['usuario']['rol'] ?? '') !== 'Administrador') {
            http_response_code(403);
            exit;
        }

        header('Content-Type: application/json; charset=utf-8');

        $controlador = new UsuarioController($conexion);
        $usuario = $controlador->editar();

        if ($usuario) {
            echo json_encode($usuario, JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(404);

            echo json_encode([
                'exito' => false,
                'mensaje' => 'Usuario no encontrado.'
            ], JSON_UNESCAPED_UNICODE);
        }

        exit;


    // Actualizar usuario
    case '/usuarios/actualizar':

        if (!isset($_SESSION['usuario'])) {
            header('Location: /el_papelito/public/login');
            exit;
        }

        if (($_SESSION['usuario']['rol'] ?? '') !== 'Administrador') {
            header('Location: /el_papelito/public/dashboard');
            exit;
        }

        $controlador = new UsuarioController($conexion);
        $resultado = $controlador->actualizar();

        header('Location: /el_papelito/public/usuarios?actualizacion=' .
            ($resultado ? 'exitosa' : 'error'));

        exit;


    // Activar o desactivar usuario
    case '/usuarios/estado':

        if (!isset($_SESSION['usuario'])) {
            header('Location: /el_papelito/public/login');
            exit;
        }

        if (($_SESSION['usuario']['rol'] ?? '') !== 'Administrador') {
            header('Location: /el_papelito/public/dashboard');
            exit;
        }

        $controlador = new UsuarioController($conexion);
        $resultado = $controlador->cambiarEstado();

        header('Location: /el_papelito/public/usuarios?estado=' .
            ($resultado ? 'exitoso' : 'error'));

        exit;


    // =========================================
    // MÓDULO DE CUENTAS DE CLIENTES
    // =========================================

    case '/cliente/registro':

        $cuentaController = new CuentaClienteController($conexion);
        $cuentaController->registro();

        break;


    case '/cliente/login':

        $cuentaController = new CuentaClienteController($conexion);
        $cuentaController->login();

        break;


    case '/cliente/logout':

        if (!isset($_SESSION['cliente'])) {
            header('Location: /el_papelito/public/cliente/login');
            exit;
        }

        $cuentaController = new CuentaClienteController($conexion);
        $cuentaController->logout();

        break;


    // =========================================
    // INICIO DEL CLIENTE
    // =========================================

    case '/cliente/inicio':

        if (!isset($_SESSION['cliente'])) {
            header('Location: /el_papelito/public/cliente/login');
            exit;
        }

        require __DIR__ . '/../app/views/clientes/inicio.php';

        break;


    // =========================================
    // CATÁLOGO DE PRODUCTOS DEL CLIENTE
    // =========================================

    case '/cliente/productos':

        if (!isset($_SESSION['cliente'])) {
            header('Location: /el_papelito/public/cliente/login');
            exit;
        }

        $productoModelo = new Producto($conexion);

        $productos = $productoModelo->listarProductos(1);

        require __DIR__ . '/../app/views/clientes/productos.php';

        break;

        
    // =========================================
    // HISTORIAL DE RESERVACIONES DEL CLIENTE
    // =========================================

    case '/cliente/historial':

        $controlador = new ReservacionClienteController($conexion);
        $controlador->historial();

        break;


    // Detalle de una reservación del cliente
    case '/cliente/historial/detalle':

        $controlador = new ReservacionClienteController($conexion);
        $controlador->detalleHistorial();

        break;
        // HISTORIAL DE RESERVACIONES DEL CLIENTE

case '/cliente/historial':
    $controlador = new ReservacionClienteController($conexion);
    $controlador->historial();
    break;

case '/cliente/historial/detalle':
    $controlador = new ReservacionClienteController($conexion);
    $controlador->detalleHistorial();
    break;
    // =========================================
    // RESERVAS DEL CLIENTE
    // =========================================

    case '/cliente/reservas':

        $controlador = new ReservacionClienteController($conexion);
        $controlador->verCarrito();

        break;


    case '/cliente/carrito/agregar':

        $controlador = new ReservacionClienteController($conexion);
        $controlador->agregar();

        break;


    case '/cliente/carrito/actualizar':

        $controlador = new ReservacionClienteController($conexion);
        $controlador->actualizarCarrito();

        break;


    case '/cliente/reservas/confirmar':

        $controlador = new ReservacionClienteController($conexion);
        $controlador->confirmar();

        break;


    // =========================================
    // RUTA NO ENCONTRADA
    // =========================================

    default:

        http_response_code(404);
        echo "Página no encontrada";

        break;

}
