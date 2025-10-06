<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>SEIDUD - Sistema de Evaluacion Inicial de Daños en Urgencias y Desastres</title>

    <!-- Bootstrap Core CSS -->
    <link href="<?php echo base_url(); ?>css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="<?php echo base_url(); ?>css/grayscale.css" rel="stylesheet">
    <link href="<?php echo base_url(); ?>css/modern-business.css" rel="stylesheet">
    <link href="<?php echo base_url(); ?>css/shop-homepage.css" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="<?php echo base_url(); ?>font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <link href="http://fonts.googleapis.com/css?family=Lora:400,700,400italic,700italic" rel="stylesheet" type="text/css">
    <link href="http://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet" type="text/css">

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

    <style>
        textarea {text-transform: uppercase;}
    </style>

</head>

<body id="page-top" data-spy="scroll" data-target=".navbar-fixed-top">

    <nav class="navbar navbar-default navbar-fixed-top" role="navigation">
    <div class="container">
        <!-- Brand and toggle get grouped for better mobile display -->
        <div class="navbar-header">
            <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-ex1-collapse">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            <a class="navbar-brand page-scroll" href="<?php echo base_url(); ?>inicio">
                <i class="fa fa-play-circle"></i>  <span class="light">SEIDUD</span>
            </a>
        </div>

        <!-- Collect the nav links, forms, and other content for toggling -->
        <div class="collapse navbar-collapse navbar-ex1-collapse">
            <ul class="nav navbar-nav">
                <li>
                    <a href="#page-top">Ir arriba</a>
                </li>
                <li>
                    <a class="page-scroll" href="#acerca">Acerca de</a>
                </li>
                <li>
                    <a class="page-scroll" href="#contactanos">Contactanos</a>
                </li>
            </ul>
            <ul class="nav navbar-nav navbar-right">
                <?php if(!$this->session->userdata('usuario')): ?>
                <li><a href="<?php echo base_url(); ?>login"> Ingresar o Registrarse</a></li>
                <?php else: ?>
                <li><a>Hola <?php echo $this->session->userdata('usuario'); ?></a></li>
                <li><a href="<?php echo base_url(); ?>inicio/contestar"> Contestar</a></li>
                <li><a href="<?php echo base_url(); ?>login/logout"> Salir</a></li>
                <?php endif; ?>
            </ul>
        </div><!-- /.navbar-collapse -->
    </div>
</nav>