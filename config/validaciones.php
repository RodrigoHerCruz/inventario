<?php

function nombreVacio($nombre): bool
{
    if (!is_string($nombre)) {
        return false;
    }

    $nombre = trim($nombre);

    return mb_strlen($nombre) >= 3;
}

function validarCantidadProducto($cantidad): bool
{
    if (!is_int($cantidad) && !is_string($cantidad)) {
        return false;
    }

    $cantidad = trim((string) $cantidad);
    $cantidadEntera = filter_var($cantidad, FILTER_VALIDATE_INT);

    return $cantidadEntera !== false && $cantidadEntera > 0;
}

function validarPrecioProducto($precio): bool
{
    if (!is_int($precio) && !is_float($precio) && !is_string($precio)) {
        return false;
    }

    $precio = trim((string) $precio);

    return preg_match('/\A\d{1,8}(?:\.\d{1,2})?\z/', $precio) === 1;
}
