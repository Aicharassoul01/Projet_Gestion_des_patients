<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Créer un Dossier Médical</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<div class="container">
    <h1>➕ Créer un Nouveau Dossier Médical</h1>

    <!-- Affichage des erreurs de validation -->
    @if ($errors->any())
        <div class="errors">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Formulaire de création -->
    <form action="{{ route('dossiermedical.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="patient">Patient :</label>
            <input type="text" name="patient" id="patient" value="{{ old('patient') }}" required>
        </div>

        <div class="form-group">
            <label for="diagnostic">Diagnostic :</label>
            <input type="text" name="diagnostic" id="diagnostic" value="{{ old('diagnostic') }}" required>
        </div>

        <div class="form-group">
            <label for="date">Date :</label>
            <input type="date" name="date" id="date" value="{{ old('date') }}" required>
        </div>

        <button type="submit">Enregistrer</button>
        <a href="{{ route('dossiermedical.index') }}">🔙 Retour</a>
    </form>
</div>
</body>
</html>
