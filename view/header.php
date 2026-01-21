<!DOCTYPE html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emi - Gestion de Biblioteca</title>
    <link rel="stylesheet" href="assets/css/bootstrap.css">
    
    <link rel="stylesheet" href="assets/vendors/chartjs/Chart.min.css">

    <link rel="stylesheet" href="assets/vendors/perfect-scrollbar/perfect-scrollbar.css">
    <link rel="stylesheet" href="assets/css/app.css">
    <link rel="shortcut icon" href="assets/images/logo.png" type="image/x-icon">
</head>
<body>
    <div id="app">
        <div id="sidebar" class='active'>
            <div class="sidebar-wrapper active">
                <div class="sidebar-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <a href="index.php" class="logo d-flex align-items-center"><img src="assets/imges/logo.png" alt=""><span class="d-none d-lg-block">Gestion de Biblioteca</span></a>
                        <i class="bi bi-list toggle-sidebar-btn"></i>
                    </div><!-- End Logo -->
                </div>
    <div class="sidebar-menu">
        <ul class="menu">
                <li class='sidebar-title'>Menu</li>
                <li class="sidebar-item active ">
                    <a href="index.php" class='sidebar-link'>
                        <i data-feather="home" width="20"></i> 
                        <span>Panel de control</span>
                    </a>
                </li>
                <li class='sidebar-title'>Gestion</li>
                <li class="sidebar-item  has-sub">
                    <a href="#" class='sidebar-link'>
                        <i data-feather="file-text" width="20"></i> 
                        <span>Formularios principales</span>
                    </a>
                    <ul class="submenu ">
                        <li>
                            <a href="index.php?c=docente"><i class="zmdi zmdi-male-alt zmdi-hc-fw"></i> Docente</a>
                        </li>
                        <li>
                            <a href="index.php?c=carrera"><i class="zmdi zmdi-male-alt zmdi-hc-fw"></i> Carrera</a>
                        </li>
                        <li>
                            <a href="index.php?c=trabajo">Trabajo de Grado</a>
                        </li>
                        <li>
                            <a href="index.php?c=estudiante">Estudiante</a>
                        </li>
                        <li>
                            <a href="index.php?c=Usuario">Usuario</a>
                        </li>                        
                        <li>
                            <a href="index.php?c=area">Area</a>
                        </li>
                    </ul>
                </li>
                <li class="sidebar-item  ">
                    <a href="form-editor.html" class='sidebar-link'>
                        <i data-feather="layers" width="20"></i> 
                        <span>Diagnostico</span>
                    </a>   
                </li>
                <li class="sidebar-item  ">
                    <a href="table-datatable.html" class='sidebar-link'>
                        <i data-feather="file-plus" width="20"></i> 
                        <span>Reporte del dia</span>
                    </a>
                </li>
                <li class='sidebar-title'>Extra</li>
                <li class="sidebar-item  has-sub">
                    <a href="#" class='sidebar-link'>
                        <i data-feather="user" width="20"></i> 
                        <span>Ayuda</span>
                    </a>
                    <ul class="submenu ">
                        <li>
                            <a href="ui-chatbox.html">Atencion al usuario</a>
                        </li>
                        <li>
                            <a href="ui-pricing.html">Consultas</a>
                        </li>
                        <li>
                            <a href="ui-todolist.html">Satisfacion del usuario</a>
                        </li>
                    </ul>
                </li>
                <li class="sidebar-item  has-sub">
                    <a href="#" class='sidebar-link'>
                        <i data-feather="trending-up" width="20"></i> 
                        <span>Otros</span>
                    </a>
                    <ul class="submenu ">
                        <li>
                            <a href="ui-chart-chartjs.html">Chat</a>
                        </li>
                        <li>
                            <a href="ui-chart-apexchart.html">Lista de pendientes</a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    <button class="sidebar-toggler btn x"><i data-feather="x"></i></button>
</div>
        </div>
        <div id="main">
            <nav class="navbar navbar-header navbar-expand navbar-light">
                <a class="sidebar-toggler" href="#"><span class="navbar-toggler-icon"></span></a>
                <button class="btn navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
                    aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav d-flex align-items-center navbar-light ml-auto">
                        <li class="dropdown nav-icon">
                            <a href="#" data-toggle="dropdown" class="nav-link  dropdown-toggle nav-link-lg nav-link-user">
                                <div class="d-lg-inline-block">
                                    <i data-feather="bell"></i>
                                </div>
                            </a>
                        </li>
                        <li class="dropdown nav-icon mr-2">
                            <a href="#" data-toggle="dropdown" class="nav-link  dropdown-toggle nav-link-lg nav-link-user">
                                <div class="d-lg-inline-block">
                                    <i data-feather="mail"></i>
                                </div>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right">
                                <a class="dropdown-item active" href="#"><i data-feather="mail"></i> mensajes</a>
                            </div>
                        </li>
                        <li class="dropdown">
                            <a href="#" data-toggle="dropdown" class="nav-link dropdown-toggle nav-link-lg nav-link-user">
                                <div class="avatar mr-1">
                                    <img src="assets/images/avatar/avatar-s-1.png" alt="" srcset="">
                                </div>
                                <div class="d-none d-md-block d-lg-inline-block">Bienvenido</div>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right">
                                <a class="dropdown-item" href="login.php"><i data-feather="user"></i>Cambiar de usuario</a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#"><i data-feather="log-out"></i>Cerrar Sesion</a>
                            </div>
                        </li>
                    </ul>
                </div>
            </nav>