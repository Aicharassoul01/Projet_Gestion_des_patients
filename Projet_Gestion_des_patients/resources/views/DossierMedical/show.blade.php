<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détails du Dossier Médical</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<div class="container">
    <h1>📄 Détails du Dossier Médical</h1>

    <div class="dossier-details">
        <p><strong>ID :</strong> {{ $dossiermedical->id }}</p>
        <p><strong>Patient :</strong> {{ $dossiermedical->patient }}</p>
        <p><strong>Diagnostic :</strong> {{ $dossiermedical->diagnostic }}</p>
        <p><strong>Date :</strong> {{ $dossiermedical->date }}</p>
    </div>

    <div class="actions">
        <a href="{{ route('dossiermedical.index') }}">🔙 Retour</a>
        <a href="{{ route('dossiermedical.edit', $dossiermedical->id) }}">✏️ Modifier</a>
        <form action="{{ route('dossiermedical.destroy', $dossiermedical->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" onclick="return confirm('Voulez-vous vraiment supprimer ce dossier ?')">🗑 Supprimer</button>
        </form>
    </div>
</div>
</body>
</html>
