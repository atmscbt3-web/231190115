<?php

$mensaje = "";
$error = "";
$extra = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    if (isset($_POST['libros']) && isset($_POST['dias'])) {

        $libros = (int) $_POST['libros'];
        $dias   = (int) $_POST['dias'];

        if ($libros < 0 || $dias < 0) {
            $error = "No se permiten valores negativos.";
        } elseif ($libros == 0) {
            $error = "Debe haber al menos 1 libro atrasado.";
        } else {

            $multa_base = 5 * $libros;
            $recargo = 2 * $dias * $libros;
            $total = $multa_base + $recargo;

            if ($dias == 0) {
                $total *= 0.80;
                $extra = "No hay retraso, se aplica un descuento del 20%.";
            }

            $mensaje = "Total a pagar: $" . number_format($total, 2);
        }

    } else {
        $error = "Datos no enviados correctamente.";
    }
}
