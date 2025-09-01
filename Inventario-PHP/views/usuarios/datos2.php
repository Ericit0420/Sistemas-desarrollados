<!DOCTYPE html>
<html lang="en">

<?php require '../../includes/_header.php' ?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Gastos por Destino</title>
    <style>
        table {
            border-collapse: collapse;
            width: 50%;
            margin: 20px;
        }

        th,
        td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

    <header>
        <center><h1>Estadísticas de Area</h1></center>
    </header>

    <!-- Formulario de filtro por fecha -->
    <form action="" method="get">
        <label for="fecha_inicio">Fecha de inicio:</label>
        <input type="date" id="fecha_inicio" name="fecha_inicio">

        <label for="fecha_fin">Fecha de fin:</label>
        <input type="date" id="fecha_fin" name="fecha_fin">

        <input type="submit" value="Filtrar">
    </form>

    <?php
    require '../../includes/_db.php';

  

    $fecha_inicio = isset($_GET['fecha_inicio']) ? $_GET['fecha_inicio'] : null;
    $fecha_fin = isset($_GET['fecha_fin']) ? $_GET['fecha_fin'] : null;

    $sql = "SELECT area, SUM(precio * nuevacantidad) as total_gastos 
            FROM registro_suma 
            WHERE fecha BETWEEN '$fecha_inicio' AND '$fecha_fin'
            GROUP BY area";
    $result = $conexion->query($sql);

    if ($result->num_rows > 0) {
        // Datos para el gráfico por destino
        $destinos = [];
        $totalGastosPorDestino = [];

        // Datos para el gráfico por fechas
        $fechas = [];
        $totalGastosPorFecha = [];

        // Imprimir la tabla HTML
        echo "<table>";
        echo "<tr><th>Destino</th><th>Total de Gastos</th></tr>";

        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row["area"] . "</td>";
            echo "<td>" . $row["total_gastos"] . "</td>";
            echo "</tr>";

            // Almacenar datos para el gráfico por destino
            $destinos[] = $row["area"];
            $totalGastosPorDestino[] = $row["total_gastos"];
        }

        echo "</table>";

        // Cargar datos para el segundo gráfico (por fechas)
        $sqlPorFechas = "SELECT fecha, SUM(precio * nuevacantidad) as total_gastos 
                         FROM registro_suma 
                         WHERE fecha BETWEEN '$fecha_inicio' AND '$fecha_fin'
                         GROUP BY fecha";
        $resultPorFechas = $conexion->query($sqlPorFechas);

        while ($rowPorFechas = $resultPorFechas->fetch_assoc()) {
            $fechas[] = $rowPorFechas["fecha"];
            $totalGastosPorFecha[] = $rowPorFechas["total_gastos"];
        }

        // Mostrar el rango de fechas en el título
        echo "<h3>Reporte para el período: $fecha_inicio - $fecha_fin</h3>";

        // Agregar botón para imprimir
        echo "<button onclick='imprimirReporte()'>Imprimir Reporte</button>";

        // Cerrar la conexión a la base de datos
        $conexion->close();

        

    } else {
        echo "No se encontraron resultados.";
        // Cerrar la conexión a la base de datos
        $conexion->close();
    }
    ?>
    <canvas id="graficoPorDestino"></canvas>
    <!-- Primer Gráfico: Total gastado por destino -->
    

    

    <script>
        var ctxPorDestino = document.getElementById('graficoPorDestino').getContext('2d');
        var myChartPorDestino = new Chart(ctxPorDestino, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($destinos); ?>,
                datasets: [{
                    label: 'Total Gastado por Destino',
                    data: <?php echo json_encode($totalGastosPorDestino); ?>,
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        var ctxPorFechas = document.getElementById('graficoPorFechas').getContext('2d');
        var myChartPorFechas = new Chart(ctxPorFechas, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($fechas); ?>,
                datasets: [{
                    label: 'Total Gastado por Fecha',
                    data: <?php echo json_encode($totalGastosPorFecha); ?>,
                    fill: false,
                    borderColor: 'rgba(255, 99, 132, 1)',
                    borderWidth: 2
                }]
            },
            options: {
                scales: {
                    x: {
                        type: 'linear',
                        position: 'bottom'
                    },
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Función para imprimir el reporte
        function imprimirReporte() {
            window.print();
        }
    </script>

</body>

</html>