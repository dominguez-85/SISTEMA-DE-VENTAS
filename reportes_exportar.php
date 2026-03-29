<?php
include "conexion.php";
require_once __DIR__ . '/vendor/autoload.php'; // para PDF si usas composer
header("Access-Control-Allow-Origin: *");

$tipo = $_GET['tipo'] ?? '';

switch ($tipo) {
    case 'anio_excel':
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=reporte_ventas_anio.xls");
        $res = $conexion->query("SELECT YEAR(fecha) AS anio, SUM(d.subtotal) AS total FROM ventas v JOIN venta_detalle d ON v.id = d.venta_id GROUP BY anio");
        echo "Año\tTotal\n";
        while ($r = $res->fetch_assoc()) echo "{$r['anio']}\t{$r['total']}\n";
        break;

    case 'mes_excel':
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=reporte_ventas_mes.xls");
        $res = $conexion->query("SELECT YEAR(fecha) AS anio, MONTH(fecha) AS mes, SUM(d.subtotal) AS total FROM ventas v JOIN venta_detalle d ON v.id = d.venta_id GROUP BY anio, mes");
        echo "Año\tMes\tTotal\n";
        while ($r = $res->fetch_assoc()) echo "{$r['anio']}\t{$r['mes']}\t{$r['total']}\n";
        break;

    case 'mas_excel':
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=productos_mas_vendidos.xls");
        $res = $conexion->query("SELECT descripcion, SUM(cantidad) AS total FROM venta_detalle GROUP BY producto_id ORDER BY total DESC LIMIT 10");
        echo "Producto\tTotal\n";
        while ($r = $res->fetch_assoc()) echo "{$r['descripcion']}\t{$r['total']}\n";
        break;

    case 'menos_excel':
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=productos_menos_vendidos.xls");
        $res = $conexion->query("SELECT descripcion, SUM(cantidad) AS total FROM venta_detalle GROUP BY producto_id ORDER BY total ASC LIMIT 10");
        echo "Producto\tTotal\n";
        while ($r = $res->fetch_assoc()) echo "{$r['descripcion']}\t{$r['total']}\n";
        break;

    case 'nunca_excel':
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=productos_nunca_vendidos.xls");
        $res = $conexion->query("SELECT p.descripcion FROM productos p LEFT JOIN venta_detalle d ON p.id = d.producto_id WHERE d.producto_id IS NULL");
        echo "Producto\n";
        while ($r = $res->fetch_assoc()) echo "{$r['descripcion']}\n";
        break;

    case 'anio_pdf':
    case 'mes_pdf':
        // Usa Dompdf o TCPDF para generar PDFs
        echo "<script>alert('Exportar a PDF aún no implementado. Usa Excel mientras tanto.');window.close();</script>";
        break;

    default:
        echo "Tipo no reconocido";
}
