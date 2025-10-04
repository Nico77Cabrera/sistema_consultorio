<?php
require_once('tcpdf/tcpdf.php');
require_once('clases/conexion.php');

// Obtener parámetros
$pac_cod = isset($_GET['vpac_cod']) ? intval($_GET['vpac_cod']) : 0;
$forma_pago = isset($_GET['vforma_pago']) ? $_GET['vforma_pago'] : '';

// Clase personalizada para TCPDF
class MYPDF extends TCPDF {
    public function Header() {
        // Encabezado personalizado
    }

    public function Footer() {
        $this->SetY(-15);
        $this->SetFont('helvetica', 'I', 8);
        $this->Cell(0, 10, 'Página ' . $this->getAliasNumPage() . '/' . $this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
    }
}

// Crear instancia de TCPDF
$pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// Configuración del documento
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Consultorio Médico');
$pdf->SetTitle('Informe de Facturas y Detalles');
$pdf->SetSubject('Reporte de Cobros');
$pdf->SetKeywords('TCPDF, PDF, facturas, cobros, detalles');

// Márgenes
$pdf->SetFooterMargin(15);
$pdf->SetAutoPageBreak(TRUE, 15);

// Agregar página
$pdf->AddPage('P', 'A4');
$pdf->Image("img/logoconsultorio.png", 15, 15, 60);

// Información del consultorio
$pdf->SetFont('times', 'B', 12);
$pdf->SetXY(80, 15);
$pdf->Cell(0, 10, 'CONSULTORIO MÉDICO "Medicina Familiar"', 0, 1, 'L');
$pdf->SetX(80);
$pdf->Cell(0, 10, 'Dirección: Ruta n°8 - Simón Bolívar', 0, 1, 'L');
$pdf->SetX(80);
$pdf->Cell(0, 10, 'Teléfono: 0975388433', 0, 1, 'L');
$pdf->SetX(80);
$pdf->Cell(0, 10, 'Correo: medicinafamiliar2018@gmail.com', 0, 1, 'L');
$pdf->Ln(15);

// Título
$pdf->SetFont('times', 'B', 16);
$pdf->Cell(0, 10, 'REPORTE DE COBROS Y DETALLES', 0, 1, 'C');
$pdf->Ln(10);

// Construir consulta con filtros
$query = "SELECT * FROM vw_cobros_reportesdetalle WHERE 1=1";

// Filtrar por paciente
if ($pac_cod > 0) {
    $query .= " AND codigo_paciente = $pac_cod";
}

// Filtrar por forma de pago
if (!empty($forma_pago)) {
    $forma_pago = pg_escape_string($forma_pago);
    $query .= " AND descripcion_formas_pago = '$forma_pago'";
}

// Ordenar resultados
$query .= " ORDER BY codigo_cobro DESC";

// Consultar facturas desde la vista
$cabeceras = consultas::get_datos($query);

if (!empty($cabeceras)) {
    foreach ($cabeceras as $cabecera) {
        // Información de la factura
        $pdf->SetFont('times', 'B', 12);
        $pdf->Cell(0, 8, "Cobro N°: " . $cabecera['codigo_cobro'], 0, 1, 'L');
        $pdf->Cell(0, 8, "Paciente: " . strtoupper($cabecera['nombre_paciente']), 0, 1, 'L');
        $pdf->SetFont('times', '', 11);
        $pdf->Cell(0, 6, "Fecha: " . $cabecera['fecha_cobro'], 0, 1, 'L');
        $pdf->Cell(0, 6, "Monto Total: " . number_format($cabecera['monto_total_cobro'], 2, ',', '.'), 0, 1, 'L');
        $pdf->Ln(5);

        // Línea separadora
        $pdf->SetDrawColor(200, 200, 200);
        $pdf->Line(20, $pdf->GetY(), 190, $pdf->GetY());
        $pdf->Ln(8);

        // Detalles
        $pdf->SetFont('times', 'B', 11);
        $pdf->Cell(80, 6, 'Formas de Pago', 1, 0, 'L');
        $pdf->Cell(30, 6, 'Cantidad', 1, 0, 'C');
        $pdf->Cell(40, 6, 'Total Pago', 1, 1, 'C');

        $pdf->SetFont('times', '', 11);
        $pdf->Cell(80, 6, $cabecera['descripcion_formas_pago'], 1, 0, 'L');
        $pdf->Cell(30, 6, $cabecera['formas_pago'], 1, 0, 'C');
        $pdf->Cell(40, 6, number_format($cabecera['total_formas_pago'], 2, ',', '.'), 1, 1, 'C');
        $pdf->Ln(5);
    }
} else {
    $pdf->SetFont('times', 'I', 12);
    $pdf->Cell(0, 10, 'No se encontraron registros con los filtros aplicados.', 0, 1, 'C');
}

// Salida del PDF
$pdf->Output('reporte_cobros.pdf', 'I');
?>
