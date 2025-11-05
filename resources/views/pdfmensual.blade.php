<!DOCTYPE html>
<html>
<head>
    <title>Materiales Recolectados</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h1>Materiales Recolectados en {{ $mesFiltroNombre }} del {{ $anoFiltro }}</h1>
    <table>
        <thead>
            <tr>
                <th>Categoría</th>
                @foreach($materiales as $material => $total)
                    <th>{{ $material }}</th>
                @endforeach
                <th>Total Peso</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reporteEstructurado as $categoria => $datos)
                <tr>
                    <td>{{ $categoria }}</td>
                    @foreach($materiales as $material => $total)
                        <td>{{ $datos[$material] ?? 0 }}</td>
                    @endforeach
                    <td>{{ array_sum($datos) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>