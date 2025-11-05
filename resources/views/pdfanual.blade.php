<!DOCTYPE html>
<html>

<head>
    <title>Materiales Recolectados</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0 20px; /* Márgenes a ambos lados */
            padding: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px auto; /* Centrar la tabla y dejar espacio superior/inferior */
            table-layout: fixed; /* Mantener el ancho fijo para todas las celdas */
        }

        table, th, td {
            border: 1px solid black;
        }

        th, td {
            padding: 6px;
            text-align: center;
            font-size: 12px; /* Ajustar el tamaño de fuente */
            word-wrap: break-word; /* Evitar desbordamiento de palabras */
            width: 8%; /* Ancho fijo para cada celda */
        }

        th {
            background-color: #f2f2f2;
        }

        h1 {
            text-align: center;
            font-size: 16px;
        }

        @media print {
            body, table {
                margin: 0;
                padding: 0;
                width: 100%;
                max-width: 100%;
            }

            table {
                page-break-inside: avoid;
            }
        }
    </style>
</head>

<body>
    <h1>Materiales Recolectados en {{ $anoFiltro }}</h1>
    <table>
        <thead>
            <tr>
                <th>Categoría</th>
                @php
                    // Arreglo con nombres de los meses en español
                    $mesesEspanol = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
                @endphp
                @for ($i = 0; $i < 12; $i++)
                    <th>{{ $mesesEspanol[$i] }}</th>
                @endfor
                <th>Total Anual</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($reporteEstructurado as $categoria => $meses)
                <tr>
                    <td>{{ $categoria }}</td>
                    @php $totalAnual = 0; @endphp
                    @for ($i = 1; $i <= 12; $i++)
                        @php
                            $mes = str_pad($i, 2, '0', STR_PAD_LEFT);
                            $cantidad = isset($meses[$mes]['cantidad']) ? $meses[$mes]['cantidad'] : 0;
                            $totalAnual += $cantidad;
                        @endphp
                        <td>{{ $cantidad }}</td>
                    @endfor
                    <td>{{ $totalAnual }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
