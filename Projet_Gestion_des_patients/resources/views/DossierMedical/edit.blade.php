<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Dossier Médical</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<div class="container">
    <h1>✏️ Modifier le Dossier Médical</h1>

    <form action="{{ route('dossiermedical.update', $dossiermedical->id) }}" method="POST">
        @csrf
        @method('PUT') {{-- nécessaire pour la mise à jour --}}

        <div class="form-group">
            <label for="patient">Patient :</label>
            <input type="text" name="patient" id="patient" value="{{ old('patient', $dossiermedical->patient) }}" required>
        </div>

        <div class="form-group">
            <label for="diagnostic">Diagnostic :</label>
            <textarea name="diagnostic" id="diagnostic" required>{{ old('diagnostic', $dossiermedical->diagnostic) }}</textarea>
        </div>

        <div class="form-group">
            <label for="date">Date :</label>
            <input type="date" name="date" id="date" value="{{ old('date', $dossiermedical->date) }}" required>
        </div>

        <button type="submit">💾 Enregistrer les modifications</button>
        <a href="{{ route('dossiermedical.index') }}">🔙 Annuler</a>
    </form>
</div>
</body>
</html>
