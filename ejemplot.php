<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width
    , initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="./assets/css/styles.css?v=1.1">
    <link rel="shortcut icon" href="./assets/img/logo.png" type="png">
    <title>Dashboard</title>
</head>

<body class="bg-contenido ">
    <div style="position: relative; height: 300px; width: 100%;">
        <canvas id="graficaOrdenes"></canvas>
    </div>




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
    const ctx = document.getElementById('graficaOrdenes').getContext('2d');
    new Chart(ctx, {

        type: 'bar',
        data: {
            labels: [
                'Preventivo',
                'Correctivo',
                'Calificación',
                'Verificación',
                'Validación',
                'Calibración'
            ],
            datasets: [{
                    label: 'Terminadas',
                    data: [5, 10, 15, 20, 25, 30],
                    backgroundColor: '#2ea4e7'

                },
                {
                    label: 'Pendientes',
                    data: [10, 20, 30, 40, 50, 60],
                    backgroundColor: '#a25451'

                },
            ]

        },
        options: {
            plugins: {
                title: {
                    display: true,
                    text: 'Chart.js Bar Chart - Stacked'
                },
            },
            responsive: true,
            interaction: {
                intersect: false,
            },
            scales: {
                x: {
                    stacked: true,
                },
                y: {
                    stacked: true
                }
            }
        }
    });
    </script>

</body>

</html>