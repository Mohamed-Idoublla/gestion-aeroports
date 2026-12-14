<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Modifier un Terminal</title>  
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>
        <h1>Modifier un Terminal</h1>
        <form action="{{ route('terminals.update', $terminal->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="nom" class="form-label">Nom</label>
                <input type="text" class="form-control" id="nom" name="nom" value="{{ old('nom', $terminal->nom) }}" required>
            </div>
            <div class="mb-3">
                <label for="aeroport_id" class="form-label">Aéroport</label>
                <select class="form-select" id="aeroport_id" name="aeroport_id" required>
                    @foreach ($aeroports as $aeroport)
                        <option value="{{ $aeroport->id }}" {{ old('aeroport_id', $terminal->aeroport_id) == $aeroport->id ? 'selected' : '' }}>
                            {{ $aeroport->nom }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Modifier</button>
        </form>
    </body>