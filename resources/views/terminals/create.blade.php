<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Créer un Terminal</title>  
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>
        <h1>Créer un Terminal</h1>
        <form action="{{ route('terminals.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="nom" class="form-label">Nom</label>
                <input type="text" class="form-control" id="nom" name="nom" required>
            </div>
            <div class="mb-3">
                <label for="aeroport_id" class="form-label">Aéroport</label>
                <select class="form-select" id="aeroport_id" name="aeroport_id" required>
                    <option value="">Sélectionnez un aéroport</option>
                    @foreach ($aeroports as $aeroport)
                        <option value="{{ $aeroport->id }}">{{ $aeroport->nom }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Créer</button>
        </form>
    </body>