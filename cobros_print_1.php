<?php
// Asegúrate de que el parámetro `vcobro_cod` esté presente
if (isset($_GET['vcobro_cod'])) {
    $vcobro_cod = intval($_GET['vcobro_cod']); // Sanitización del parámetro
} else {
    echo "<script>alert('Código de cobro no proporcionado.'); window.history.back();</script>";
    exit;
}

// Configuración de la conexión
$host = 'localhost';
$port = '5433';
$dbname = 'sistema_consultorio';
$user = 'postgres';
$password = '123';

$conexion = pg_connect("host='$host' port='$port' dbname='$dbname' user='$user' password='$password'");
if (!$conexion) {
    die("Error al conectar a la base de datos.");
}

// Consulta para obtener los datos principales
$query_cobro = "SELECT * FROM vw_cobros_reportesdetalle WHERE codigo_cobro = $vcobro_cod LIMIT 1;";
$result_cobro = pg_query($conexion, $query_cobro);
$cobro_principal = pg_fetch_assoc($result_cobro);

if (!$cobro_principal) {
    echo "<script>alert('No se encontraron datos para el cobro con código: $vcobro_cod'); window.history.back();</script>";
    exit;
}

// Consulta para obtener los detalles
$query_detalles = "SELECT * FROM vw_cobros_reportesdetalle WHERE codigo_cobro = $vcobro_cod;";
$result_detalles = pg_query($conexion, $query_detalles);
if (!$result_detalles) {
    die("Error al ejecutar la consulta de detalles.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Factura - Sistema Consultorio</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h1>Factura</h1>
    <div>
        <h2><strong>CONSULTORIO MEDICINA FAMILIAR</strong></h2>
        <p><strong>Dirección:</strong> Av. Ejemplo 123, Ciudad</p>
        <p><strong>Teléfono:</strong> +595 123 456789 | <strong>Email:</strong> consultorio@ejemplo.com</p>
        <p><strong>R.U.C:</strong> 80012345-6</p>
    </div>
    <hr>
    <div>
        <p><strong>Fecha de Emisión:</strong> <?= htmlspecialchars($cobro_principal['fecha_cobro']); ?></p>
        <p><strong>Cliente:</strong> <?= htmlspecialchars($cobro_principal['nombre_paciente']); ?></p>
        <p><strong>Factura N°:</strong> <?= htmlspecialchars($cobro_principal['fac_nro']); ?></p>
        <p><strong>Condición de Venta:</strong> Crédito</p>
    </div>
    <hr>
    <table border="1">
        <thead>
            <tr>
                <th>Cantidad</th>
                <th>Descripción</th>
                <th>Precio Unitario</th>
                <th>Exentas</th>
                <th>IVA 5%</th>
                <th>IVA 10%</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $total_exentas = 0;
            $total_iva_5 = 0;
            $total_iva_10 = 0;

            while ($detalle = pg_fetch_assoc($result_detalles)) {
                $cantidad = htmlspecialchars($detalle['cantidad_servicio']);
                $descripcion = htmlspecialchars($detalle['servi_descri']);
                $precio_unitario = number_format($detalle['precio_unitario'], 0, ',', '.');
                $exentas = number_format($detalle['impuesto_aplicado'] == 0 ? $detalle['total_servicio'] : 0, 0, ',', '.');
                $iva_5 = number_format($detalle['impuesto_aplicado'] == 5 ? $detalle['total_servicio'] : 0, 0, ',', '.');
                $iva_10 = number_format($detalle['impuesto_aplicado'] == 10 ? $detalle['total_servicio'] : 0, 0, ',', '.');

                $total_exentas += ($detalle['impuesto_aplicado'] == 0 ? $detalle['total_servicio'] : 0);
                $total_iva_5 += ($detalle['impuesto_aplicado'] == 5 ? $detalle['total_servicio'] : 0);
                $total_iva_10 += ($detalle['impuesto_aplicado'] == 10 ? $detalle['total_servicio'] : 0);

                echo "<tr>
                    <td>$cantidad</td>
                    <td>$descripcion</td>
                    <td>$precio_unitario</td>
                    <td>$exentas</td>
                    <td>$iva_5</td>
                    <td>$iva_10</td>
                </tr>";
            }
            ?>
        </tbody>
    </table>
    <hr>
    <div>
        <p><strong>Total Exentas:</strong> <?= number_format($total_exentas, 0, ',', '.'); ?></p>
        <p><strong>Total IVA 5%:</strong> <?= number_format($total_iva_5, 0, ',', '.'); ?></p>
        <p><strong>Total IVA 10%:</strong> <?= number_format($total_iva_10, 0, ',', '.'); ?></p>
        <p><strong>Total General:</strong> <?= number_format($total_exentas + $total_iva_5 + $total_iva_10, 0, ',', '.'); ?></p>
    </div>
</body>
</html>
