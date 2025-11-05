<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Top Rankings de Reciclaje</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Top Rankings de Reciclaje</h1>
        @foreach($topUsers as $tipo => $users)
            <h2>{{ $tipo }}</h2>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>CI</th>
                        <th>Nombres</th>
                        <th>Correo</th>
                        <th>Puntos</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td>{{ $user->CI }}</td>
                            <td>{{ $user->Nombres }}</td>
                            <td>{{ $user->correo }}</td>
                            <td>{{ $user->puntos }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endforeach
    </div>
</body>
</html>
