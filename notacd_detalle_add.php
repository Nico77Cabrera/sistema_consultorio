<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <link rel="shortcut icon" type="image/x-icon" href="/sistema_consultorio/favicon.ico">
        <title>Sistema Consultorio</title>
        <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

        <?php
        session_start();
        require 'menu/css_lte.ctp';
        ?>
    </head>
    <body class="hold-transition skin-blue skin-green sidebar-mini">
        <div class="wrapper">
            <?php require 'menu/header_lte.ctp'; ?>
            <?php require 'menu/toolbar_lte.ctp'; ?>

            <div class="content-wrapper">
                <section class="content">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <?php if (!empty($_SESSION['mensaje'])) { ?>
                                <div class="alert alert-danger" role="alert" id="mensaje">
                                    <span class="glyphicon glyphicon-exclamation-sign"></span>
                                    <?php
                                    echo $_SESSION['mensaje'];
                                    $_SESSION['mensaje'] = '';
                                    ?>
                                </div>
                            <?php } ?>

                            <div class="box box-success">
                                <div class="box-header with-border d-flex justify-content-between align-items-center">
                                    <h3 class="box-title">AGREGAR DETALLES NOTA CREDITO/DEBITO</h3>
                                    <div class="box-tools">

                                        <a href="notacreditodebito_index.php" class="btn btn-primary btn-sm" data-title="Volver" rel="tooltip" data-placement="left">
                                            <i class="fa fa-arrow-left"></i> VOLVER</a>                                            
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">                                                                                     
                                    <?php
//                                       
                                    $consulta = consultas::get_datos("select * FROM vw_nota_creditodebito WHERE codigo_nota =" . $_REQUEST['notc_cod']);
                                    if (!empty($consulta)) {
                                        ?>
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped table-condensed table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Fecha</th>
                                                        <th>Cliente</th>
                                                        <th>Estado</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($consulta as $consul) { ?>
                                                        <tr>
                                                            <td data-title="#"><?php echo $consul['codigo_nota']; ?></td>
                                                            <td data-title="Fecha"><?php echo $consul['fecha_emision']; ?></td>
                                                            <td data-title="Paciente"><?php echo $consul['nombre_paciente']; ?></td>
                                                            <td data-title="Paciente"><?php echo $consul['estado_nota']; ?></td>

                                                        </tr>  
                                                    <?php } ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php } else { ?>
                                        <div class="alert alert-info">
                                            <span class="glyphicon glyphicon-info-sign"></span> 
                                            No se han registrado la Cabecera...
                                        </div>      
                                    <?php } ?>
                                </div>

                                <!--FIN DETALLE-->
                                <!-- INICIO DETALLE -->
                                <div class="box-header">
                                    <i class="fa fa-plus"></i><i class="fa fa-list"></i>
                                    <h3 class="box-title">Detalles</h3>
                                </div>

                                <div class="box-body">
                                    <form action="notacd_detalle_control.php" method="post" accept-charset="utf-8" class="form-horizontal">
                                        <input type="hidden" name="accion" value="1">
                                        <input type="hidden" name="notc_cod" value="<?php echo $consulta[0]['codigo_nota']; ?>"/>
                                        <div class="row">
                                            <!-- Campo para seleccionar el servicio -->
                                            <div class="col-md-3">
                                                <label for="vtiponota_cod">Tipo de Nota:</label>
                                                <?php
                                                // Obtenemos los tipos de nota con estado 'ACTIVO'
                                                $tiposNota = consultas::get_datos("SELECT * FROM tipo_nota WHERE tiponota_estado = 'ACTIVO' ORDER BY tiponota_cod");
                                                ?>
                                                <select class="form-control" name="vtiponota_cod" required id="vtiponota_cod">
                                                    <option value="0">Seleccionar Tipo de Nota</option>
                                                    <?php foreach ($tiposNota as $tipoNota) : ?>
                                                        <option value="<?php echo $tipoNota['tiponota_cod']; ?>">
                                                            <?php echo $tipoNota['tiponota_descri']; ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>

                                                <label for="vcta_nro_cuota" class="control-label" style="font-weight: bold; color: #333;">Cuentas a Cobrar:</label>
                                                <?php
                                                // Obtener el código de cobro (cobro_cod) desde la solicitud
                                                $cobro_cod = isset($_REQUEST['vcobro_cod']) ? intval($_REQUEST['vcobro_cod']) : 0;
                                                // Inicializar pac_cod y servicios
                                                $pac_cod = 0;
                                                $servicios = [];
                                                if ($cobro_cod > 0) {
                                                    // Consulta para obtener el código de paciente relacionado al cobro
                                                    $resultado = consultas::get_datos("SELECT pac_cod FROM cobros WHERE cobro_cod = $cobro_cod");
                                                    if (!empty($resultado)) {
                                                        $pac_cod = intval($resultado[0]['pac_cod']);
                                                    }
                                                }
                                                if ($pac_cod > 0) {
                                                    // Consulta para obtener las cuentas pendientes del paciente
                                                    $servicios = consultas::get_datos("
                                                    SELECT DISTINCT 
                                                    ca.cta_nro_cuota, 
                                                    ca.fac_cod,
                                                    ca.cta_estado, 
                                                    ca.cta_saldo, 
                                                    ca.cta_monto_pagar, 
                                                    f.pac_cod,
                                                    (p.per_nombre || ' ' || p.per_apellido) AS paciente
                                                FROM cuenta_a_cobrar AS ca
                                                JOIN factura f ON ca.fac_cod = f.fac_cod
                                                JOIN pacientes pa ON f.pac_cod = pa.pac_cod  
                                                JOIN persona p ON pa.per_cod = p.per_cod  
                                                WHERE pa.pac_cod = $pac_cod 
                                                  AND ca.cta_estado = 'CONFIRMADO';
                                                ");
                                                }
                                                ?>
                                                <select class="form-control chosen-select" name="vcta_nro_cuota" id="vcta_nro_cuota" onchange="actualizarDatos();" required style="width: 100%;">
                                                    <option value="0" data-precio="0" data-fac_cod="0">Seleccionar Paciente con Cuentas Pendientes</option>
                                                    <?php if (!empty($servicios)) : ?>
                                                        <?php foreach ($servicios as $servicio) : ?>
                                                            <option value="<?php echo htmlspecialchars($servicio['cta_nro_cuota']); ?>" 
                                                                    data-precio="<?php echo htmlspecialchars($servicio['cta_monto_pagar']); ?>" 
                                                                    data-fac_cod="<?php echo htmlspecialchars($servicio['fac_cod']); ?>">
                                                                <?php echo htmlspecialchars($servicio['cta_nro_cuota']); ?> - Cliente: <?php echo htmlspecialchars($servicio['paciente']); ?> - Monto: <?php echo htmlspecialchars($servicio['cta_monto_pagar']); ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    <?php else : ?>
                                                        <option value="0">No hay cuentas a cobrar pendientes.</option>
                                                    <?php endif; ?>
                                                </select>

                                                <div class="col-md-16">
                                                    <label for="vnro_tarjeta" class="control-label">Nro.:</label>
                                                    <input type="text" class="form-control" name="vnro_tarjeta" id="vnro_tarjeta"  placeholder="Ingrese el número">
                                                </div>

                                            </div>
                                            <div class="col-md-3">
                                                <label for="fac_fecha">Fecha:</label>
                                                <input type="date" class="form-control" name="fac_fecha" id="fac_fecha" value="<?php echo date('Y-m-d'); ?>" readonly>
                                            </div><br><br><br><br>
                                            <div class="col-md-4">
                                                <label for="razon_cita">Motivo:</label>
                                                <textarea name="vrazon_cita" id="razon_cita" class="form-control" rows="2" required></textarea>
                                            </div>
                                        </div>

                                        <div class="row mt-3">
                                            <div class="col-md-12 text-right">
                                                <button type="submit" class="btn btn-success btn-sm">
                                                    <i class="fa fa-plus"></i> Agregar Detalle
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <?php require 'menu/footer_lte.ctp'; ?>
        </div>
        <!-- MODAL BORRAR-->
        <div class="modal" id="borrar" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">x</button>
                        <h4 class="modal-title custom_align">Atención!!!</h4>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-danger" id="confirmacion"></div>
                    </div>
                    <div class="modal-footer">
                        <a id="si" role="buttom" class="btn btn-danger">
                            <span class="glyphicon glyphicon-ok-sign"></span> SI
                        </a>
                        <button type="button" class="btn btn-default" data-dismiss="modal">
                            <span class="glyphicon glyphicon-remove"></span> NO
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <!-- FIN MODAL BORRAR-->  
        <?php require 'menu/js_lte.ctp'; ?>
        <script>
            // Función para actualizar el precio basado en el servicio seleccionado
            function actualizarPrecio() {
                const servicioSelect = document.getElementById('vservi_cod');
                const precioInput = document.getElementById('vprecio');
                const selectedOption = servicioSelect.options[servicioSelect.selectedIndex];
                const precio = selectedOption.getAttribute('data-precio');
                precioInput.value = precio;
            }

            function tiposelect() {
                const tipoSelect = document.getElementById('vfac_condicion');
                const cuotasInput = document.getElementById('txtvencantcuotas');
                cuotasInput.disabled = tipoSelect.value === 'CONTADO';
            }
            function confirmar(datos) {
                var dat = datos.split('_');
                $('#sic').attr('href', 'factura_control.php?vfac_cod=' + dat[0] + '&accion=2');
                $("#confirmacionc").html('<span class="glyphicon glyphicon-info-sign"></span> \n\
            Desea confirmar la Factura N° <strong>' + dat[0] + '</strong> del cliente <strong>' + dat[1] + '</strong> de fecha <strong>' + dat[2] + '</strong>')
            }

        </script>
        <script>
            function borrar(facCod, serviCod, tipoimCod) {
                // Configura la URL correcta para el enlace de confirmación
                $('#si').attr('href', 'facturadetalle_control.php?vfac_cod=' + facCod + '&vservi_cod=' + serviCod + '&vtipoim_cod=' + tipoimCod + '&accion=3');

                // Genera el mensaje de confirmación
                $("#confirmacion").html('<span class="glyphicon glyphicon-warning-sign"></span> \n\
                          Desea borrar el detalle de la factura <strong>' + facCod + '</strong> ?');
            }
        </script>

    </body>
</html>
