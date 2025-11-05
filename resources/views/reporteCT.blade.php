<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Códigos Temporales</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #ddd;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Códigos Temporales</h1>
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Número de Cédula</th>
                    <th>Asociación</th>
                    <th>Código Temporal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($recicladores as $reciclador)
                <tr>
                    <td>{{ $reciclador->nombre }}</td>
                    <td>{{ $reciclador->apellido }}</td>
                    <td>{{ $reciclador->cr }}</td>
                    <td>{{ $reciclador->asociacion }}</td>
                    <td>{{ $reciclador->codigot }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>

</html>