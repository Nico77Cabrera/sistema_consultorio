<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="shortcut icon" type="image/x-icon" href="/sistema_consultorio/favicon.ico">
    <title>Sistema Consultorio</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <?php
    session_start(); /* Reanudar sesión */
    require 'menu/css_lte.ctp';
    ?>
    <style>
        body {
            margin: 0;
            padding: 0;
            background-image: url('img/consul.jpg');
            background-size: cover;
            background-repeat: no-repeat;
            font-family: Arial, sans-serif;
        }

        .wrapper {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 100vh;
        }

        .box-header {
            text-align: center;
            padding: 20px;
            color: white;
        }

        .box-title {
            font-size: 36px;
        }

        .current-time {
            font-size: 24px;
            font-weight: bold;
            margin-top: 20px;
        }
    </style>
</head>

<body class="hold-transition skin-blue sidebar-mini">
    <div class="wrapper">
        <?php require 'menu/header_lte.ctp'; ?>
        <?php require 'menu/toolbar_lte.ctp'; ?>
        
        <div class="content-wrapper">
            <div class="box-header">
                <h1 class="box-title" style="color: black; font-size: 48px;"><b>
                        <font face="small fonts">SISTEMA DE ATENCIÓN MÉDICA</font>
                    </b></h1>
                <?php
                date_default_timezone_set('America/Asuncion');
                $current_time = date('H:i:s - Y-m-d');
                ?>
                <div class="current-time" style="color: black;">
                    <?= $current_time; ?>
                </div>
            </div>
            
            <div class="container mt-8">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card text-white bg-info mb-6">
                            <div class="card-body">
                                <h4 class="card-title">Agendamiento</h4>
                                <p class="card-text">Agenda, Citas</p>
                                <a href="#" class="btn btn-light">Más info</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-white bg-success mb-3">
                            <div class="card-body">
                                <h4 class="card-title">Consultorio</h4>
                                <p class="card-text">Consultas y otros</p>
                                <a href="#" class="btn btn-light">Más info</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-white bg-warning mb-3">
                            <div class="card-body">
                                <h4 class="card-title">Facturación</h4>
                                <p class="card-text">Cobros</p>
                                <a href="#" class="btn btn-light">Más info</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-white bg-danger mb-2">
                            <div class="card-body">
                                <h4 class="card-title">Seguridad</h4>
                                <p class="card-text">Contraseña</p>
                                <a href="#" class="btn btn-light">Más info</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <?php require 'menu/footer_lte.ctp'; ?>
    </div>
    
    <?php require 'menu/js_lte.ctp'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>