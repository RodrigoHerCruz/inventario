<?php

$inicioSolicitud = microtime(true);

require_once __DIR__ . '/config/validaciones.php';

function escribirRegistroInventario(string $mensaje): void
{
    $directorio = PHP_OS_FAMILY === 'Windows'
        ? dirname(__DIR__, 2) . '/inventario-logs'
        : __DIR__ . '/inventario-logs';

    if (!is_dir($directorio) && PHP_OS_FAMILY === 'Windows') {
        @mkdir($directorio, 0700, true);
    }

    $linea = date('c') . ' | ' . $mensaje . PHP_EOL;
    if (@file_put_contents($directorio . '/eventos.log', $linea, FILE_APPEND | LOCK_EX) === false) {
        error_log(rtrim($linea));
    }
}

function registrarEtapa(string $id, string $etapa, float $inicio): void
{
    $tiempoMs = number_format((microtime(true) - $inicio) * 1000, 2, '.', '');
    escribirRegistroInventario("solicitud=$id | etapa=$etapa | transcurrido_ms=$tiempoMs");
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$idSolicitud = bin2hex(random_bytes(8));
registrarEtapa($idSolicitud, 'recepcion', $inicioSolicitud);

$nombre = $_POST['nombre'] ?? '';
$cantidad = $_POST['cantidad'] ?? '';
$precio = $_POST['precio'] ?? '';

if (!nombreVacio($nombre)) {
    escribirRegistroInventario("WARNING | solicitud=$idSolicitud | Registro rechazado: nombre inválido");
    registrarEtapa($idSolicitud, 'envio_redireccion', $inicioSolicitud);
    header('Location: index.php?estado=nombre_invalido');
    exit;
}

if (!validarCantidadProducto($cantidad)) {
    escribirRegistroInventario("WARNING | solicitud=$idSolicitud | Registro rechazado: cantidad inválida");
    registrarEtapa($idSolicitud, 'envio_redireccion', $inicioSolicitud);
    header('Location: index.php?estado=cantidad_invalida');
    exit;
}

if (!validarPrecioProducto($precio)) {
    escribirRegistroInventario("WARNING | solicitud=$idSolicitud | Registro rechazado: precio inválido");
    registrarEtapa($idSolicitud, 'envio_redireccion', $inicioSolicitud);
    header('Location: index.php?estado=precio_invalido');
    exit;
}

registrarEtapa($idSolicitud, 'validacion_correcta', $inicioSolicitud);
require_once __DIR__ . '/config/conexion.php';

$sentencia = $conexion->prepare(
    'INSERT INTO `producto-rodrigo` (nombre, cantidad, precio)
     VALUES (:nombre, :cantidad, :precio)'
);

registrarEtapa($idSolicitud, 'inicio_insercion', $inicioSolicitud);
$sentencia->execute([
    'nombre' => trim($nombre),
    'cantidad' => (int) $cantidad,
    'precio' => number_format((float) $precio, 2, '.', '')
]);
registrarEtapa($idSolicitud, 'fin_insercion', $inicioSolicitud);
escribirRegistroInventario("INFO | solicitud=$idSolicitud | Producto registrado correctamente");

registrarEtapa($idSolicitud, 'envio_redireccion', $inicioSolicitud);
header('Location: index.php?estado=guardado');
exit;
