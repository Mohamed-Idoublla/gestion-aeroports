<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Liste des Aeroports</title>  
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    
        
    <body class="container mt-5">
    
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Liste des Aéroports</h1>
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <a href="{{ route('aeroports.create') }}" class="btn btn-success">
                Ajouter un aéroport
            </a>
        </div>
    
        <p class="text-muted">
            Total des aéroports : <strong>{{ $total }}</strong>
        </p>
    
        <table class="table table-bordered table-striped table-hover">
    
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Description</th>
                    <th>Terminaux</th>
                    <th>Actions</th>
                </tr>
            </thead>
    
            <tbody>
                @foreach ($aeroports as $aeroport)
                    <tr>
                        <td>{{ $aeroport->id }}</td>
    
                        <td>{{ $aeroport->nom }}</td>
    
                        <td>{{ $aeroport->description }}</td>
    
                        <td>
                            @foreach ($aeroport->terminals as $terminal)
                                <span class="badge bg-info text-dark">
                                    {{ $terminal->nom }}
                                </span>
                            @endforeach
                        </td>
    
                        <td>
                            <a href="{{ route('aeroports.edit', $aeroport) }}"
                               class="btn btn-warning btn-sm">
                                Modifier
                            </a>
                            <form action="{{ route('aeroports.destroy', $aeroport) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet aéroport ?')">
                                    Supprimer
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
    
        </table>
    
    </body>

    
</html>