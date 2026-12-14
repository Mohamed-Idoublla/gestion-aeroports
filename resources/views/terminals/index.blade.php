
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Terminaux</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Liste des Terminaux</h1>
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <a href="{{ route('terminals.create') }}" class="btn btn-success">
            Créer un Terminal
        </a>
    </div>

    <p>Total des terminaux : <strong>{{ $total }}</strong></p>

    <table class="table table-bordered table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Aéroport</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($terminals as $terminal)
                <tr>
                    <td>{{ $terminal->id }}</td>
                    <td>{{ $terminal->nom }}</td>
                    <td>{{ $terminal->aeroport->nom }}</td>
                    <td>
                        <a href="{{ route('terminals.edit', $terminal->id) }}" class="btn btn-sm btn-primary">Modifier</a> 
                        <form action="{{ route('terminals.destroy', $terminal->id) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce terminal ?')">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
