<?php
  $stmt= $this->model->conex->prepare("SELECT COUNT(*) AS total_estudiantes FROM estudiante");
  $stmt->execute();
  $total_estudiantes=$stmt->fetchColumn();
  $stmt= $this->model->conex->prepare("SELECT COUNT(*) AS total_docentes FROM docente");
  $stmt->execute();
  $total_docentes=$stmt->fetchColumn();  
  $stmt= $this->model->conex->prepare("SELECT COUNT(*) AS total_trabajos_grado FROM trabajo_Grado");
  $stmt->execute();
  $total_trabajos_grado=$stmt->fetchColumn();
  $stmt= $this->model->conex->prepare("SELECT COUNT(*) AS total_areas FROM area");
  $stmt->execute();
  $total_areas=$stmt->fetchColumn();
  try {
    $stmt = $this->model->conex->prepare("SELECT c.nombre AS carrera, COUNT(tg.codigo) AS cantidad_trabajos
    FROM Trabajo_Grado tg
    JOIN Carrera c ON tg.codigo_carrera = c.codigo
    GROUP BY c.nombre
    ORDER BY cantidad_trabajos DESC");
$stmt->execute();

// Obtener los resultados
$resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Inicializar arrays para carreras y cantidades de trabajos
$carreras = [];
$cantidades = [];

// Procesar los resultados
foreach ($resultado as $fila) {
$carreras[] = $fila['carrera'];
$cantidades[] = (int)$fila['cantidad_trabajos'];
}

// Convertir los datos a formato JSON para pasarlos al frontend
$carreras_js = json_encode($carreras);
$cantidades_js = json_encode($cantidades);


} catch(PDOException $e) {
    echo 'Error: ' . $e->getMessage();
}
try {
    $stmt= $this->model->conex->prepare("SELECT c.nombre AS carrera, ROUND((COUNT(tg.codigo) * 100.0) / (SELECT COUNT(*) FROM Trabajo_Grado), 2) AS progreso FROM Carrera c LEFT JOIN Trabajo_Grado tg ON c.codigo = tg.codigo_carrera group by c.nombre;");
    $stmt->execute();
    $resultados = $stmt->fetchAll(PDO::FETCH_OBJ);

    // Inicializar variable para almacenar filas de la tabla
    $filas_html = "";

    foreach ($resultados as $fila) {
        $progreso = $fila->progreso; // Porcentaje de progreso
        $carrera = $fila->carrera; // Nombre de la carrera

    $filas_html .= "
            <tr>
                <td class='col-3'>$carrera</td>
                <td class='col-6'>
                    <div class='progress progress-info'>
                        <div class='progress-bar' role='progressbar' style='width: $progreso%' aria-valuenow='$progreso'
                            aria-valuemin='0' aria-valuemax='100'></div>
                    </div>
                </td>
                <td class='col-3 text-center'>$progreso%</td>
            </tr>";
    }

} catch(PDOException $e) {
    echo 'Error: ' . $e->getMessage();
}
?>
<?php
try {
   // Consulta 1: Cantidad de trabajos de grado por gestión
$stmt = $this->model->conex->prepare("SELECT gestion, COUNT(DISTINCT ci_estudiante) AS cantidad_egresados FROM Trabajo_Grado tg JOIN Realiza r ON tg.codigo = r.codigo_trabajo GROUP BY gestion ORDER BY gestion");
$stmt->execute();
$resultados_gestion = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Datos para el gráfico
$fechas_js = array_column($resultados_gestion, 'gestion'); // Ejes X (gestión)
$datos_trabajos_js = array_column($resultados_gestion, 'cantidad_egresados'); // Serie 1: Trabajos

// Consulta 2: Estudiantes por carrera
$stmt = $this->model->conex->prepare("SELECT c.nombre AS carrera, COUNT(DISTINCT r.ci_estudiante) AS cantidad_egresados FROM Trabajo_Grado tg JOIN Realiza r ON tg.codigo = r.codigo_trabajo JOIN Carrera c ON tg.codigo_carrera = c.codigo GROUP BY c.nombre ORDER BY cantidad_egresados DESC");
$stmt->execute();
$resultados_carrera = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Datos para otra serie
$datos_estudiantes_js = array_column($resultados_carrera, 'cantidad_egresados');
$datos_carreras_js = array_column($resultados_carrera, 'carrera'); // Opcional si necesitas mostrar carreras como eje

// Convertimos datos para JavaScript
$fechas_js = json_encode($fechas_js);
$datos_trabajos_js = json_encode($datos_trabajos_js);
$datos_estudiantes_js = json_encode($datos_estudiantes_js);
$datos_carreras_js = json_encode($datos_carreras_js);

} catch(PDOException $e) {
    echo 'Error: ' . $e->getMessage();
}
?>
<?php
try {$stmt = $this->model->conex->prepare("SELECT e.genero, tg.gestion, COUNT(DISTINCT e.ci) AS cantidad_egresados
    FROM Estudiante e
    JOIN Realiza r ON e.ci = r.ci_estudiante
    JOIN Trabajo_Grado tg ON tg.codigo = r.codigo_trabajo
    GROUP BY e.genero, tg.gestion
    ORDER BY tg.gestion, e.genero");
$stmt->execute();

// Obtener los resultados
$resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Inicializar arrays para géneros, gestiones y cantidades de egresados
$generos = ['Hombres', 'Mujeres'];
$gestiones = [];
$hombres = [];
$mujeres = [];

// Procesar los resultados
foreach ($resultado as $fila) {
if ($fila['genero'] == 'M') {
    // Si el género es masculino (M)
    $hombres[] = (int)$fila['cantidad_egresados'];
} else {
    // Si el género es femenino (F)
    $mujeres[] = (int)$fila['cantidad_egresados'];
}
// Agregar la gestión solo una vez (solo una por cada ciclo)
if (!in_array($fila['gestion'], $gestiones)) {
    $gestiones[] = $fila['gestion'];
}
}

// Convertir los datos a formato JSON para pasarlos al frontend
$gestiones_js = json_encode($gestiones);
$hombres_js = json_encode($hombres);
$mujeres_js = json_encode($mujeres);


} catch(PDOException $e) {
    echo 'Error: ' . $e->getMessage();
}
?>
<div class="main-content container-fluid">
<div class="page-title">
    <h3>Panel de Control</h3>
    <p class="text-subtitle text-muted">Estadísticas de la biblioteca Virtual de la EMI</p>
</div>
    <section class="section">
        <div class="row mb-2">
            <div class="col-12 col-md-3">
                <div class="card card-statistic">
                    <div class="card-body p-0">
                        <div class="d-flex flex-column">
                            <div class='px-3 py-3 d-flex justify-content-between'>
                                <h3 class='card-title'>Trabajos: </h3>
                                <div class="card-right d-flex align-items-center">
                                    <p><?php echo number_format($total_trabajos_grado)?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-3">
                <div class="card card-statistic">
                    <div class="card-body p-0">
                        <div class="d-flex flex-column">
                            <div class='px-3 py-3 d-flex justify-content-between'>
                                <h3 class='card-title'>Estudiantes: </h3>
                                <div class="card-right d-flex align-items-center">
                                    <p><?php echo number_format($total_estudiantes)?> </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-3">
                <div class="card card-statistic">
                    <div class="card-body p-0">
                        <div class="d-flex flex-column">
                            <div class='px-3 py-3 d-flex justify-content-between'>
                                <h3 class='card-title'>Docentes:</h3>
                                <div class="card-right d-flex align-items-center">
                                <p><?php echo number_format($total_docentes)?> </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-3">
                <div class="card card-statistic">
                    <div class="card-body p-0">
                        <div class="d-flex flex-column">
                            <div class='px-3 py-3 d-flex justify-content-between'>
                                <h3 class='card-title'>Areas:</h3>
                                <div class="card-right d-flex align-items-center">
                                <p><?php echo number_format($total_areas)?> </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
       
        <div class="row mb-4">
        <div class="col-md-8">
            <div class="card">
            <div class="card-body">
  <h5 class="card-title">Cantidad de Trabajos por Carrera</h5>
  <!-- Gráfico de Barras -->
  <div id="careerChart"></div>
  <script>
    // Datos desde PHP
    var carreras = <?php echo $carreras_js; ?>;
    var cantidades = <?php echo $cantidades_js; ?>;

    document.addEventListener("DOMContentLoaded", () => {
      new ApexCharts(document.querySelector("#careerChart"), {
        series: [{
          name: 'Cantidad de Trabajos',
          data: cantidades
        }],
        chart: {
          height: 350,
          type: 'bar'
        },
        plotOptions: {
          bar: {
            horizontal: true,
            endingShape: 'rounded'
          }
        },
        dataLabels: {
          enabled: false
        },
        xaxis: {
          categories: carreras,
          title: {
            text: 'Cantidad de Trabajos'
          }
        },
        yaxis: {
          title: {
            text: 'carrera'
          }
        },
        tooltip: {
          y: {
            formatter: function(val) {
              return val + " trabajos";
            }
          }
        }
      }).render();
    });
  </script>
</div>
                    </div>

<!-- Reporte Dinámico -->
<div class="card-body">
  <h5 class="card-title">Reportes <span>/Últimos 7 días</span></h5>
  <!-- Gráfico de Línea -->
  <div id="reportsChart"></div>
  <script>
    
  // Datos desde PHP
  var fechas = <?php echo $fechas_js; ?>;
  var datosTrabajos = <?php echo $datos_trabajos_js; ?>;
  var datosEstudiantes = <?php echo $datos_estudiantes_js; ?>;

  document.addEventListener("DOMContentLoaded", () => {
    new ApexCharts(document.querySelector("#reportsChart"), {
      series: [
        {
          name: 'Trabajos de Grado',
          data: datosTrabajos
        },
        {
          name: 'Estudiantes',
          data: datosEstudiantes
        }
      ],
      chart: {
        height: 350,
        type: 'area',
        toolbar: {
          show: false
        },
      },
      markers: {
        size: 4
      },
      colors: ['#4154f1', '#2eca6a'],
      fill: {
        type: "gradient",
        gradient: {
          shadeIntensity: 1,
          opacityFrom: 0.3,
          opacityTo: 0.4,
          stops: [0, 90, 100]
        }
      },
      dataLabels: {
        enabled: false
      },
      stroke: {
        curve: 'smooth',
        width: 2
      },
      xaxis: {
        categories: fechas,
        title: {
          text: 'Gestión'
        }
      },
      yaxis: {
        title: {
          text: 'Cantidad'
        }
      },
      tooltip: {
        x: {
          format: 'yyyy'
        },
      }
    }).render();
  });
</script>

</div>
            </div>
            
            <div class="col-md-4"><div class="card-body">
  <h5 class="card-title">Egresados por Género y Gestión</h5>
  <!-- Gráfico de Barras -->
  <div id="genderChart"></div>
  <script>
    // Datos desde PHP
    var gestiones = <?php echo $gestiones_js; ?>;
    var hombres = <?php echo $hombres_js; ?>;
    var mujeres = <?php echo $mujeres_js; ?>;

    document.addEventListener("DOMContentLoaded", () => {
      new ApexCharts(document.querySelector("#genderChart"), {
        series: [{
            name: 'Hombres',
            data: hombres
          },
          {
            name: 'Mujeres',
            data: mujeres
          }
        ],
        chart: {
          height: 350,
          type: 'bar'
        },
        plotOptions: {
          bar: {
            horizontal: false,
            endingShape: 'rounded'
          }
        },
        dataLabels: {
          enabled: false
        },
        xaxis: {
          categories: gestiones,
          title: {
            text: 'Gestión'
          }
        },
        yaxis: {
          title: {
            text: 'Cantidad de Egresados'
          }
        },
        tooltip: {
          y: {
            formatter: function(val) {
              return val + " egresados";
            }
          }
        }
      }).render();
    });
  </script>
</div>


                <div class="card widget-todo">
                <div class="card-header border-bottom d-flex justify-content-between align-items-center">
                        <h4 class="card-title d-flex">
                            <i class='bx bx-check font-medium-5 pl-25 pr-75'></i>Porcentaje de Trabajos Por Carrera
                        </h4>
                    </div>
                    <div class="card-body px-0 py-1">
                        <table class='table table-borderless'>
                            <?php echo $filas_html; ?>
                        </table>
                    </div>
                </div>
            </div>
            
        </div>
    </section>
</div>
